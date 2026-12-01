# Deployment & Rollback Runbook

## Pre-Deployment Checklist
1. Confirm `APP_ENV=production` and `APP_DEBUG=false`.
2. Verify MySQL 8 credentials, SMTP credentials, and live payment gateway secrets are injected via secrets manager / environment variables.
3. Confirm legal trust name, registration number, address, and 80G tax-exemption eligibility (`TEMPLE_TAX_EXEMPT_ELIGIBLE`).

## Deployment Steps
```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

## Queue Worker (Supervisor Example)
Run `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` under a process manager (Supervisor/systemd).

## Backup & Restoration
1. **Database:** Daily automated `mysqldump --single-transaction` backups stored encrypted off-server.
2. **Private Receipts:** Daily sync of `storage/app/private/receipts` and `storage/app/public/temples`.
3. **Rollback:** Switch symlink/release to previous build, run `php artisan queue:restart`, and restore DB snapshot only if a destructive schema issue occurred.

