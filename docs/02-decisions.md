# 02. Plan Review, Decisions and Open Questions

The starting point was a plan drafted with ChatGPT. This records what was kept, what changed and why.

**Hosting (answered):** shared hosting with cPanel and MySQL.

## Kept
Single primary identity with supporting competencies; evidence attached to skills; honest proficiency levels; one master profile feeding many resumes; custom Vue admin instead of Filament; separate tables instead of one `settings` table; draft/published workflow; single-owner first.

## Changed
| # | Original plan | Decision | Reason |
|---|---|---|---|
| D1 | Laravel 12 | **Laravel 12, PHP 8.2, Pest 3** | Owner's local environment runs PHP 8.2 alongside other projects; Laravel 12 and Pest 3 support PHP 8.2. |
| D2 | Inertia (unversioned), hand-built auth | **Start from the official Laravel Vue starter kit** (Inertia 2, TypeScript, shadcn-vue, Fortify with 2FA; passkeys to be verified) | Authentication comes ready and maintained. |
| D3 | Inertia public site, SSR not mentioned | **Public pages in Blade + Alpine.js; Inertia + Vue for admin only** | Shared cPanel hosting cannot be relied on to run a Node SSR process. Blade gives server-rendered HTML for search and link previews. |
| D4 | Four roles | **Two roles: `owner`, `editor`** via spatie/laravel-permission | One person uses it. More roles can be added without a schema change. |
| D5 | Open-ended Dynamic Section Builder | **Fixed registry of section types** with configurable content, order and visibility | A free builder costs more than the rest of the product. |
| D6 | Admin first, public site at stage 6 of 10 | **Vertical slices**: each phase ships admin plus public page | A live site exists early and the data model gets tested by real pages. |
| D7 | "Multi-user-ready" | Only `profile_id` / `user_id` ownership columns. No tenancy code. | Cheap now; tenancy later is a separate project. |
| D8 | Full visitor analytics | **Small first-party, cookieless daily counts** | Enough for one person, less personal data. |
| D9 | Separate evidence concept per type | **One polymorphic `skill_evidences` table** | A skill can point to a project, work, article, certificate, achievement or experience. |
| D10 | Resume "versions" described | **Immutable JSON snapshot plus PDF per version** | Old CVs stay exactly as sent. |
| D11 | 10 numbered resume/design features all early | Creative gallery, Insights, Now page come **after first launch** | Profile, skills, projects and resume carry the value. |
| D12 | Not covered | **Publishing permission flag** on projects and creative works | Employer and client work may be confidential. |

## Other defaults
- Public site language: English. UI strings go through translation files so Bangla can be added later.
- Admin URL prefix: `/control`. Public registration disabled.
- Cache and queue driver: `database`. Queue and scheduler run from cPanel cron.
- Assets are built locally or in CI, never on the server.
- PDFs are generated with mPDF (pure PHP, handles Bangla).
- Media on local disk, behind the Laravel filesystem so S3-compatible storage can replace it.
- Design: Google Corporate / Material Design 3 (`about.google` aesthetic — crisp white and tonal grey surfaces, Google Blue `#1A73E8` primary with Google 4-color accents, rounded cards, pill controls, geometric sans typography, and smooth Material motion; see `05-design-system.md`).

## Open questions for the owner
| ID | Question | Default until answered | Blocks |
|---|---|---|---|
| Q1 | Which PHP and MySQL/MariaDB versions does the cPanel account offer, and is SSH available? | PHP 8.2, SSH available | Deployment |
| Q2 | Domain? | `APP_URL` placeholder | Launch |
| Q3 | Which employer/client work may be shown? | Nothing until confirmed | Publishing projects |
| Q4 | Show phone and location publicly? | Email form and city only | Launch |
| Q5 | Bangla version of the site in v1? | No | Nothing |
