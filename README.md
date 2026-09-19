# IPTV SHINJI — Laravel + Blade

A responsive Laravel 12 / Blade recreation of the supplied IPTV SHINJI website. It includes the home, subscriptions, installation, blog, article, contact and FAQ pages, shared Blade components, responsive navigation, device-aware pricing, countdowns, installation filters, blog search and a validated contact form.

## Run locally

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Configure

Set these values in `.env`:

```env
SHINJI_WHATSAPP_URL=https://wa.me/YOUR_NUMBER
SHINJI_SUPPORT_EMAIL=you@example.com
```

The contact form validates submissions and writes them to the Laravel log. Connect `ContactController` to your mail provider before production use.
