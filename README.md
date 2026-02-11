# 22GKCRM - Child Center CRM & LMS

A comprehensive CRM and LMS for child centers, built with Laravel 11 and Filament v3.

## Features

- **Leads Kanban**: Visualize leads pipeline with drag-and-drop status changes.
- **Attendance Tracker**: Matrix view for daily attendance tracking by group.
- **Finance**: Management of monthly charges and billing periods.
- **Groups**: Class management with capacity tracking.
- **Integrations**: Telegram Login, Tilda Webhook handler.
- **Traffic**: Simple UTM campaign analytics.

## Setup

1. **Clone & Install**
   ```bash
   git clone <repo>
   composer install
   npm install && npm run build
   ```

2. **Database**
   Configure `.env` (MySQL recommended) and run migrations:
   ```bash
   php artisan migrate --seed
   ```
   Admin user created: `admin@globokids.ru` / `password`

3. **Telegram Auth**
   Set `TELEGRAM_BOT_TOKEN` and `TELEGRAM_BOT_USERNAME` in `.env`.
   For local testing, use `ngrok http 8000`.

4. **Tilda Webhook**
   Point Tilda forms to `https://your-domain.com/webhooks/tilda`.

## Tech Stack
- Laravel 11
- Filament v3 (Admin Panel)
- Livewire
- TailwindCSS
