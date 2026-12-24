# 07. Database

All tables have `id`, timestamps. **[P]** = publishable: `status` (draft|published|archived), `visibility` (public|unlisted|private), `published_at`. **[O]** = `sort_order`. **[D]** = soft deletes.

## Identity
| Table | Key columns |
|---|---|
| users | starter-kit columns |
| profiles | user_id, full_name, slug, headline, subheadline, short_bio, long_bio, city, country, public_email, phone (nullable), availability |
| social_links | profile_id, platform, url, [O], is_visible |

Roles and permissions use the spatie package tables. Do not create `user_roles`.

## Career ([P] [O] [D] on each)
| Table | Key columns |
|---|---|
| experiences | profile_id, organization, title, employment_type, industry, location, started_on, ended_on (null = current), summary |
| experience_responsibilities | experience_id, type (responsibility\|outcome), body, [O] only |
| educations | profile_id, institution, qualification, field, started_on, ended_on, result |
| certifications | profile_id, name, issuer, issued_on, expires_on, credential_url |
| achievements | profile_id, title, awarded_by, achieved_on, description |

## Skills
| Table | Key columns |
|---|---|
| skill_categories | profile_id, name, slug, description, is_lead, [O], visibility |
| skills | skill_category_id, name, slug, level (enum), started_on, description, is_featured, [P] [O] [D] |
| tools | name, slug, url |
| skill_tool | skill_id, tool_id |
| skill_evidences | skill_id, evidenceable_type, evidenceable_id, note, [O]. Unique on (skill_id, type, id) |

## Work
| Table | Key columns |
|---|---|
| project_categories | name, slug, [O] |
| projects | profile_id, project_category_id, experience_id (nullable), title, slug, outcome_line, role, problem, constraints, approach, contribution, result, retrospective, started_on, ended_on, state (live\|building\|retired), live_url, repo_url, permission_status (not_required\|pending\|granted\|denied), is_featured, [P] [O] [D] |
| project_tool | project_id, tool_id |
| creative_categories | name, slug, [O] |
| creative_works | creative_category_id, title, slug, description, video_url, client_name (nullable), permission_status, [P] [O] [D] |

Galleries use medialibrary collections; no gallery tables.

## Writing, resume, site
| Table | Key columns |
|---|---|
| article_categories | name, slug |
| articles | article_category_id, type (article\|research\|note\|doc), title, slug, excerpt, body_markdown, [P] [D] |
| documents | profile_id, title, type, visibility (default private) |
| resume_variants | profile_id, name, slug, headline, summary, visibility, template |
| resume_items | resume_variant_id, itemable_type, itemable_id, section, override_text, [O] |
| resume_versions | resume_variant_id, version, label, snapshot (json), pdf_path, created_by. No updates |
| page_sections | page (`home`), type, config (json), is_enabled, [O] |
| navigation_items | location (header\|footer), label, url or route_name, parent_id, is_enabled, [O] |
| seo_metas | seoable_type, seoable_id (or page_key), title, description, canonical_url, noindex |
| site_settings | key (unique), value (json). Small global values only |
| redirects | from_path (unique), to_path, code |
| revisions | revisionable_type, revisionable_id, user_id, data (json) |
| contact_messages | name, email, company, subject, message, status (new\|read\|archived\|spam), ip_hash |
| page_view_dailies | date, path, views, unique_estimate. Unique (date, path) |
| referrer_dailies | date, referrer_domain, views. Unique (date, referrer_domain); domain only, never full URL |
| download_dailies | date, resume_version_id, count |
| login_events | user_id (nullable), email, succeeded, ip, user_agent |

`media` and `activity_log` come from packages.

## Rules
- Foreign keys with explicit delete behavior: restrict categories in use, cascade child rows.
- Register a morph map; never store class names.
- Index every slug, (status, visibility, published_at) and every morph pair.
- Deleting an evidence target removes its evidence rows.
