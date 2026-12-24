# 14. Build Plan

Do tasks in order. Each phase ends with passing tests and a demo note.

## Phase 0: Foundation
- [x] 0.1 Create the app from the Vue starter kit; commit; set up CI. *Done: CI green.*
- [x] 0.2 Add packages from `06`; verify compatibility. *Done: install and tests pass.*
- [ ] 0.3 Design tokens, fonts, public and admin layouts. *Done: a sample page matches `05` at 360 and 1280 px.*
- [ ] 0.4 Deploy the empty app to the cPanel account (staging subdomain) to prove the hosting works. *Done: page loads over HTTPS, database connects, cron runs.*

## Phase 1: Access and admin shell
- [ ] 1.1 Remove registration, owner command, mandatory 2FA/passkey, rate limits
- [ ] 1.2 Roles, policies base, `/control` sidebar and dashboard shell
- [ ] 1.3 Activity log and login events
*Done: only the owner can get in; permission tests pass.*

## Phase 2: Identity and career
- [ ] 2.1 Profile, social links, media library
- [ ] 2.2 Experience, education, certifications, achievements
- [ ] 2.3 Publish scopes, preview, public Blade layout
- [ ] 2.4 Public Home (hero, experience), About, Experience
*Done: leak test passes; pages render without JavaScript.*

## Phase 3: Skills and projects
- [ ] 3.1 Categories, skills, tools, draft taxonomy seed
- [ ] 3.2 Projects with permission gate and gallery
- [ ] 3.3 Evidence linking
- [ ] 3.4 Public Expertise, Skill, Projects, Case study
- [ ] 3.5 Homepage section registry and overview section
*Done: acceptance examples in `09` pass.*

## Phase 4: Resume engine
- [ ] 4.1 Variants and item selection
- [ ] 4.2 Template and preview
- [ ] 4.3 Versions, PDF job, public download
*Done: acceptance list in `10` passes.*

## Phase 5: Launch
- [ ] 5.1 Contact form and inbox
- [ ] 5.2 SEO, sitemap, redirects
- [ ] 5.3 Security headers, backups, restore test
- [ ] 5.4 Accessibility and performance pass
- [ ] 5.5 Deploy to staging; owner enters real content; deploy to production **after owner approval**
*Done: launch checklist in `13` complete.*

## Phase 6: After launch
- [ ] 6.1 Articles and insights
- [ ] 6.2 Creative works
- [ ] 6.3 Now page, navigation editor, documents
- [ ] 6.4 Analytics screens
- [ ] 6.5 Revisions and restore
- [ ] 6.6 Data export

## Report format after each task
What changed, how to try it, test result, anything assumed, what is next.
