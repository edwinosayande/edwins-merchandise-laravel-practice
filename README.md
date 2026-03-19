# 🛍️ Edwin's Merchandise — Laravel E-Commerce System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-XAMPP-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

> A full-featured e-commerce web application built with Laravel 12, MySQL, and Bootstrap 5.
> Developed as a learning project to demonstrate core Laravel concepts including MVC architecture,
> Eloquent ORM, authentication, middleware, and Blade templating.


## ✨ Features

### Customer Side
- 🔐 User registration and login with show/hide password
- 🛍️ Product catalog with search, filters, and sorting
- 📦 Product detail pages with size and color selection
- 🛒 Shopping cart — add, update quantity, remove items
- 💳 Checkout with shipping details and payment method selection
- 📋 Order history with real-time status tracking timeline
- 👤 Customer profile management

### Admin Side
- 📊 Admin dashboard with sales stats and low stock alerts
- ➕ Add, edit, and manage products with image upload
- 🏷️ Manage product categories
- 📬 View and update order statuses (Pending → Processing → Shipped → Delivered)
- 🔒 Admin-only access protected by custom middleware

---

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| PHP 8.2 | Server-side programming language |
| Laravel 12 | PHP web framework (MVC architecture) |
| MySQL (XAMPP) | Database |
| Eloquent ORM | Database interaction without writing raw SQL |
| Blade Templates | HTML templating engine |
| Bootstrap 5 | Frontend CSS framework |
| Bootstrap Icons | Icon library |
| Vite | Frontend asset bundler |

---

## 📁 Project Structure

```
edwins-merchandise/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/         ← Page logic (HomeController, ProductController etc.)
│   │   │   └── Admin/           ← Admin-specific controllers
│   │   └── Middleware/
│   │       └── AdminMiddleware  ← Blocks non-admins from /admin pages
│   └── Models/                  ← Database table representatives
│       ├── User.php
│       ├── Product.php
│       ├── Category.php
│       ├── Order.php
│       ├── OrderItem.php
│       └── CartItem.php
│
├── database/
│   ├── migrations/              ← Files that create database tables
│   └── seeders/                 ← Files that insert sample data
│
├── resources/
│   └── views/                   ← All HTML pages (Blade templates)
│       ├── layouts/app.blade.php ← Master layout (navbar + footer)
│       ├── home.blade.php
│       ├── products/
│       ├── cart/
│       ├── checkout/
│       ├── orders/
│       ├── auth/
│       └── admin/
│
├── routes/
│   └── web.php                  ← All website URLs defined here
│
└── bootstrap/
    └── app.php                  ← Middleware registration
```

---

## ⚙️ Installation & Setup

### Requirements
- PHP 8.2+
- Composer
- Node.js 22+
- XAMPP (Apache + MySQL)

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOURUSERNAME/edwins-merchandise.git
cd edwins-merchandise
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install frontend dependencies**
```bash
npm install
```

**4. Set up environment file**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure your database in `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edwins_merchandise
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
BCRYPT_ROUNDS=10
```

**6. Create the database**

Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `edwins_merchandise`

**7. Run migrations and seed sample data**
```bash
php artisan migrate --seed
```

**8. Link storage for image uploads**
```bash
php artisan storage:link
```

**9. Build frontend assets**
```bash
npm run dev
```

**10. Start the development server**
```bash
php artisan serve
```

Visit: `http://127.0.0.1:8000`

---

## 🔑 Default Login Credentials

### Admin Account
| Field | Value |
|-------|-------|
| Email | admin@edwinsmerchandise.com |
| Password | admin123 |
| Access | `/admin` dashboard |

### Test Customer Account
| Field | Value |
|-------|-------|
| Email | customer@test.com |
| Password | password |
| Access | Shop, cart, orders |

> ⚠️ **Important:** Change these passwords before deploying to a live server.

---

## 🗄️ Database Schema

| Table | Purpose |
|-------|---------|
| `users` | Customers and admin accounts |
| `categories` | Product categories (Clothing, Electronics etc.) |
| `products` | All products for sale |
| `cart_items` | Items added to cart before checkout |
| `orders` | Confirmed customer purchases |
| `order_items` | Individual product lines within each order |
| `wishlists` | Products saved for later |

---

## 🔐 Security Features

- Passwords hashed using **bcrypt** (never stored as plain text)
- **CSRF protection** on all forms
- **Mass assignment protection** on all models
- **Admin middleware** blocks unauthorized access to `/admin`
- **Auth middleware** blocks unauthenticated access to cart/orders
- User input validated before saving to database

---

## 📚 Laravel Concepts Demonstrated

This project covers the following Laravel concepts:

- ✅ MVC Architecture (Models, Views, Controllers)
- ✅ Routing (GET, POST, PUT, DELETE, named routes, route groups)
- ✅ Middleware (authentication, custom admin role check)
- ✅ Eloquent ORM (relationships, scopes, eager loading)
- ✅ Database Migrations and Seeders
- ✅ Blade Templating (layouts, sections, components, directives)
- ✅ Form Validation
- ✅ File Upload and Storage
- ✅ Session and Flash Messages
- ✅ Database Transactions
- ✅ Pagination

---

## 👨‍💻 Developer

**Built by:** Osayande Edwin Eboseta
**Course/Program:** Laravel Practice
**Year:** 2026

---

## 📄 License

This project was built for learning purposes.