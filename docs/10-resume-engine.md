# 10. Resume Engine

## Principle
The profile is the single source of truth. A variant is a selection, an order and optional wording. A version is a frozen copy.

## Starting variants
| Variant | Emphasis |
|---|---|
| Full-Stack Developer | Development, architecture, technology |
| Digital Systems & Product | Systems, operations, product work |
| Creative & Digital | Design, content, marketing, AI |
| Complete CV | Everything relevant |

## Flow
1. Create variant (or duplicate one).
2. Set headline and summary.
3. Pick items per section, drag to order, optionally override text.
4. Preview (same template as the PDF).
5. **Create version**: store the resolved data as JSON, queue PDF generation.
6. Mark which version is public.

## Behaviour
- Editing the profile updates the live preview of every variant that uses the item.
- It does **not** change existing versions. Admin shows "profile changed since this version".
- Version numbers: 1.0, 1.1, ... per variant; label and date are stored.
- Public download serves the chosen version's file, named `Johirul-Islam-Shovon-{Variant}-Resume.pdf`.
- Private variants and documents are served only through authorized controllers, never from a public disk.

## Sections
Header and contact, Summary, Skills (grouped), Experience, Projects, Education, Certifications, Achievements. Empty sections are omitted.

## ATS template
Single column; real selectable text; standard headings; no skill bars, icons-as-text, tables for layout or text inside images; A4; embedded fonts including a Bangla fallback; 10.5-11 pt body; target 2 pages (Complete CV may be longer).

## Acceptance
- Extracting text from the PDF gives the correct reading order.
- A version's snapshot and file are unchanged after the source experience is edited.
- Draft or private items cannot be added to a public version without an explicit warning and confirmation.
- A failed PDF job shows as failed with a retry action.
