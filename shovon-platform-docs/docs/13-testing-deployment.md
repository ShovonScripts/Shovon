# 13. Testing and Deployment

## Tests (Pest 5)
| Level | Cover |
|---|---|
| Feature | Every route, policy, publish scope, validation |
| Unit | Duration calculation, snapshot builder, section configs |
| Browser | Login with 2FA, publish a project, download a resume, contact form |
| Architecture | No `env()` outside config, controllers stay thin, no debug calls |

Mandatory leak test: seed draft, private, scheduled and permission-pending records, request every public page and assert none appear in HTML or Inertia props.

## CI (GitHub Actions)
On every push: install, Pint check, ESLint, type check, build (including SSR), Pest, `composer audit`.

## Environments
Local, staging (noindex, password protected), production.

## Production requirements (VPS)
Nginx, PHP-FPM 8.4, MySQL 8.4, Node for SSR, Chrome/Chromium for PDFs, Supervisor for the queue worker and SSR process, cron for the scheduler, TLS certificate.

## Deploy steps
1. Back up the database.
2. `git pull` a tagged release.
3. `composer install --no-dev -o`; `npm ci && npm run build:ssr`.
4. `php artisan migrate --force`.
5. `php artisan optimize`.
6. Restart queue and SSR processes.
7. Smoke test: home, a project, a resume download, login.

Rollback: redeploy the previous tag; restore the backup only if a migration damaged data.

## Launch checklist
- [ ] `APP_DEBUG=false`, HTTPS forced
- [ ] Owner 2FA on; no seed or sample data
- [ ] Every published project has permission status `granted` or `not_required`
- [ ] Mail delivery tested
- [ ] Restore test passed
- [ ] Sitemap submitted
- [ ] Accessibility and performance checks on home, project, resume
