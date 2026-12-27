# 11. Security and Privacy

## Authentication
- Fortify from the starter kit. Remove registration. Create the owner with an artisan command that prompts for the password.
- 2FA (TOTP) and passkeys available as optional security controls in `/settings/security`.
- Rate limit: login, password reset, 2FA, contact form.
- Session: secure, http-only, same-site cookies; regenerate on login; list and revoke other sessions.
- Record every login attempt in `login_events`.

## Authorization
Policies for every model; `role` middleware on the admin group; tests proving a guest gets redirected and an editor gets 403 where stated in `08-admin-control-center.md`.

## Input and output
- Form Requests everywhere; `$fillable` explicit.
- Markdown rendered with raw HTML disabled, or sanitized.
- Never use `v-html` on unsanitized content.
- External links: `rel="noopener noreferrer"`. Video embeds: allow-list YouTube and Vimeo only.

## Uploads
Allow-list MIME and extension, verify content, size limits (images 8 MB, documents 15 MB), random file names, no SVG upload from the UI, strip EXIF from images, private disk by default.

## Headers
HTTPS only, HSTS, Content-Security-Policy (start report-only), `X-Content-Type-Options`, `Referrer-Policy`, frame-ancestors none.

## Contact spam
Honeypot, minimum fill time, rate limit; add a CAPTCHA service only if spam appears.

## Privacy
- Store a salted hash of the IP for messages and counts, not the raw IP (login events keep raw IP).
- Retention: spam 30 days, login events 180 days, contact messages until the owner deletes them.
- Publish a short privacy note.
- No student, client or colleague personal data anywhere in the repo, seeds, screenshots or demo content.

## Secrets and dependencies
`.env` never committed; `APP_DEBUG=false` in production; run `composer audit` and `npm audit` in CI.

## Backups
Daily database, weekly media, to a different provider or machine, encrypted, 30-day retention, failure notice by email. Test a restore before launch and every quarter.
