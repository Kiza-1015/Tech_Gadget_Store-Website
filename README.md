# Tech Gadget Store

A full-stack e-commerce web application for buying and managing tech gadgets, built with PHP and MySQL.

---

## Tech Stack

- **Backend:** PHP (vanilla, no framework)
- **Database:** MySQL via MySQLi
- **Frontend:** HTML, CSS, JavaScript (no frameworks)
- **Auth:** PHP sessions with `password_hash()` / `password_verify()`
- **Dev environment:** XAMPP / MAMP (localhost)

---

## Features

### Customer
- Register and log in securely
- Browse products with category filtering, search, and pagination
- View full product detail pages
- Add/remove items and adjust quantities in cart
- Checkout with shipping address
- View past order history
- Submit a contact message

### Admin Panel (`/admin`)
- Dashboard with total users, orders, products, and revenue stats
- Add, edit, and delete products
- View and update order statuses (pending → processing → shipped → delivered → cancelled)
- View and delete customer contact messages
- Manage registered users

---

## Database Schema

| Table | Description |
|---|---|
| `users` | Customers and admins (role-based) |
| `categories` | Product categories |
| `products` | Product listings with stock |
| `orders` | Customer orders |
| `order_items` | Line items per order |
| `cart` | Active cart items per user |
| `contact_messages` | Messages submitted via contact form |

---

## Setup

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache (XAMPP / MAMP / Laragon)

### Steps

1. Clone the repository into your web server's root directory (e.g. `htdocs/`)
2. Import the database schema:
   ```
   mysql -u root -p < sql/database.sql
   ```
3. Update credentials in `includes/db.php` if needed (default: `root` / no password)
4. Visit `http://localhost/tech-gadget-store/`

### Default Admin Account
| Field | Value |
|---|---|
| Email | `admin@techstore.com` |
| Password | `admin123` |

---

## Project Structure

```
tech-gadget-store/
├── admin/              # Admin panel pages
├── css/                # Stylesheet
├── includes/           # DB connection, auth helpers, header/footer
├── js/                 # Frontend JavaScript
├── sql/                # Database schema and seed data
├── index.php           # Homepage
├── products.php        # Product listing
├── product-detail.php  # Single product view
├── cart.php            # Shopping cart
├── checkout.php        # Checkout page
├── order-history.php   # Customer order history
├── login.php
├── register.php
├── logout.php
└── contact.php
```
