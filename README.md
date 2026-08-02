<div align="center">

# 🪵 WOODZILLA

### Premium Luxury Furniture E-Commerce Platform

A modern furniture store built with **Core PHP, MySQL & Vanilla JavaScript**.

<br>

<img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white">
<img src="https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black">
<img src="https://img.shields.io/badge/Apache-Mod_Rewrite-D22128?style=flat-square&logo=apache">

<br><br>

**Luxury UI · Smart Pricing · AJAX Cart · Wishlist · Reviews · Admin Dashboard**

</div>

---

## ✨ Features

### 🛍️ Storefront

* Luxury responsive design
* Hero slider & promotional banners
* AJAX live product search
* Category, material & price filters
* Material-based pricing & stock
* Smart quantity discounts
* Time-based sales & countdowns
* Cart with coupon support
* Buy Now & checkout
* Wishlist
* Product reviews
* Order history & tracking
* WhatsApp integration
* Customer authentication

### ⚙️ Admin Panel

* Dashboard & sales analytics
* Product CRUD
* Product images & material variants
* Order management
* Discounts & coupons
* Banner management
* Categories & materials
* Customer management
* Review moderation
* Store settings

---

## 🏗️ Architecture

```text
Browser
   ↓
Router
   ↓
Controllers
   ↓
Models
   ↓
MySQL
```

Lightweight **MVC-inspired Core PHP architecture** with Vanilla JS and AJAX APIs.

---

## 📁 Structure

```text
woodzilla/
├── config/          # Database & helpers
├── models/          # Product, Cart, User, Order
├── controllers/     # Application controllers
├── views/           # Storefront pages
├── api/             # AJAX endpoints
├── assets/          # CSS, JS & uploads
├── admin/            # Admin panel
├── database.sql      # Database schema & sample data
├── index.php         # Main router
└── .htaccess         # URL routing
```

---

## 🛠️ Tech Stack

| Layer           | Technology                |
| --------------- | ------------------------- |
| Frontend        | HTML5 · CSS3 · Vanilla JS |
| Backend         | Core PHP 8+               |
| Database        | MySQL / MariaDB           |
| Server          | Apache                    |
| Charts          | Chart.js                  |
| Icons           | Font Awesome              |
| Auth            | PHP Sessions + bcrypt     |
| Database Access | PDO                       |

---

## 🚀 Quick Setup

### 1. Place the project

```text
XAMPP → C:/xampp/htdocs/woodzilla/
WAMP  → C:/wamp64/www/woodzilla/
Linux → /var/www/html/woodzilla/
```

### 2. Create Database

Create a database named:

```text
woodzilla
```

Then import:

```text
database.sql
```

### 3. Configure

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'woodzilla');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_URL', 'http://localhost/woodzilla');
```

### 4. Enable Apache Rewrite

Ensure `mod_rewrite` and `.htaccess` overrides are enabled.

### 5. Open

```text
Storefront → http://localhost/woodzilla/
Admin      → http://localhost/woodzilla/admin
```

---

## 🔐 Demo Credentials

| Role     | Email                 | Password   |
| -------- | --------------------- | ---------- |
| Admin    | `admin@woodzilla.com` | `password` |
| Customer | `sarah@example.com`   | `password` |
| Customer | `james@example.com`   | `password` |

> ⚠️ Change all demo passwords before production.

---

## 🔒 Security

* PDO prepared statements
* bcrypt password hashing
* Session-based authentication
* Admin role protection
* XSS-safe output handling
* File upload validation

> **Production:** Add CSRF tokens, HTTPS, secure database credentials and automated backups.

---

## 🎨 Design

```text
Background   #f8f5f0
Dark         #2a1f15
Wood         #8b6545
Gold         #c8a97e
```

**Cormorant Garamond** · **DM Sans** · **DM Mono**

Fully responsive across desktop, tablet and mobile.

---

<div align="center">

### 🪵 WOODZILLA

**Built with precision. Designed for luxury.**

`PHP` · `MySQL` · `Vanilla JS` · `Apache`

</div>
