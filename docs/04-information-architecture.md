# 04. Information Architecture and Pages

## Sitemap
| Route | Page | Phase |
|---|---|---|
| `/` | Home | Launch |
| `/about` | About and journey | Launch |
| `/expertise` | Skill categories | Launch |
| `/expertise/{skill:slug}` | Skill with evidence | Launch |
| `/experience` | Timeline | Launch |
| `/projects` | Project list with filters | Launch |
| `/projects/{project:slug}` | Case study | Launch |
| `/resume` , `/resume/{variant:slug}` | Resumes and PDF download | Launch |
| `/contact` | Contact form | Launch |
| `/creative` | Creative works | After launch |
| `/insights` , `/insights/{article:slug}` | Writing | After launch |
| `/now` | Current focus | After launch |

A navigation item appears only when its page has published content.

Primary navigation: About, Expertise, Experience, Projects, Resume, Contact (then Creative, Insights, Now).

## Homepage sections (default order)
1. **Hero**: name, identity, sub-line, two actions: *View Resume*, *See Projects*
2. **Overview**: professional experience, core competencies, technology stack, industries, key responsibilities. Figures are computed from records; no hand-typed statistics
3. **Selected projects**: up to 4 featured
4. **Competencies**: the five pillars, Software first and largest
5. **Experience**: latest 3 roles
6. **Achievements**: hidden when empty
7. **Latest insights**: hidden when empty
8. **Contact**

## Page specs
**Case study:** title, one-line outcome, role, period, status, stack; then Problem, Constraints, Approach, My contribution, Result, What I would change; gallery; related skills.

**Skill page:** name, level with its definition, years, tools, what I can do, evidence cards grouped by type.

**Experience:** reverse chronological; employer, title, dates, responsibilities, outcomes, linked projects.

**Resume:** variant switcher, web view, Download PDF, last-updated date.

## Key flows
- Recruiter: Home → Resume → Download
- Technical lead: Home → Project → Skill → another Project
- Owner publishing a project: Control → Projects → New → save draft → preview → set permission → publish → attach as evidence

## States every list and detail page needs
Loading (admin client navigation), empty, 404 (also for drafts and private items), and server error.
