# 13. Testing and Deployment

## Tests (Pest 3)
| Level | Cover |
|---|---|
| Feature | Every route, policy, publish scope, validation |
| Unit | Duration calculation, snapshot builder, section configs |
| Browser | Login with 2FA, publish a project, download a resume, contact form |
| Architecture | No `env()` outside config, controllers stay thin, no debug calls |

Mandatory leak test: seed draft, private, scheduled and permission-pending records, request every public page and assert none appear in public HTML.

## CI (GitHub Actions)
On every push: install, Pint check, ESLint, type check, build, Pest, `composer audit`.

## Environments
Local, staging (noindex, password protected), production.

## Production requirements (cPanel shared hosting)
PHP 8.2+ (set in MultiPHP Manager) with the extensions Laravel and mPDF need (including mbstring and gd), MySQL, AutoSSL, cron jobs, and preferably SSH with Composer. Check these before Phase 1 and report anything missing.

Layout: keep the application **outside** `public_html`; only the contents of `public/` are web-accessible (point the domain's document root there, or adjust `index.php` paths). `.env` must never be reachable by URL.

Cron (every minute):
```
php artisan schedule:run
```
The scheduler runs `queue:work --stop-when-empty --max-time=50` every minute without overlapping.

## Deploy steps
1. Back up the database.
2. Locally or in CI: check out the tag, `composer install --no-dev -o`, `npm ci && npm run build`.
3. Upload the release (SSH/rsync, or a zip through File Manager). Include `public/build`; exclude `node_modules`, tests and the local `.env`. With SSH and Composer on the host, Composer may run there instead.
4. `php artisan migrate --force` (SSH or cPanel Terminal).
5. `php artisan storage:link` once; `php artisan optimize`.
6. Smoke test: home, a project, a resume download, login.

Without SSH or Terminal, stop and ask the owner; do not expose a web route that runs artisan commands.

Backups: if `mysqldump` or `proc_open` is disabled, use a PHP-based dump and report it.

Rollback: upload the previous release; restore the backup only if a migration damaged data.

## Launch checklist
- [ ] `APP_DEBUG=false`, HTTPS forced
- [ ] Owner 2FA on; no seed or sample data
- [ ] Every published project has permission status `granted` or `not_required`
- [ ] Mail delivery tested
- [ ] Restore test passed
- [ ] Sitemap submitted
- [ ] Accessibility and performance checks on home, project, resume
