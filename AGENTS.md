# AGENTS.md: SHOVON Professional Identity Platform

You are building a single-owner professional website with a custom admin and a resume engine for Johirul Islam Shovon. Read this file first.

## Reading order
1. `docs/01-product-brief.md`: who it is for and why
2. `docs/02-decisions.md`: binding decisions and open questions
3. `docs/03-requirements.md`: what to build, with IDs
4. `docs/06-architecture.md` and `docs/07-database.md`
5. `docs/14-build-plan.md`: what to do next
6. Read the feature doc (04, 05, 08-13) before starting its task.

## Precedence when documents disagree
02-decisions > 03-requirements > 07-database > the feature doc > 14-build-plan. Report the conflict and fix the lower document in the same change.

## Stack (summary)
Laravel 12 on PHP 8.2, MySQL, Tailwind CSS 4, Pest 3. Public site in Blade + Alpine.js; admin in Inertia 2 + Vue 3 + TypeScript. Details in `docs/06-architecture.md`.

**Hosting is cPanel shared hosting.** Production has no Node process, no Supervisor, no Redis and no headless Chrome. Do not add anything that needs them.

## Working rules
- Work one task at a time from `docs/14-build-plan.md`, in order. Tick it only when its acceptance criteria pass.
- Before installing any package, check that its current release supports Laravel 12 and PHP 8.2. Use current official documentation, not memory.
- Write a feature test for every route and every permission rule.
- Never edit a migration that has run in production; add a new one.
- Small commits, one concern each: `feat(skills): add evidence linking`.
- Run `composer test`, `vendor/bin/pint`, the type check and the build before marking a task done.

## Content honesty (non-negotiable)
- Never invent experience, dates, numbers, clients, awards, skill levels, testimonials or project details.
- Missing content is shown as an empty state in admin and hidden on the public site. Seeders use obviously fake data (`Sample Project A`) and run only in local/testing.
- Never publish screenshots or data containing students, clients or employees. Employer work stays private until the owner confirms permission.

## Stop and ask the owner before
- Deploying to production, running a destructive migration, or deleting data or media
- Buying or signing up for any paid service
- Changing a decision in `docs/02-decisions.md`
- Adding a dependency that needs a long-running process or a system binary on the server

## Definition of done
Acceptance criteria met; tests pass; authorization covered; works at 360 px, 768 px and 1280 px; keyboard usable; empty and error states exist; docs updated if behavior changed.
