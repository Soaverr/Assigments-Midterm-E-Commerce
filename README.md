# Smart Grocery E-Commerce System

A production-ready Laravel 12 grocery e-commerce platform with customer storefront, AdminLTE admin dashboard, KHQR payments, Google Maps delivery location, Telegram order alerts, and order tracking.

## Features

- **Customer:** Homepage slider, categories, product search/filter, cart, checkout with maps, COD/KHQR payments, wishlist, profile, order tracking timeline
- **Admin:** Dashboard stats & charts, products (multi-image), categories, orders, payments verification, customers, banners
- **Integrations:** Telegram bot notifications, Google Maps geolocation, dynamic KHQR QR codes

## Install

See **[INSTALLATION.md](INSTALLATION.md)** for full setup steps.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```

**Demo logins:** `admin@smartgrocery.kh` / `customer@smartgrocery.kh` — password: `password`

## Tech Stack

Laravel 12 · PHP 8.2+ · MySQL · Bootstrap 5 · jQuery · AJAX · AdminLTE · SweetAlert2 · DataTables · Chart.js

## License

MIT
