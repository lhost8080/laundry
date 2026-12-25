# X-Laundry — Installation Guide

## Requirements

- PHP **8.3+** with extensions: `pdo_sqlite` (default) or `pdo_mysql`, `mbstring`,
  `openssl`, `fileinfo`, `gd` (image uploads), `curl`, `bcmath`
- **Composer 2**
- Node.js 18+ **only** if you plan to rebuild front-end tooling (not required —
  the template ships pre-built CSS/JS in `public/assets`)

---

## 1. Local / VPS installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 and sign in at `/admin` with
`admin@xlaundry.com` / `password`. **Change this password immediately.**

---

## 2. Using MySQL instead of SQLite

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xlaundry
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

Create the database, then:

```bash
php artisan migrate:fresh --seed
```

---

## 3. Shared hosting (e.g. Namecheap cPanel)

1. Upload the project **outside** `public_html` (e.g. `~/xlaundry`).
2. Move the **contents** of `public/` into `public_html/` (or point the domain's
   document root to the project's `public/` folder if the host allows).
3. In `public_html/index.php`, update the two require paths to point at your
   project location:
   ```php
   require __DIR__.'/../xlaundry/vendor/autoload.php';
   $app = require_once __DIR__.'/../xlaundry/bootstrap/app.php';
   ```
4. Set file permissions: `storage/` and `bootstrap/cache/` must be writable (755/775).
5. Configure `.env` (`APP_ENV=production`, `APP_DEBUG=false`, correct `APP_URL`, DB).
6. From SSH (or a scheduled/one-off job):
   ```bash
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```
   If `storage:link` is unavailable on the host, manually create a symlink from
   `public_html/storage` → `../xlaundry/storage/app/public`, or copy the folder.

---

## 4. Production optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

Set in `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
QUEUE_CONNECTION=database   # run: php artisan queue:work
CACHE_STORE=database        # or redis/file
```

Run the queue worker (for emails/notifications) via Supervisor or a cron:
`php artisan queue:work --tries=3`.

Clear caches after any `.env` or route change: `php artisan optimize:clear`.

---

## 5. Nigerian-market configuration

Set these in `.env` (or later in **Admin → Settings**):

```env
XLAUNDRY_CURRENCY=NGN
XLAUNDRY_CURRENCY_SYMBOL="₦"
PAYSTACK_PUBLIC_KEY=
PAYSTACK_SECRET_KEY=
FLUTTERWAVE_PUBLIC_KEY=
FLUTTERWAVE_SECRET_KEY=
WHATSAPP_NUMBER=+234...
CONTACT_PHONE=+234...
GOOGLE_MAPS_API_KEY=
```

---

## 6. Email (verification, password reset, notifications)

Configure an SMTP mailer in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="hello@yourdomain.com"
MAIL_FROM_NAME="X-Laundry"
```

By default `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log` — handy
for local testing.

---

## 7. Re-seeding demo data

```bash
php artisan migrate:fresh --seed   # wipes DB and reloads template demo content
```

Individual seeders:
`php artisan db:seed --class=SettingsSeeder` (or `ContentSeeder`, `MenuSeeder`, …).

---

## Troubleshooting

| Symptom | Fix |
|---------|-----|
| Images/uploads 404 | Run `php artisan storage:link` (or create the symlink manually) |
| Blank page / 500 | Set `APP_DEBUG=true` temporarily; check `storage/logs/laravel.log` |
| Menu links wrong host | Menus store relative paths; re-run `php artisan db:seed --class=MenuSeeder` |
| Settings changes not showing | Settings are cached — saving flushes automatically; else `php artisan cache:clear` |
| Routes not found after deploy | `php artisan route:clear` then `route:cache` |
