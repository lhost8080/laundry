<h1 align="center">X-Laundry — Laundry & Dry Cleaning Management System</h1>

<p align="center">
  A cloud-ready, multi-branch laundry business platform built with Laravel 13 —
  dynamic CMS website, full admin panel, online booking, rider logistics,
  payments &amp; wallet, and a Sanctum REST API for mobile apps.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white">
  <img alt="Sanctum" src="https://img.shields.io/badge/API-Laravel%20Sanctum-FF2D20">
  <img alt="Tests" src="https://img.shields.io/badge/tests-73%20passing-2ea44f">
  <img alt="License" src="https://img.shields.io/badge/license-MIT-blue">
</p>

---

## 📋 Overview

**X-Laundry** is a complete laundry & dry-cleaning management platform designed
for the **Nigerian market**. It is not just a website — it runs the whole
business: a fully editable marketing site, online booking that turns into real
orders moving through a **16-stage fulfilment workflow**, pickup & delivery with
a **rider portal**, **Paystack/Flutterwave** payments with wallet and webhooks,
loyalty & subscriptions, an e-commerce shop, inventory, CRM, and reporting.

Every page, price, service, and setting is editable from the admin panel — and
every major feature is a **toggleable module**, so the same codebase scales from
a single neighbourhood shop to a multi-branch franchise. A **Sanctum-secured REST
API** powers future Flutter customer & rider apps.

## ✨ Features

- **Dynamic CMS website** — homepage (15 editable sections), services, pricing, team, gallery, blog, FAQ, contact — all database-driven, no code edits needed.
- **Admin panel** — dashboard with live KPIs + CRUD for every content type, a tabbed **Site Settings** editor, and **modular feature toggles**.
- **Authentication & RBAC** — register/login/verify/reset, **11 roles** (super-admin → rider → customer), customer & rider portals.
- **Online booking → Orders** — pricing engine (item + pickup/delivery/express fees + coupons) and a configurable **16-status workflow** with live tracking.
- **Pickup & delivery** — branches, delivery zones (by LGA), rider assignment, and a dedicated **rider portal** + API.
- **Payments & wallet** — **Paystack** & **Flutterwave** (with signature-verified, idempotent **webhooks**), offline bank/cash confirmation, customer wallet.
- **Loyalty, referrals & subscriptions** — earn/redeem points, referral bonuses, recurring plans with automated renewals.
- **E-commerce shop** — product catalogue, cart, wishlist, checkout, stock control.
- **Operations** — inventory (stock movements + low-stock alerts), CRM (leads & complaints), reviews with moderation.
- **Reporting** — revenue, orders, payments & top-services dashboard with **CSV export**.
- **Nigerian market** — ₦ currency, WhatsApp click-to-chat, Call-Now, Google Maps, offline payment verification.
- **Production-grade** — rate limiting, queued notifications, a `production-check` preflight command, and a full deployment guide.

## 🛠️ Technology Stack

| Layer | Technology |
|-------|-----------|
| Framework | **Laravel 13** (PHP 8.3) |
| Frontend | **Blade + Bootstrap 5**, Vite asset pipeline |
| API | **Laravel Sanctum** (token auth) — 32 endpoints |
| Database | **SQLite** by default · **MySQL** optional |
| Auth | Session (web) + Sanctum (API), role-based access |
| Queue / Cache | Database drivers (configurable) — queued notifications |
| Payments | Paystack, Flutterwave (webhooks) |
| Testing | PHPUnit — **73 feature tests** |

**By the numbers:** 45 Eloquent models · 73 controllers · 21 migrations · 76 Blade views · 147 routes.

## 📦 Requirements

- PHP **8.3+** with extensions: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- **Composer 2.x**
- **Node.js 18+** & npm (asset build)
- SQLite (default) or MySQL 8+

## 🚀 Installation

```bash
# 1. Clone
git clone https://github.com/seunoseya44-tech/x-laundry-management-system.git
cd x-laundry-management-system

# 2. PHP dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Frontend assets
npm install && npm run build

# 5. Database (SQLite is pre-configured)
touch database/database.sqlite
php artisan migrate --seed

# 6. Storage symlink (for uploads)
php artisan storage:link
```

### Running locally

```bash
php artisan serve        # http://127.0.0.1:8000
# or the all-in-one dev runner (server + queue + logs + vite):
composer run dev
```

## 🔑 Demo Credentials

After `php artisan migrate --seed`, sign in with:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | `admin@xlaundry.com` | `password` |
| Customer | `customer@xlaundry.com` | `password` |
| Rider | `rider@xlaundry.com` | `password` |

Admin panel: `/admin` · Rider portal: `/rider` · Order tracking: `/track`

> ⚠️ Demo data only. For production, seed with
> `php artisan db:seed --class=ProductionSeeder` (no demo accounts) and run
> `php artisan xlaundry:production-check` — see **[DEPLOYMENT.md](DEPLOYMENT.md)**.

## 📸 Screenshots

> Add screenshots to `docs/screenshots/` and they'll render here.

| Homepage | Admin Dashboard |
|----------|-----------------|
| _`docs/screenshots/home.png`_ | _`docs/screenshots/admin.png`_ |

| Booking & Tracking | Customer Portal |
|--------------------|-----------------|
| _`docs/screenshots/booking.png`_ | _`docs/screenshots/portal.png`_ |

## 🔌 REST API

Base path `/api/v1` — token auth via Sanctum. A selection:

| Method | Endpoint | Auth | Purpose |
|--------|----------|------|---------|
| POST | `/auth/register` · `/auth/login` | — | Register / login (throttled) |
| GET/POST | `/orders` · GET `/orders/{no}` | ✓ | List / create / track orders |
| POST | `/orders/{no}/pay` · GET `/payments/{ref}/verify` | ✓ | Pay & verify |
| GET | `/wallet` · POST `/wallet/fund` | ✓ | Wallet balance / funding |
| POST | `/loyalty/redeem` · `/orders/{no}/review` | ✓ | Redeem points / review |
| GET | `/rider/orders` · POST `/rider/orders/{no}/status` | ✓ | Rider endpoints |
| POST | `/webhooks/paystack` · `/webhooks/flutterwave` | sig | Async payment confirmation |

## 🗂️ Folder Structure

```
app/
├── Console/Commands/       # subscriptions:renew, xlaundry:production-check
├── Http/Controllers/       # Admin/ · Api/ · Customer/ · Rider/ + public
├── Models/                 # 45 Eloquent models
├── Notifications/          # queued order-status notifications
├── Observers/              # loyalty award on order completion
└── Services/               # OrderService, WalletService, LoyaltyService, Payments/
database/
├── migrations/             # 21 migrations
└── seeders/                # DatabaseSeeder (demo) · ProductionSeeder (clean)
resources/views/            # Blade: layouts, partials, components, admin, customer, rider
routes/                     # web.php · auth.php · admin.php · api.php · console.php
tests/Feature/              # 73 tests across 10 suites
```

## 🧪 Testing

```bash
php artisan test
```

73 feature tests cover the public site, RBAC, module gating, the order workflow,
payments/wallet/webhooks, rate limiting, engagement, shop/inventory, reporting,
and production hardening.

## 🔒 Security

- **Rate limiting** — login lockout (5 attempts/email+IP), API auth 10/min, authenticated API 60/min per user.
- **Signature-verified webhooks** (HMAC / secret-hash), idempotent.
- **RBAC** with per-resource ownership checks; validated file uploads.
- Production preflight refuses debug mode, mock payments, or demo passwords going live.

## 📈 Future Improvements

- Flutter customer & rider mobile apps (API is ready).
- Two-factor authentication for staff + login history / audit trail.
- SMS notifications (Termii / Twilio) and push notifications.
- Advanced HR/payroll and an expenses/accounting module.
- Automated database backups & error monitoring (Sentry).

## 📄 License

Released under the **[MIT License](LICENSE)**.

## 👤 Developer

**seunoseya44-tech**
GitHub: [@seunoseya44-tech](https://github.com/seunoseya44-tech)

_Contact: add your email / LinkedIn here._

---

<p align="center"><i>Built with Laravel 13 · Designed for the Nigerian laundry industry.</i></p>
