# 08. Shovon Control Center (`/control`)

## Sidebar
| Group | Screens | Phase |
|---|---|---|
| Overview | Dashboard | Launch |
| Identity | Profile, Social links | Launch |
| Career | Experience, Education, Certifications, Achievements | Launch |
| Capabilities | Categories, Skills, Tools | Launch |
| Work | Projects, Project categories | Launch |
| Resume | Variants, Versions | Launch |
| Site | Homepage sections, Media, SEO, Inbox | Launch |
| Content | Creative, Articles, Now, Navigation, Documents | After launch |
| System | Users, Activity, Login history, Settings | Launch (Users: after) |
| Insights | Analytics | After launch |

## Dashboard
Cards: drafts, unread messages, featured skills without evidence, projects awaiting permission, last backup status. Each links to the filtered list. Include a content completeness checklist from `01-product-brief.md`.

## Standard list screen
Search, status and visibility filters, server pagination, drag to reorder where [O], row actions (edit, preview, duplicate, archive, delete), empty state with a create action.

## Standard edit screen
- Sections in order: content, relations, media, publishing, SEO
- Save draft, Preview, Publish / Schedule
- Unsaved-changes warning, inline validation, success toast
- Slug auto-generated, editable, warns when changing a published slug

## Special screens
- **Skill editor:** evidence picker searching projects, works, articles, certifications, achievements and experiences; shows which are not public.
- **Project editor:** permission status sits beside Publish; publishing is blocked with a reason while pending or denied.
- **Homepage sections:** drag order, toggle, configure; preview button.
- **Media:** upload, alt text, search, "used in" list; block delete while used.

## Permissions
| Ability | owner | editor |
|---|---|---|
| Create and edit content | yes | yes |
| Publish, delete | yes | no |
| Resume versions, contact inbox | yes | no |
| Users, settings, logs, backups | yes | no |

Enforce in Policies; hiding buttons is not authorization.

## Mobile
The owner should be able to fix text, publish and read messages from a phone.
