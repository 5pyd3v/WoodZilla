<?php require __DIR__ . '/layout/header.php'; ?>

<form method="POST" enctype="multipart/form-data" action="<?= SITE_URL ?>/admin/products/<?= $product ? $product['id'].'/edit' : 'create' ?>">

<div class="adm-split-layout">

    <!-- Left: Main Fields -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <!-- Basic Info -->
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Product Information</div></div>
            <div class="admin-card__body">
                <div class="adm-form-group">
                    <label class="adm-label">Product Name *</label>
                    <input class="adm-input" name="name" type="text" required placeholder="e.g. Atlas Dining Table" value="<?= htmlspecialchars($product['name'] ?? '') ?>">
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group">
                        <label class="adm-label">Category *</label>
                        <select class="adm-select" name="category_id" required>
                            <option value="">Select category…</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Base Price ($) *</label>
                        <input class="adm-input" name="base_price" type="number" step="0.01" min="0" required placeholder="0.00" value="<?= htmlspecialchars($product['base_price'] ?? '') ?>">
                    </div>
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Short Description</label>
                    <input class="adm-input" name="short_description" type="text" maxlength="500" placeholder="Brief one-line description" value="<?= htmlspecialchars($product['short_description'] ?? '') ?>">
                </div>
                <div class="adm-form-group">
                    <label class="adm-label">Full Description</label>
                    <textarea class="adm-textarea" name="description" rows="6" placeholder="Detailed product description…"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>
                <div class="adm-grid-2">
                    <div class="adm-form-group">
                        <label class="adm-label">SKU</label>
                        <input class="adm-input" name="sku" type="text" placeholder="WZ-DT-001" value="<?= htmlspecialchars($product['sku'] ?? '') ?>">
                    </div>
                    <div class="adm-form-group">
                        <label class="adm-label">Dimensions</label>
                        <input class="adm-input" name="dimensions" type="text" placeholder="120cm × 60cm × 42cm" value="<?= htmlspecialchars($product['dimensions'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Images -->
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Product Images</div></div>
            <div class="admin-card__body">
                <p style="font-size:12px;color:var(--adm-muted);margin-bottom:16px">Add image URLs (Unsplash, CDN, etc.) or upload files. Uploaded images are previewed in the same square frame used by the storefront, and you can zoom/pan them before saving.</p>
                <div id="image-url-list">
                    <?php $existingImgs = $product['images'] ?? [['image_url'=>'','is_primary'=>1]]; ?>
                    <?php foreach ($existingImgs as $i => $img): ?>
                    <div class="image-url-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center">
                        <input class="adm-input" name="image_urls[]" type="url" placeholder="https://..." value="<?= htmlspecialchars($img['image_url']) ?>" style="flex:1">
                        <label style="display:flex;align-items:center;gap:6px;font-size:13px;white-space:nowrap">
                            <input type="radio" name="primary_image" value="<?= $i ?>" <?= ($img['is_primary'] ?? 0) ? 'checked' : '' ?>> Primary
                        </label>
                        <button type="button" onclick="removeImageRow(this)" style="color:var(--adm-red);font-size:18px;padding:0 6px;background:none;border:none;cursor:pointer">×</button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" onclick="addImageRow()" class="adm-btn adm-btn--ghost adm-btn--sm"><i class="fa-solid fa-plus"></i> Add Image URL</button>

                <div id="image-url-preview-grid" style="margin-top:14px;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px"></div>

                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--adm-border)">
                    <label class="adm-label">Or Upload Image Files</label>
                    <input id="product-image-files" type="file" name="images[]" multiple accept="image/*" class="adm-input image-preview-input" style="padding:8px">
                    <div id="image-file-preview-grid" style="margin-top:14px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px"></div>
                </div>
            </div>
        </div>

        <!-- Materials Pricing -->
        <div class="admin-card">
            <div class="admin-card__header">
                <div class="admin-card__title">Material Variants & Pricing</div>
            </div>
            <div class="admin-card__body">
                <p style="font-size:12px;color:var(--adm-muted);margin-bottom:16px">Set price modifier (added to base price) and stock for each material. Use negative values for cheaper materials.</p>
                <div id="material-rows">
                    <?php
                    // Build existing material map
                    $existingMats = [];
                    foreach ($productMats as $pm) {
                        $existingMats[$pm['material_id']] = $pm;
                    }
                    foreach ($materials as $mat):
                        $existing = $existingMats[$mat['id']] ?? null;
                    ?>
                    <div class="adm-material-row">
                        <div style="display:flex;align-items:center;gap:8px">
                            <input type="checkbox" name="mat_enabled[]" value="<?= $mat['id'] ?>" id="mat_<?= $mat['id'] ?>" <?= $existing ? 'checked' : '' ?> style="accent-color:var(--adm-gold)">
                            <input type="hidden" name="mat_id[]" value="<?= $mat['id'] ?>">
                            <label for="mat_<?= $mat['id'] ?>" style="font-weight:500;font-size:13.5px;cursor:pointer"><?= htmlspecialchars($mat['name']) ?></label>
                            <span style="font-size:11px;color:var(--adm-muted)"><?= ucfirst($mat['hardness']) ?></span>
                        </div>
                        <div>
                            <input class="adm-input" name="mat_price[]" type="number" step="0.01" placeholder="±0.00"
                                   value="<?= $existing ? htmlspecialchars($existing['price_modifier']) : '0' ?>"
                                   style="font-size:13px" title="Price modifier (+ or -)">
                        </div>
                        <div>
                            <input class="adm-input" name="mat_stock[]" type="number" min="0" placeholder="Stock"
                                   value="<?= $existing ? htmlspecialchars($existing['stock']) : '0' ?>"
                                   style="font-size:13px" title="Stock quantity">
                        </div>
                        <span style="font-size:11px;color:var(--adm-muted);text-align:center">Stock</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Settings -->
    <div style="display:flex;flex-direction:column;gap:20px">

        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Publish Settings</div></div>
            <div class="admin-card__body">
                <div style="display:flex;flex-direction:column;gap:14px">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                        <input type="checkbox" name="is_active" value="1" <?= ($product['is_active'] ?? 1) ? 'checked' : '' ?> style="accent-color:var(--adm-gold);width:16px;height:16px">
                        <div><div style="font-weight:600">Active</div><div style="font-size:12px;color:var(--adm-muted)">Visible to customers</div></div>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                        <input type="checkbox" name="featured" value="1" <?= ($product['featured'] ?? 0) ? 'checked' : '' ?> style="accent-color:var(--adm-gold);width:16px;height:16px">
                        <div><div style="font-weight:600">Featured</div><div style="font-size:12px;color:var(--adm-muted)">Show on homepage</div></div>
                    </label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                        <input type="checkbox" name="trending" value="1" <?= ($product['trending'] ?? 0) ? 'checked' : '' ?> style="accent-color:var(--adm-gold);width:16px;height:16px">
                        <div><div style="font-weight:600">Trending</div><div style="font-size:12px;color:var(--adm-muted)">Show in trending section</div></div>
                    </label>
                </div>
                <div style="margin-top:24px;display:flex;flex-direction:column;gap:10px">
                    <button type="submit" class="adm-btn adm-btn--gold" style="justify-content:center"><i class="fa-solid fa-floppy-disk"></i> <?= $product ? 'Update Product' : 'Create Product' ?></button>
                    <a href="<?= SITE_URL ?>/admin/products" class="adm-btn adm-btn--ghost" style="justify-content:center">Cancel</a>
                    <?php if ($product): ?>
                    <a href="<?= SITE_URL ?>/product/<?= htmlspecialchars($product['slug']) ?>" target="_blank" class="adm-btn adm-btn--ghost" style="justify-content:center"><i class="fa-solid fa-arrow-up-right-from-square"></i> View in Store</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($product && !empty($product['images'])): ?>
        <div class="admin-card">
            <div class="admin-card__header"><div class="admin-card__title">Current Images</div></div>
            <div class="admin-card__body" style="display:flex;flex-wrap:wrap;gap:8px">
                <?php foreach ($product['images'] as $img): ?>
                <div style="position:relative">
                    <img src="<?= htmlspecialchars($img['image_url']) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:<?= $img['is_primary'] ? '2px solid var(--adm-gold)' : '1px solid var(--adm-border)' ?>">
                    <?php if ($img['is_primary']): ?><div style="position:absolute;bottom:2px;left:2px;background:var(--adm-gold);color:white;font-size:8px;padding:1px 5px;border-radius:3px;font-weight:700">PRIMARY</div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</form>

<style>
.image-url-preview-card,
.image-file-preview-card {
    border: 1px solid var(--adm-border);
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
    box-shadow: 0 10px 24px rgba(28, 22, 14, 0.04);
}
.image-preview-frame {
    aspect-ratio: 1 / 1;
    background: #f6f1e8;
    overflow: hidden;
    position: relative;
}
.image-preview-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transform-origin: center center;
    transition: transform 120ms ease, object-position 120ms ease;
}
.image-preview-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: var(--adm-muted);
    text-align: center;
    padding: 16px;
}
.image-file-preview-controls label {
    display: grid;
    gap: 6px;
    font-size: 12px;
    color: var(--adm-muted);
}
.image-file-preview-controls input[type="range"] {
    width: 100%;
}
.image-file-preview-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
}
</style>

<script>
let imgCount = <?= count($existingImgs) ?>;

const imageUrlList = document.getElementById('image-url-list');
const urlPreviewGrid = document.getElementById('image-url-preview-grid');
const fileInput = document.getElementById('product-image-files');
const filePreviewGrid = document.getElementById('image-file-preview-grid');
const productForm = document.currentScript.closest('form');

let filePreviewStates = [];
let isPreparingUploads = false;

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

function reindexImageRows() {
    const rows = imageUrlList.querySelectorAll('.image-url-row');
    rows.forEach((row, index) => {
        const radio = row.querySelector('input[type="radio"][name="primary_image"]');
        if (radio) radio.value = index;
    });

    const checked = imageUrlList.querySelector('input[type="radio"][name="primary_image"]:checked');
    if (!checked) {
        const firstRadio = imageUrlList.querySelector('input[type="radio"][name="primary_image"]');
        if (firstRadio) firstRadio.checked = true;
    }
}

function removeImageRow(button) {
    const row = button.closest('.image-url-row');
    if (row) row.remove();
    reindexImageRows();
    syncUrlPreviews();
}

function bindUrlInput(input) {
    input.addEventListener('input', syncUrlPreviews);
    input.addEventListener('change', syncUrlPreviews);
}

function renderEmptyUrlPreview() {
    const card = document.createElement('div');
    card.className = 'image-url-preview-card';
    card.innerHTML = '<div class="image-preview-frame"><div class="image-preview-placeholder">No image URL entered yet.</div></div>';
    return card;
}

function syncUrlPreviews() {
    const inputs = imageUrlList.querySelectorAll('input[name="image_urls[]"]');
    urlPreviewGrid.innerHTML = '';

    let hasPreview = false;
    inputs.forEach((input, index) => {
        const url = input.value.trim();
        if (!url) return;

        hasPreview = true;
        const card = document.createElement('div');
        card.className = 'image-url-preview-card';
        card.innerHTML = `
            <div class="image-preview-frame">
                <img src="${escapeHtml(url)}" alt="Image URL preview ${index + 1}">
            </div>
            <div style="padding:10px 12px;font-size:12px;color:var(--adm-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">URL ${index + 1}</div>
        `;
        urlPreviewGrid.appendChild(card);
    });

    if (!hasPreview) {
        urlPreviewGrid.appendChild(renderEmptyUrlPreview());
    }
}

function updateFilePreview(state) {
    if (!state.previewImage) return;
    state.previewImage.style.objectPosition = `${50 + (state.panX / 2)}% ${50 + (state.panY / 2)}%`;
    state.previewImage.style.transform = `scale(${state.zoom})`;
    if (state.zoomLabel) state.zoomLabel.textContent = `${state.zoom.toFixed(2)}x`;
    if (state.panXLabel) state.panXLabel.textContent = `${state.panX}%`;
    if (state.panYLabel) state.panYLabel.textContent = `${state.panY}%`;
}

function createFilePreviewCard(file, objectUrl) {
    const card = document.createElement('div');
    card.className = 'image-file-preview-card';
    card.innerHTML = `
        <div style="padding:12px 12px 0">
            <div class="image-file-preview-head">
                <div>
                    <div style="font-size:13px;font-weight:600;word-break:break-word">${escapeHtml(file.name)}</div>
                    <div style="font-size:11px;color:var(--adm-muted)">${formatFileSize(file.size)} · square crop preview</div>
                </div>
                <button type="button" class="adm-btn adm-btn--ghost adm-btn--sm" data-reset-preview>Reset</button>
            </div>
        </div>
        <div class="image-preview-frame" style="margin:0 12px;border-radius:10px">
            <img alt="Selected file preview" src="${escapeHtml(objectUrl)}">
        </div>
        <div class="image-file-preview-controls" style="padding:12px;display:grid;gap:10px">
            <label>Zoom <span data-zoom-label style="font-size:11px;color:var(--adm-stone);font-weight:500"></span><input data-zoom type="range" min="1" max="2.5" step="0.01" value="1"></label>
            <label>Horizontal <span data-panx-label style="font-size:11px;color:var(--adm-stone);font-weight:500"></span><input data-panx type="range" min="-100" max="100" step="1" value="0"></label>
            <label>Vertical <span data-pany-label style="font-size:11px;color:var(--adm-stone);font-weight:500"></span><input data-pany type="range" min="-100" max="100" step="1" value="0"></label>
        </div>
    `;

    const previewImage = card.querySelector('img');
    const zoomInput = card.querySelector('[data-zoom]');
    const panXInput = card.querySelector('[data-panx]');
    const panYInput = card.querySelector('[data-pany]');
    const zoomLabel = card.querySelector('[data-zoom-label]');
    const panXLabel = card.querySelector('[data-panx-label]');
    const panYLabel = card.querySelector('[data-pany-label]');
    const resetButton = card.querySelector('[data-reset-preview]');

    const state = {
        file,
        objectUrl,
        zoom: 1,
        panX: 0,
        panY: 0,
        previewImage,
        zoomLabel,
        panXLabel,
        panYLabel,
    };

    zoomInput.addEventListener('input', () => {
        state.zoom = parseFloat(zoomInput.value);
        updateFilePreview(state);
    });
    panXInput.addEventListener('input', () => {
        state.panX = parseInt(panXInput.value, 10);
        updateFilePreview(state);
    });
    panYInput.addEventListener('input', () => {
        state.panY = parseInt(panYInput.value, 10);
        updateFilePreview(state);
    });
    resetButton.addEventListener('click', () => {
        state.zoom = 1;
        state.panX = 0;
        state.panY = 0;
        zoomInput.value = '1';
        panXInput.value = '0';
        panYInput.value = '0';
        updateFilePreview(state);
    });

    state.zoomInput = zoomInput;
    state.panXInput = panXInput;
    state.panYInput = panYInput;
    state.card = card;

    updateFilePreview(state);
    return state;
}

function clearFilePreviews() {
    filePreviewStates.forEach(state => {
        if (state.objectUrl) URL.revokeObjectURL(state.objectUrl);
    });
    filePreviewStates = [];
    filePreviewGrid.innerHTML = '';
}

function handleFileSelection() {
    clearFilePreviews();

    const files = Array.from(fileInput.files || []);
    if (!files.length) {
        filePreviewGrid.innerHTML = '<div class="image-file-preview-card" style="padding:14px;color:var(--adm-muted);font-size:12px">No image files selected yet.</div>';
        return;
    }

    files.forEach(file => {
        const objectUrl = URL.createObjectURL(file);
        const state = createFilePreviewCard(file, objectUrl);
        filePreviewStates.push(state);
        filePreviewGrid.appendChild(state.card);
    });
}

async function imageFileToCroppedFile(state) {
    const image = await new Promise((resolve, reject) => {
        const previewImage = new Image();
        previewImage.onload = () => resolve(previewImage);
        previewImage.onerror = reject;
        previewImage.src = state.objectUrl;
    });

    const canvasSize = 1400;
    const canvas = document.createElement('canvas');
    canvas.width = canvasSize;
    canvas.height = canvasSize;

    const context = canvas.getContext('2d');
    const baseScale = Math.max(canvasSize / image.naturalWidth, canvasSize / image.naturalHeight);
    const scale = baseScale * state.zoom;
    const drawnWidth = image.naturalWidth * scale;
    const drawnHeight = image.naturalHeight * scale;
    const maxOffsetX = Math.max(0, drawnWidth - canvasSize);
    const maxOffsetY = Math.max(0, drawnHeight - canvasSize);
    const x = (canvasSize - drawnWidth) / 2 + (state.panX / 100) * (maxOffsetX / 2);
    const y = (canvasSize - drawnHeight) / 2 + (state.panY / 100) * (maxOffsetY / 2);

    context.fillStyle = '#ffffff';
    context.fillRect(0, 0, canvasSize, canvasSize);
    context.drawImage(image, x, y, drawnWidth, drawnHeight);

    const mimeType = state.file.type === 'image/png' ? 'image/png' : (state.file.type === 'image/webp' ? 'image/webp' : 'image/jpeg');
    const extension = mimeType === 'image/png' ? 'png' : (mimeType === 'image/webp' ? 'webp' : 'jpg');

    const blob = await new Promise((resolve, reject) => {
        canvas.toBlob(result => {
            if (result) resolve(result);
            else reject(new Error('Unable to crop image.'));
        }, mimeType, mimeType === 'image/jpeg' ? 0.92 : undefined);
    });

    const baseName = state.file.name.replace(/\.[^.]+$/, '');
    return new File([blob], `${baseName}.${extension}`, { type: mimeType });
}

async function prepareFileUploads() {
    if (!filePreviewStates.length || !fileInput?.files?.length) return false;

    const dataTransfer = new DataTransfer();
    for (const state of filePreviewStates) {
        const croppedFile = await imageFileToCroppedFile(state);
        dataTransfer.items.add(croppedFile);
    }

    fileInput.files = dataTransfer.files;
    return true;
}

productForm?.addEventListener('submit', async (event) => {
    if (isPreparingUploads) return;
    if (!filePreviewStates.length || !fileInput?.files?.length) return;

    event.preventDefault();
    isPreparingUploads = true;

    try {
        await prepareFileUploads();
        HTMLFormElement.prototype.submit.call(productForm);
    } catch (error) {
        console.error(error);
        isPreparingUploads = false;
        alert('Unable to prepare the image previews for upload. Please try again.');
    }
});

document.querySelectorAll('input[name="image_urls[]"]').forEach(bindUrlInput);
reindexImageRows();
syncUrlPreviews();
if (fileInput) {
    fileInput.addEventListener('change', handleFileSelection);
    handleFileSelection();
}

function addImageRow() {
    const list = document.getElementById('image-url-list');
    const row = document.createElement('div');
    row.className = 'image-url-row';
    row.style = 'display:flex;gap:10px;margin-bottom:10px;align-items:center';
    row.innerHTML = `
        <input class="adm-input" name="image_urls[]" type="url" placeholder="https://..." style="flex:1">
        <label style="display:flex;align-items:center;gap:6px;font-size:13px;white-space:nowrap">
            <input type="radio" name="primary_image" value="${imgCount++}"> Primary
        </label>
        <button type="button" onclick="removeImageRow(this)" style="color:#c0392b;font-size:18px;padding:0 6px;background:none;border:none;cursor:pointer">×</button>
    `;
    list.appendChild(row);
    const urlInput = row.querySelector('input[name="image_urls[]"]');
    bindUrlInput(urlInput);
    reindexImageRows();
    syncUrlPreviews();
}
</script>

<?php require __DIR__ . '/layout/footer.php'; ?>
