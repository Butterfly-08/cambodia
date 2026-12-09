# Aalaya Sankalpa — Temple Donation & Spiritual Services Platform

A production-oriented **Laravel 13** + **Blade** + **Vite** + **Three.js** + **GSAP** platform for discovering heritage temples, supporting daily Annadanam, Pooja, and renovation sevas, and issuing server-verified PDF donation receipts.

## Stack & Verified Versions
- **PHP:** 8.3+ (verified on PHP 8.3.33)
- **Framework:** Laravel 13 (`laravel/framework ^13.17`, verified 13.44.1)
- **Database:** MySQL 8 (configured in `.env.example`) / SQLite (supported for local & automated tests)
- **PDF Receipts:** `barryvdh/laravel-dompdf` (`^3.1`)
- **Frontend:** Tailwind CSS v4, Vite 8, Three.js, GSAP + ScrollTrigger
- **Languages:** English (`en`) and Tamil (`ta`)

## Local Setup (Windows PowerShell)
```powershell
composer install --no-interaction
Copy-Item .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install
npm run build
```

Start local services:
```powershell
# Terminal 1: Laravel app server
php artisan serve

# Terminal 2: Queue worker (for receipt PDFs, emails, and webhooks)
php artisan queue:work

# Terminal 3 (optional during frontend dev): Vite HMR
npm run dev
```

## Local Setup (macOS / Linux)
```bash
composer install --no-interaction
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Sample Development Credentials (Local/Testing Only)
`SampleDevelopmentSeeder` runs **only** when `APP_ENV` is `local` or `testing`.
- Super Admin: `superadmin@aalayasankalpa.local` (password via `DEV_SAMPLE_ADMIN_PASSWORD` or `ChangeMeLocalOnly!2026`)
- Content Manager: `content@aalayasankalpa.local`
- Donation Operator: `operator@aalayasankalpa.local`
- Finance Reviewer: `finance@aalayasankalpa.local`
- Support Agent: `support@aalayasankalpa.local`
- Sample Donor: `devotee@aalayasankalpa.local` (password via `DEV_SAMPLE_DONOR_PASSWORD` or `DevoteeLocal!2026`)

> **Before Production Launch:** Do not seed sample data in production. Remove sample temples/campaigns/users, set `APP_DEBUG=false`, configure MySQL 8, SMTP, and live payment gateway credentials in environment variables.

## Static Netlify Site

Netlify publishes a standalone heritage site from `static/dist`. The settings in `netlify.toml` run `node stage.mjs` from `static/`, copying the static pages and selected public media and tour files. The deploy does not include PHP code or require Composer, Laravel, or a database.

Edit the static pages in `static/site/`. The Netlify edition includes the temple film and the 3D tour; donations, sign-in, and the admin portal still require the separate Laravel app. The Laravel `npm run build` command remains unchanged and still outputs its assets to `public/build`.

## Running Tests
```powershell
php artisan test
```

## Documentation
- [Architecture & Database ER Diagram](docs/ARCHITECTURE.md)
- [Role & Permission Matrix](docs/PERMISSION_MATRIX.md)
- [Security & Privacy Checklist](docs/SECURITY_PRIVACY_CHECKLIST.md)
- [Deployment & Rollback Runbook](docs/DEPLOYMENT_RUNBOOK.md)
- [QA Checklist, 3D Budget & Demo Script](docs/QA_AND_DEMO.md)
