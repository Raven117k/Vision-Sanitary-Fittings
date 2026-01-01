# VISION — Sanitary Fittings

![VISION Logo](./logo.svg)

A clean, modern e-commerce website for sanitary fittings and bathroom/kitchen sets. Built with classic PHP + MySQL and a polished responsive frontend using Bootstrap, custom CSS, and lightweight JS. This repository contains both the public storefront and an admin portal for product management.

---

**Highlights:**
- Elegant, responsive product catalogue with featured sections and categories.
- Admin portal to add/update/delete products and manage images.
- File-based, lightweight PHP/MySQL architecture suitable for shared hosting or local LAMP/WAMP setups.
- Visual dashboards and admin utilities included via integrated libraries.

**Live Preview:**
- Not included. Deploy locally (instructions below) to run the site.

---

**Features**
- Product catalog with categories (Bathroom Tap, Kitchen-Sets) and featured products
- Product detail pages with image gallery and badges
- Admin panel (core/) with login authentication, add/update/delete products
- Image uploads for each product (img_1 .. img_4)
- Responsive, mobile-first design and accessible navigation
- Search & simple filters (front-end friendly)
- Downloadable catalogue PDF (assets/vision.pdf)

---

**Tech Stack**
- PHP (procedural, MySQLi prepared statements)
- MySQL (or MariaDB)
- HTML5, CSS3, JavaScript
- Bootstrap 5
- jQuery
- Font Awesome (icons)
- ApexCharts (admin visualizations — included under core/assets/libs)
- SimpleBar (theming/scrollbars)

---

**Repository Structure (essential paths)**
- `index.php` — Frontpage (hero, features, products)
- `header.php`, `footer.php` — Shared layout
- `assets/` — CSS, JS, images, product images
- `product-img/` and `assets/product-img/` — product images
- `core/` — Admin portal (login.php, add-product.php, list-products.php, update/delete scripts)
- `conn.php` / `server-conn.php` — Database connection files

---

**Database (example schema)**

Run these SQL snippets to create minimal tables used by the app (adjust types as needed):

```sql
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `model_no` VARCHAR(100),
  `price` DECIMAL(10,2) DEFAULT 0,
  `old_price` DECIMAL(10,2) DEFAULT 0,
  `colors` VARCHAR(255),
  `warranty` VARCHAR(100),
  `rating` VARCHAR(10),
  `reviews` VARCHAR(50),
  `sold_count` INT DEFAULT 0,
  `material` VARCHAR(255),
  `cartridge` VARCHAR(255),
  `img_1` VARCHAR(255),
  `img_2` VARCHAR(255),
  `img_3` VARCHAR(255),
  `img_4` VARCHAR(255),
  `descrip` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Notes: `login.php` in `core/` expects a `users` table with a hashed `password` (use `password_hash()` to insert records).

---

**Installation & Local Setup**
1. Place the project folder in your web server root (e.g., `htdocs` for XAMPP or `www` for WAMP).
2. Create a MySQL database and import the schema above.
3. Update `conn.php` (or `server-conn.php`) with your DB credentials.
4. Ensure `assets/product-img/` (or `product-img/`) is writable for image uploads.
5. Create an admin user (sample):

```php
// from a PHP terminal or a small script
$pass = password_hash('yourpassword', PASSWORD_DEFAULT);
INSERT INTO users (username, password) VALUES ('admin', '$pass');
```

6. Access the public site at `http://localhost/<project-folder>/index.php` and the admin at `http://localhost/<project-folder>/core/login.php`.

---

**Admin Panel**
- Login: `core/login.php` (checks `users` table and uses `password_verify()`)
- Add Product: `core/add-product.php` (supports up to 4 images, moves files to `assets/product-img/`)
- Product List: `core/list-products.php` (edit/delete links use `update-product.php` and `delete-product.php`)

Security notes: the admin uses session-based auth and prepared statements, but:
- Sanitize all inputs further if enabling public admin access.
- Protect uploads and validate file types/sizes.

---

**Styling & Assets**
- Primary color: #da3732 (accent)
- Custom CSS in `assets/css/style.css` with responsive grid cards and navbar behaviors
- JS behaviors in `assets/js/script.js` (simple dropdowns, nav highlighting)

---

**Developer Notes & Next Improvements**
- Convert procedural PHP to a minimal MVC structure for maintainability.
- Add CSRF protection to forms and strengthen input validation.
- Move DB credentials to environment variables or a protected config file.
- Add pagination, search, and advanced filters for the storefront.
- Add unit/integration tests for the admin endpoints.

---

**Screenshots & Visuals**
- The project contains assets and a hero banner; to capture screenshots: open `index.php` and `core/list-products.php` in browser and take responsive captures (desktop/tablet/mobile).

**Credits**
- Built with Bootstrap, jQuery, ApexCharts, SimpleBar, and Font Awesome.

**License**
- Add a license file (e.g., MIT) if you plan to open-source this project.

---

If you want, I can:
- Add a `LICENSE` file (MIT) and populate sample SQL imports.
- Harden upload handling and add file-type checks.
- Convert README to a visually richer HTML landing page.

