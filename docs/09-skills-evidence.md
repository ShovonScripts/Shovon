# 09. Skills and Evidence

## Level scale (enum `SkillLevel`)
| Value | Public label | Meaning |
|---|---|---|
| 1 | Working knowledge | Can complete defined tasks with references |
| 2 | Intermediate | Delivers ordinary work independently |
| 3 | Advanced | Handles complex work and design choices |
| 4 | Expert | Deep, proven over years; others rely on the judgement |

The definition is shown next to the label. The owner sets levels; code and seeders never assume them.

## Starting taxonomy (seed as **draft**, no levels published)
- **Software & Technology** (lead): Full-Stack Web, Backend, Frontend, Mobile Apps, Databases, API Development & Integration, System Architecture, Deployment & Hosting
- **Creative & Media:** Graphic Design, Brand Identity, Social Media Design, UI/UX, Video Editing, Visual Content, Script Writing
- **AI & Automation:** AI Tools, Prompt Engineering, AI-assisted Development, Workflow Automation, AI Integration, Research & Experimentation
- **Data & Analytics:** Data Analysis, Performance Analytics, Reporting, Data Visualization, Decision Support, Web and Search Analytics
- **Business & Operations:** Digital Marketing, Sales & Communication, Team Collaboration, Project Coordination, Documentation, Process Management, Problem Solving

## Evidence
Allowed targets: project, creative work, article, certification, achievement, experience. Optional note: what this item proves.

Public rules:
- Show only evidence that passes the `published()` scope.
- A featured skill with none: allowed to publish, flagged in admin, not shown on the homepage.
- Soft skills are proven through experiences or achievements, not by self-rating. If unproven, list them without a level.

## Experience duration
Computed from `started_on`, shown as whole years ("3+ years"); under 1 year shows months.

## Public presentation
Grouped by category, lead category first. Featured skills first, then manual order. Filter by category. No radar charts or percentages.

## Acceptance examples
- Given a skill linked to a draft project, the public skill page does not mention that project.
- Given a private skill, its URL returns 404 to guests.
- Adding a new category in admin shows it on `/expertise` with no code change.
