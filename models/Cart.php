<?php
// models/Cart.php — Rewritten with correct discount & coupon logic

class Cart {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    private function getIdentifier(): array {
        if (isLoggedIn()) {
            return ['user_id = ?', $_SESSION['user_id']];
        }
        return ['session_id = ?', session_id()];
    }

    public function getItems(): array {
        [$col, $val] = $this->getIdentifier();
        $stmt = $this->pdo->prepare("
            SELECT c.id, c.product_id, c.material_id, c.quantity,
                   p.name AS product_name, p.slug, p.base_price,
                   COALESCE(pm.price_modifier, 0) AS price_modifier,
                   pm.stock,
                   m.name AS material_name,
                   pi.image_url AS product_image
            FROM cart c
            JOIN products p ON c.product_id = p.id
            LEFT JOIN product_materials pm ON pm.product_id = c.product_id AND pm.material_id = c.material_id
            LEFT JOIN materials m ON m.id = c.material_id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
            WHERE c.$col
            ORDER BY c.added_at ASC
        ");
        $stmt->execute([$val]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['unit_price'] = (float)$row['base_price'] + (float)$row['price_modifier'];
        }
        unset($row);
        return $rows;
    }

    /**
     * Full summary — all discount layers applied in correct order.
     *
     * Layer 1 — Product discounts (qty-tier OR timed sale, highest wins, not stacked)
     *   Qty check uses TOTAL cart quantity, not per-line quantity.
     * Layer 2 — Coupon (applied to after-product-discount subtotal)
     * Layer 3 — Shipping (checked against fully discounted subtotal)
     */
    public function getSummary(): array {
        $items        = $this->getItems();
        $timedDisc    = getActiveTimedDiscount();
        $qtyDiscounts = getQuantityDiscounts();

        // Total qty across ALL lines for quantity-tier trigger
        $totalQty = 0;
        foreach ($items as $item) {
            $totalQty += (int)$item['quantity'];
        }

        // Find highest qualifying qty-tier
        $activeQtyDisc = null;
        foreach (array_reverse($qtyDiscounts) as $qd) {
            if ($totalQty >= (int)$qd['min_quantity']) {
                $activeQtyDisc = $qd;
                break;
            }
        }

        // Compute raw and discounted subtotals
        $rawSubtotal  = 0.0;
        $discSubtotal = 0.0;

        foreach ($items as &$item) {
            $lineRaw      = $item['unit_price'] * (int)$item['quantity'];
            $rawSubtotal += $lineRaw;

            if ($activeQtyDisc) {
                $pct                   = (float)$activeQtyDisc['discount_percent'];
                $item['discount_type'] = 'quantity';
                $item['discount_label']= 'Buy ' . $activeQtyDisc['min_quantity'] . '+ deal';
            } elseif ($timedDisc) {
                $pct                   = (float)$timedDisc['discount_percent'];
                $item['discount_type'] = 'timed';
                $item['discount_label']= $timedDisc['name'];
            } else {
                $pct                   = 0.0;
                $item['discount_type'] = null;
                $item['discount_label']= null;
            }

            $item['discount_percent'] = $pct;
            $item['discount_amount']  = $lineRaw * ($pct / 100);
            $item['line_total']       = $lineRaw - $item['discount_amount'];
            $discSubtotal            += $item['line_total'];
        }
        unset($item);

        $productDiscountTotal = $rawSubtotal - $discSubtotal;

        // Coupon applied to after-product-discount subtotal
        $coupon         = $_SESSION['coupon'] ?? null;
        $couponDiscount = 0.0;
        $couponLabel    = null;

        if ($coupon) {
            if ($coupon['type'] === 'percentage') {
                $couponDiscount = $discSubtotal * ((float)$coupon['value'] / 100);
            } else {
                $couponDiscount = min((float)$coupon['value'], $discSubtotal);
            }
            $suffix      = $coupon['type'] === 'percentage' ? $coupon['value'] . '%' : formatPrice($coupon['value']);
            $couponLabel = $coupon['code'] . ' (−' . $suffix . ')';
        }

        $afterAllDiscounts = $discSubtotal - $couponDiscount;
        $totalDiscount     = $productDiscountTotal + $couponDiscount;

        // Shipping on fully-discounted total (reads from DB settings)
        $freeThreshold = getFreeShippingThreshold();
        $shippingCost  = getShippingCost();
        $shipping = $afterAllDiscounts >= $freeThreshold ? 0.0 : $shippingCost;
        $total    = max(0, $afterAllDiscounts + $shipping);

        return [
            'items'                  => $items,
            'item_count'             => count($items),
            'total_qty'              => $totalQty,
            'raw_subtotal'           => $rawSubtotal,
            'product_discount_total' => $productDiscountTotal,
            'coupon_discount'        => $couponDiscount,
            'coupon_label'           => $couponLabel,
            'coupon'                 => $coupon,
            'total_discount'         => $totalDiscount,
            // Legacy aliases kept for views/checkout compatibility
            'subtotal'               => $rawSubtotal,
            'discount_total'         => $totalDiscount,
            'after_discounts'        => $afterAllDiscounts,
            'shipping'               => $shipping,
            'total'                  => $total,
            'active_qty_discount'    => $activeQtyDisc,
            'timed_discount'         => $timedDisc,
        ];
    }

    public function addItem(int $productId, int $qty, ?int $materialId): array {
        [$col, $val] = $this->getIdentifier();

        $stmt = $this->pdo->prepare("
            SELECT id, quantity FROM cart
            WHERE product_id = ?
              AND (material_id = ? OR (material_id IS NULL AND ? IS NULL))
              AND $col
        ");
        $stmt->execute([$productId, $materialId, $materialId, $val]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")
                ->execute([$existing['quantity'] + $qty, $existing['id']]);
        } else {
            if (isLoggedIn()) {
                $this->pdo->prepare(
                    "INSERT INTO cart (user_id, product_id, material_id, quantity) VALUES (?,?,?,?)"
                )->execute([$_SESSION['user_id'], $productId, $materialId, $qty]);
            } else {
                $this->pdo->prepare(
                    "INSERT INTO cart (session_id, product_id, material_id, quantity) VALUES (?,?,?,?)"
                )->execute([session_id(), $productId, $materialId, $qty]);
            }
        }

        return ['success' => true, 'cart_count' => getCartCount()];
    }

    public function updateItem(int $cartId, int $qty): array {
        if ($qty <= 0) return $this->removeItem($cartId);
        $this->pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$qty, $cartId]);
        return ['success' => true, 'cart_count' => getCartCount()];
    }

    public function removeItem(int $cartId): array {
        $this->pdo->prepare("DELETE FROM cart WHERE id = ?")->execute([$cartId]);
        return ['success' => true, 'cart_count' => getCartCount()];
    }

    public function clear(): void {
        [$col, $val] = $this->getIdentifier();
        $this->pdo->prepare("DELETE FROM cart WHERE $col")->execute([$val]);
    }

    public function mergeSessionCart(): void {
        if (!isLoggedIn()) return;
        $this->pdo->prepare(
            "UPDATE cart SET user_id = ?, session_id = NULL WHERE session_id = ?"
        )->execute([$_SESSION['user_id'], session_id()]);
    }

    public function applyCoupon(string $code): array {
        $code = strtoupper(trim($code));
        if (empty($code)) {
            return ['success' => false, 'message' => 'Please enter a coupon code.'];
        }

        $stmt = $this->pdo->prepare("
            SELECT * FROM coupons
            WHERE code = ? AND is_active = 1
              AND (start_date IS NULL OR start_date <= NOW())
              AND (end_date   IS NULL OR end_date   >= NOW())
              AND (max_uses   IS NULL OR used_count < max_uses)
        ");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid or expired coupon code.'];
        }

        // Validate minimum order against raw subtotal
        $preCheck = $this->getSummary();
        if ((float)$coupon['min_order'] > 0 && $preCheck['raw_subtotal'] < (float)$coupon['min_order']) {
            return [
                'success' => false,
                'message' => 'Minimum order of ' . formatPrice($coupon['min_order']) . ' needed for this code.',
            ];
        }

        // Save to session then recompute with coupon applied
        $_SESSION['coupon'] = $coupon;
        $s = $this->getSummary();

        return [
            'success'         => true,
            'message'         => 'Coupon "' . $coupon['code'] . '" applied successfully!',
            'code'            => $coupon['code'],
            'subtotal_fmt'    => formatPrice($s['raw_subtotal']),
            'product_disc_fmt'=> $s['product_discount_total'] > 0 ? '−' . formatPrice($s['product_discount_total']) : null,
            'coupon_fmt'      => '−' . formatPrice($s['coupon_discount']),
            'coupon_label'    => $s['coupon_label'],
            'shipping_fmt'    => $s['shipping'] > 0 ? formatPrice($s['shipping']) : 'FREE',
            'total_fmt'       => formatPrice($s['total']),
            'coupon_discount' => $s['coupon_discount'],
        ];
    }

    public function removeCoupon(): array {
        unset($_SESSION['coupon']);
        $s = $this->getSummary();
        return [
            'success'      => true,
            'total_fmt'    => formatPrice($s['total']),
            'shipping_fmt' => $s['shipping'] > 0 ? formatPrice($s['shipping']) : 'FREE',
        ];
    }
}
