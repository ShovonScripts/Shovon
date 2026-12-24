# 06. Technical Architecture

## Stack
| Layer | Choice |
|---|---|
| Runtime | PHP 8.4, current Node LTS that satisfies Inertia 3 |
| Framework | Laravel 13 |
| Starter | Official Laravel Vue starter kit (Inertia 3, Vue 3, TypeScript, Tailwind 4, shadcn-vue, Fortify, Wayfinder) |
| Database | MySQL 8.4, `utf8mb4` |
| Permissions | spatie/laravel-permission |
| Activity log | spatie/laravel-activitylog |
| Media | spatie/laravel-medialibrary |
| PDF | spatie/laravel-pdf (headless Chrome driver) |
| Backup | spatie/laravel-backup |
| Testing | Pest 5 |
| Style | Laravel Pint, ESLint, Prettier |

Verify each package supports these versions at install time. Pin with lock files.

## Shape
One Laravel app, one database, two interfaces: public site and `/control` admin. A modular monolith; no microservices, no separate API in v1.

## Folders
```
app/
  Models/
  Enums/                  PublishStatus, Visibility, SkillLevel, PermissionStatus
  Actions/{Domain}/       one class per write operation
  Queries/{Domain}/       reusable read queries
  Http/Controllers/Public/
  Http/Controllers/Control/
  Http/Requests/
  Http/Resources/         shape all Inertia props
  Policies/
  Sections/               homepage section type classes
resources/js/
  pages/public/  pages/control/
  layouts/  components/{public,control,ui}/
routes/ web.php  control.php  settings.php
```

## Conventions
- Controllers stay thin: authorize, validate (Form Request), call an Action, respond.
- Public queries always go through a `published()` scope that checks status, visibility, `published_at` and, for work, permission.
- Props are built by Resources with an explicit field list. Never pass a whole model to a page.
- Route model binding by slug on public routes, by id in admin.
- Slug changes create a 301 redirect row.
- Dates stored in UTC; displayed in `Asia/Dhaka`.

## Homepage sections
Each type is a class implementing `key()`, `rules()` for its JSON config, and `data()`. A matching Vue component is registered by key. Types: `hero`, `overview`, `featured_projects`, `competencies`, `experience`, `achievements`, `insights`, `rich_text`, `contact`. New content needs no code; a new layout type does.

## Rendering, cache, jobs
- Inertia SSR on public routes; `/control` is client-rendered.
- Cache public query results with a version key bumped on any content save.
- Queue: PDF generation, image conversions, mail. Driver `database`; Redis if available.
- Scheduler: backups, analytics roll-up, sitemap refresh.

## Environment
`APP_*`, `DB_*`, `MAIL_*`, `QUEUE_CONNECTION`, `CACHE_STORE`, `FILESYSTEM_DISK`, backup disk credentials, `OWNER_EMAIL` (used by the one-time owner creation command). Secrets never enter Git.
