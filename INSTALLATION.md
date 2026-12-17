# Smart Grocery E-Commerce System — Installation Guide

## Requirements

- PHP 8.2+ (8.3 recommended)
- Composer
- MySQL 8+
- Apache/Nginx (XAMPP supported)
- Node.js (optional, for Vite assets)

## Quick Start (XAMPP)

### 1. Configure environment

```bash
cd c:\xampp\htdocs\laravell\myapp
copy .env.example .env
```

Edit `.env`:

```env
APP_NAME="Smart Grocery"
APP_URL=http://localhost/laravell/myapp/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_grocery
DB_USERNAME=root
DB_PASSWORD=

# Telegram (optional)
TELEGRAM_ENABLED=true
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id

# Google Maps (checkout location)
GOOGLE_MAPS_API_KEY=your_google_maps_api_key

# KHQR merchant config
KHQR_ABA_MERCHANT_ID=your_aba_id
KHQR_ABA_MERCHANT_NAME=Smart Grocery
KHQR_ACLEDA_MERCHANT_ID=your_acleda_id
KHQR_ACLEDA_MERCHANT_NAME=Smart Grocery

SHIPPING_BASE_FEE=1.50
FREE_SHIPPING_MINIMUM=50
```

### 2. Create database

In phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE smart_grocery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Install & migrate

```bash
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
```

### 4. Apache virtual host (recommended)

Point document root to `myapp/public`, or access via:

`http://localhost/laravell/myapp/public`

### 5. Default login accounts

| Role     | Email                    | Password  |
|----------|--------------------------|-----------|
| Admin    | admin@smartgrocery.kh    | password  |
| Customer | customer@smartgrocery.kh | password  |

- **Storefront:** `/`
- **Admin panel:** `/admin`

## Telegram Bot Setup

1. Message [@BotFather](https://t.me/BotFather) on Telegram → `/newbot`
2. Copy the bot token to `TELEGRAM_BOT_TOKEN`
3. Get your chat ID (message the bot, then visit `https://api.telegram.org/bot<TOKEN>/getUpdates`)
4. Set `TELEGRAM_CHAT_ID` and `TELEGRAM_ENABLED=true`

## Google Maps Setup

1. Enable **Maps JavaScript API** and **Geocoding API** in Google Cloud Console
2. Add your API key to `GOOGLE_MAPS_API_KEY`
3. Restrict the key to your domain in production

## KHQR Payments

- Customer selects **ABA KHQR** or **ACLEDA KHQR** at checkout
- Dynamic QR is generated from order amount and merchant config
- Customer uploads payment screenshot
- Admin verifies payment under **Orders** or **Payments**

## Project Structure Highlights

- `app/Repositories` — Repository pattern
- `app/Services` — Cart, Order, Telegram, KHQR, Payment, Dashboard
- `app/Policies` — Authorization
- `resources/views/frontend` — Bootstrap 5 storefront
- `resources/views/admin` — AdminLTE dashboard

## Production Checklist

- Set `APP_ENV=production`, `APP_DEBUG=false`
- Configure queue worker for notifications: `php artisan queue:work`
- Enable HTTPS
- Set secure session/cookie settings
- Run `php artisan config:cache` and `route:cache`

## Troubleshooting

- **Images not showing:** Run `php artisan storage:link`
- **403 on admin:** Login with admin account
- **Maps not loading:** Check API key and billing on Google Cloud
