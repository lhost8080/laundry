# X-Laundry — Deployment Guide

Covers shared hosting (Namecheap/cPanel) and VPS. Work top to bottom; the
preflight command at the end is the gate.

---

## 0. Before you start — required credentials

| Item | Where to get it | Blocker? |
|---|---|---|
| Paystack / Flutterwave **live keys** | Gateway dashboard | **Yes** — without keys the gateways run in dev-mock mode (auto-approves payments). The app refuses this in production. |
| Flutterwave **Secret hash** | Dashboard → Settings → Webhooks | Yes, if using Flutterwave |
| **SMTP** credentials | Your mail provider | **Yes** — no email = no verification, resets, or order notices |
| **Domain + SSL** | Host | **Yes** |

---

## 1. Upload & install

```bash
git clone <your-repo> x-laundry && cd x-laundry
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

> **Shared hosting:** point the domain's document root at `public/`. Never expose
> the project root — `.env`, `storage/`, and the database must not be web-reachable.

## 2. Configure

```bash
cp .env.production.example .env
# fill in every REQUIRED value
php artisan key:generate
```

## 3. Database

**MySQL (recommended for real traffic)** — create the DB, set `DB_*` in `.env`.
SQLite serializes writes and will bottleneck under concurrent orders; it's fine
only for a single small shop. If using SQLite: `touch database/database.sqlite`
and put it **outside** the web root or deny access to it.

```bash
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force   # scaffolding only
php artisan storage:link
```

`ProductionSeeder` seeds settings, modules, menus and legal pages, and creates a
**single super-admin with a generated password** (printed once). It seeds **no**
demo data. Never run `DatabaseSeeder` in production — that's the demo/dev seeder
and it creates accounts with the password `password`.

## 4. Optimize

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Re-run these after any `.env` or route change.

## 5. Cron — one entry drives everything

```cron
* * * * * cd /path/to/x-laundry && php artisan schedule:run >> /dev/null 2>&1
```

This drains the queue (order notifications are queued) and runs
`subscriptions:renew` daily. **Without it, notification emails never send.**

On a VPS you can instead run a persistent worker via supervisor:
`php artisan queue:work --tries=3`.

## 6. Webhooks

Register these in each gateway dashboard:

| Gateway | URL | Verification |
|---|---|---|
| Paystack | `https://your-domain.com/api/v1/webhooks/paystack` | HMAC-SHA512 of body w/ secret key |
| Flutterwave | `https://your-domain.com/api/v1/webhooks/flutterwave` | `verif-hash` = your Secret hash |

Both are idempotent — safe to retry.

## 7. Preflight — must pass

```bash
php artisan xlaundry:production-check
```

Exits non-zero and lists blockers if debug is on, `APP_URL` is wrong, no gateway
is configured, mail is unroutable, storage isn't linked/writable, or an admin is
still using the demo password. **Do not go live until this exits 0.**

## 8. Post-deploy

- [ ] Log in as admin → **change the password**
- [ ] Admin → Settings: branding, contact, WhatsApp, bank details, gateway keys
- [ ] Admin → Modules: disable what this business doesn't use
- [ ] Place a **real low-value test order** end-to-end and confirm the webhook marks it paid
- [ ] Verify an order-status email actually arrives
- [ ] Set up **DB backups** (host cron / provider snapshots)
- [ ] Consider error monitoring (Sentry, Bugsnag, or `LOG_LEVEL=error` + log shipping)

---

## Security notes

- Rate limiting is on: web login locks out after 5 failed attempts/email+IP; API
  auth 10/min; authenticated API 60/min per user.
- Keep `APP_DEBUG=false`. It is the single most common production leak.
- `SESSION_SECURE_COOKIE=true` requires HTTPS.
- Rotate `APP_KEY` only with a plan — it invalidates existing sessions and any
  encrypted column values.

## Updating

```bash
php artisan down
git pull && composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
```
