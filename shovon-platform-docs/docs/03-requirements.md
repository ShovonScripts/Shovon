# 03. Requirements

Priority: **M** = required for first launch, **S** = after launch, **L** = later.

## Profile and career
| ID | Requirement | P |
|---|---|---|
| PRO-1 | Edit identity, headline, bios, photo, location, availability, social links | M |
| PRO-2 | CRUD experience with responsibilities and outcomes; current role flag | M |
| PRO-3 | CRUD education, certifications, achievements | M |
| PRO-4 | Upload supporting documents, private by default | S |

## Skills
| ID | Requirement | P |
|---|---|---|
| SKL-1 | CRUD categories and skills, manual ordering | M |
| SKL-2 | Level, start date, description, tools, featured flag, visibility | M |
| SKL-3 | Link evidence of several types to a skill | M |
| SKL-4 | Public skill page showing its evidence | M |
| SKL-5 | Admin warning for featured public skills with no public evidence | M |

## Work
| ID | Requirement | P |
|---|---|---|
| PRJ-1 | CRUD projects with case-study fields, gallery, technologies, contributions | M |
| PRJ-2 | Permission status; a project cannot be published while `pending` or `denied` | M |
| CRV-1 | Creative works: images and embedded video, categories | S |
| ART-1 | Articles, research notes, documentation entries with Markdown | S |
| NOW-1 | "Now" page: current focus, with last-updated date | S |

## Resume
| ID | Requirement | P |
|---|---|---|
| RES-1 | Variants that select and order items from the master profile | M |
| RES-2 | Per-variant summary and per-item text override | M |
| RES-3 | ATS-friendly PDF export | M |
| RES-4 | Version snapshots that never change after creation | M |
| RES-5 | Web view and download of public variants | M |

## Site management
| ID | Requirement | P |
|---|---|---|
| CMS-1 | Draft, published, archived; scheduling via future publish date | M |
| CMS-2 | Preview of unpublished content for signed-in users | M |
| CMS-3 | Homepage sections: enable, order, configure | M |
| CMS-4 | Navigation and footer editing | S |
| CMS-5 | Media library with alt text and usage check before delete | M |
| CMS-6 | Per-page SEO fields, sitemap, Open Graph | M |
| CMS-7 | Content revisions and restore | S |
| CMS-8 | Export profile data as JSON and CSV | L |

## Contact, security, operations
| ID | Requirement | P |
|---|---|---|
| CON-1 | Contact form with spam protection, admin inbox, email notice | M |
| SEC-1 | 2FA, rate limiting, disabled registration | M |
| SEC-2 | Role and policy checks on every admin action | M |
| SEC-3 | Activity log and login history | M |
| OPS-1 | Automated off-server backup with tested restore | M |
| ANA-1 | Cookieless page-view and resume-download counts | S |

## Non-functional
| ID | Requirement |
|---|---|
| NFR-1 | Public pages: LCP under 2.5 s, CLS under 0.1, INP under 200 ms on a mid-range phone |
| NFR-2 | WCAG 2.2 AA |
| NFR-3 | Works from 360 px width upwards |
| NFR-4 | Public content pages are readable with JavaScript disabled (SSR) |
| NFR-5 | No private or draft data in any public response, including Inertia props |
