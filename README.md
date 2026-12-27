# SHOVON — Professional Identity Platform

> *One Identity. Multiple Capabilities. A Complete Professional Journey.*

A single-owner professional website, case-study portfolio, evidence-backed competency showcase, and multi-variant ATS resume engine built for **Johirul Islam Shovon** (Dhaka, Bangladesh), managed through a private **Shovon Control Center** (`/control`) and designed to deploy cleanly on **cPanel shared hosting**.

---

## Highlights

- **Public Site (Server-Rendered Blade + Alpine.js):** Crisp Google Material Design 3 (`about.google`) aesthetic with dedicated **Light** and **Dark** modes (no system mode), animated theme toggle, fluid typography (`Plus Jakarta Sans`, `Inter`, `Hind Siliguri`, `JetBrains Mono`), and full readability with JavaScript disabled.
- **Shovon Control Center (`/control`):** Custom admin workspace built with **Inertia 2 + Vue 3 + TypeScript + shadcn-vue**, enforcing `owner` and `editor` roles/policies via `spatie/laravel-permission`.
- **Evidence-Backed Competencies:** Every featured skill links to verifiable public evidence (projects, work history, certifications, achievements, or articles) with honest level indicators rather than arbitrary percentage bars.
- **Publishing & Permission Gate:** Draft / Published / Archived workflow with Public / Unlisted / Private visibility, preview mode (`noindex`), and a mandatory permission lock preventing client/employer projects from going live while `pending` or `denied`.
- **ATS Resume Engine:** Build targeted resume variants from a single master profile, snapshot immutable versions, preview online, and export ATS-friendly PDFs in pure PHP using `mpdf/mpdf`.
- **Technical SEO & Structured Data:** Control Center overrides via `seo_metas`, `301`/`302` redirects, dynamic `sitemap.xml` & `robots.txt`, Open Graph & Twitter Cards, and Schema.org JSON-LD (`WebSite`, `Person`, `ProfilePage`, `CollectionPage`, `CreativeWork`, `Article`, `BreadcrumbList`).
- **Security, Privacy & cPanel Portability:** Security headers middleware (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, CSP Report-Only, HSTS), optional TOTP 2FA & passkeys, rate-limited contact form with honeypot and salted IP hashing, cookieless daily analytics, activity/login logs, and pure-PHP SQL backup & restore commands (`shovon:backup-db`, `shovon:restore-db`).

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.2+, Laravel 12 |
| **Database** | MySQL 8.0+ / MariaDB (`utf8mb4`), SQLite (testing) |
| **Public Frontend** | Server-rendered Blade, Alpine.js 3, Tailwind CSS 4 |
| **Admin & Auth Frontend** | Inertia.js 2, Vue 3, TypeScript, Tailwind CSS 4, `shadcn-vue`, Laravel Fortify, Ziggy |
| **PDF Generation** | `mpdf/mpdf` 8.3 (pure PHP, Bangla font support) |
| **Media, Permissions & Logs** | `spatie/laravel-medialibrary`, `spatie/laravel-permission`, `spatie/laravel-activitylog`, `spatie/laravel-backup` |
| **Testing & Quality** | Pest 3, Laravel Pint, ESLint, `vue-tsc`, Prettier |

---

## Repository Structure

```text
app/
  Actions/                  Single-responsibility write operations
  Console/Commands/         shovon:create-owner, shovon:backup-db, shovon:restore-db
  Enums/                    PublishStatus, Visibility, SkillLevel, PermissionStatus, RoleName
  Http/Controllers/Public/  Server-rendered public pages & sitemap/robots
  Http/Controllers/Control/ Inertia admin controllers & system settings
  Http/Middleware/          SecurityHeaders, TrackPageView, HandleRedirects, Inertia
  Models/                   Domain models + Publishable/Revision/Evidence traits
  Policies/                 Role-based owner/editor authorization policies
  Sections/                 Configurable homepage section registry
  Support/                  PublicSeo resolver, PhpDatabaseBackup dump & restore
  ViewModels/               Explicit view props for Blade public pages
database/
  backups/shovon-latest.sql Portable SQL backup (omits ephemeral session/cache/job rows)
  migrations/               Full schema history
resources/
  css/                      tokens.css, app.css (admin), public.css (public)
  js/                       Vue 3 Control Center, settings, auth & Alpine public entry
  views/public/             Public Blade templates, sections, and reusable components
routes/
  web.php                   Public site & sitemap/robots routes
  control.php               /control admin routes
  settings.php              Profile, password, security & appearance settings
docs/                       Architecture, requirements, design system, deploy checklist
```

---

## Local Setup

### Option A — Restore the Included Database Snapshot (Moving to a New Computer)

If you want all existing portfolio data, projects, skills, and settings immediately after pulling from GitHub:

```bash
git clone https://github.com/ShovonScripts/Shovon.git
cd Shovon

composer install
npm install
npm run build
```

1. Copy `.env.example` to `.env` and configure your local MySQL database (`DB_DATABASE=shovon`, `DB_USERNAME=root`, `DB_PASSWORD=`).
2. Create the empty `shovon` database in MySQL/MariaDB.
3. Generate the app key, link storage, and restore the portable `.sql` snapshot:

```bash
php artisan key:generate
php artisan storage:link
php artisan shovon:restore-db --force
php artisan serve
```

> **Note:** Generated PDFs under `storage/app/private/resumes/` are gitignored. After restoring on a new machine, regenerate resume PDFs anytime from `/control/resume/versions`.

### Option B — Clean Fresh Installation

```bash
composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan shovon:create-owner
php artisan serve
```

---

## Key Routes

| Area | Paths |
|---|---|
| **Public Pages** | `/`, `/about`, `/experience`, `/expertise`, `/expertise/{slug}`, `/projects`, `/projects/{slug}`, `/creative`, `/insights`, `/insights/{slug}`, `/now`, `/resume`, `/resume/{slug}`, `/contact` |
| **SEO & Discovery** | `/sitemap.xml`, `/robots.txt` |
| **Control Center** | `/control`, `/control/identity/*`, `/control/career/*`, `/control/capabilities/*`, `/control/work/*`, `/control/resume/*`, `/control/content/*`, `/control/site/*`, `/control/insights/analytics`, `/control/system/*` |
| **Account Settings** | `/settings/profile`, `/settings/password`, `/settings/security`, `/settings/appearance` |

---

## Commands & Verification

```bash
# Run full automated Pest test suite
composer test

# PHP code formatting check
vendor/bin/pint --test

# Frontend type checking, linting, and production build
npm run typecheck
npm run lint:check
npm run build

# Pure-PHP backup & archive verification (cPanel-safe, no mysqldump required)
php artisan shovon:backup-db --verify

# Export a portable .sql snapshot for Git / machine transfer
php artisan shovon:backup-db --sql=database/backups/shovon-latest.sql

# Restore from a portable .sql snapshot
php artisan shovon:restore-db --force
```

---

## cPanel Shared Hosting Deployment

Production requires **PHP 8.2+**, MySQL/MariaDB, AutoSSL, and cron — **no Node.js runtime, Redis, Supervisor, or headless Chrome required**:

1. Build assets locally or in CI (`composer install --no-dev -o && npm ci && npm run build`) and upload the release with the domain document root pointed to `public/`.
2. Configure production `.env` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, DB/SMTP credentials, `BACKUP_DISKS=local,s3`, `BACKUP_ARCHIVE_PASSWORD`, `BACKUP_NOTIFICATION_EMAIL`).
3. Run migrations and storage link:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize
   ```
4. Set a single cPanel cron job running every minute:
   ```bash
   php artisan schedule:run
   ```
   This drives retention pruning, automated backups (falling back to pure-PHP backups when `proc_open` is disabled), and queued tasks.

---

## Documentation

Project specifications and engineering decisions live in [`docs/`](docs/):

- `docs/01-product-brief.md` — Vision, audience, goals
- `docs/02-decisions.md` — Binding architectural decisions
- `docs/03-requirements.md` — Functional & NFR checklist
- `docs/05-design-system.md` — Google Material Design 3 tokens & motion rules
- `docs/06-architecture.md` — Tech stack & folder conventions
- `docs/08-admin-control-center.md` — `/control` screens & permission matrix
- `docs/11-security-privacy.md` — Auth, headers, privacy, retention & backup specs
- `docs/12-seo-performance-analytics.md` — SEO, sitemap, analytics rules
- `docs/13-testing-deployment.md` — Testing & cPanel launch checklist
- `docs/14-build-plan.md` — Phase-by-phase build tracker
