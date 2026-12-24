# 12. SEO, Performance and Analytics

## SEO
- Server-rendered title, description, canonical and Open Graph on every public page; fallback from content, override via `seo_metas`.
- JSON-LD: `Person` and `ProfilePage` on home/about, `BreadcrumbList`, `Article` for insights.
- `sitemap.xml` with published public URLs only; `robots.txt` disallows `/control`.
- Unlisted items: `noindex`, not in sitemap or lists.
- Slug redirects (301); real 404 status.
- Staging is `noindex`.

## Performance budget (public)
| Item | Budget |
|---|---|
| Initial JS (gzipped) | 150 KB |
| CSS (gzipped) | 50 KB |
| Hero image | 200 KB |
| LCP / CLS / INP | 2.5 s / 0.1 / 200 ms |

Responsive AVIF or WebP conversions, width and height on images, lazy load below the fold, keep admin bundles off public pages, cache public queries, eager load relations (enable `Model::preventLazyLoading()` outside production).

## Analytics
- Count page views and resume downloads server side into daily tables. No cookies, no third-party script by default.
- Exclude bots and signed-in users.
- Admin view: 30/90-day trend, top pages, downloads per variant, referrer domain.
- Google Search Console for search data. Add Google Analytics only if the owner asks, with a consent notice.
