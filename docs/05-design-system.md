# 05. Design System

## Direction
Google Corporate / `about.google` aesthetic built on Material Design 3 principles: generous whitespace, crisp light surfaces, rounded 24 px cards, pill-shaped interactive controls, Google Blue primary actions with Google's signature 4-color accents, geometric sans-serif typography, and smooth Material motion.

## Colour tokens
| Token | Light | Dark (`html.dark`) | Use |
|---|---|---|---|
| `--color-ink` | `#202124` | `#E8EAED` | Primary text (Google Grey 900 / 200) |
| `--color-paper` | `#FFFFFF` | `#131314` | Primary surface |
| `--color-paper-muted` | `#F8F9FA` | `#1E1F20` | Alternate section bands & sidebar |
| `--color-surface-tonal` | `#F1F3F4` | `#282A2C` | Chips, recessed containers, hover surfaces |
| `--color-ink-muted` | `#5F6368` | `#9AA0A6` | Secondary text |
| `--color-rule` | `#DADCE0` | `#3C4043` | Hairlines and card borders |
| `--color-accent` | `#1A73E8` | `#8AB4F8` | Primary Google Blue actions, active states, focus rings |
| `--color-accent-hover` | `#1765CC` | `#AECBFA` | Hover state for primary blue and accessible text links |
| `--color-accent-soft` | `#E8F0FE` | `#1E3A5F` | Tinted blue container and active pill fill |
| `--color-google-blue` | `#4285F4` | `#669DF6` | Google Blue accent |
| `--color-google-red` | `#EA4335` | `#F28B82` | Google Red accent & destructive state |
| `--color-google-yellow` | `#FBBC04` | `#FDD663` | Google Yellow accent |
| `--color-google-green` | `#34A853` | `#81C995` | Google Green accent & active/current status |

Define all tokens in Tailwind 4 `@theme` (`resources/css/tokens.css`), with dark overrides in `:root.dark`. No raw hex values in Blade or Vue components. Theme supports **Light** and **Dark** modes only (no system mode), toggled via a single smooth animated button.

## Type
| Role | Family |
|---|---|
| Headlines | Plus Jakarta Sans (geometric Google Sans-style display) |
| Body and UI (public & admin) | Inter |
| Bangla | Hind Siliguri |
| Code and data | JetBrains Mono |

Self-host fonts via `@fontsource/*`, `font-display: swap`, subset where possible. Body 16–18 px, line height 1.65, measure 60–75 characters. Fluid headline sizes with `clamp()`.

## Layout
- 12-column grid, max width 1200 px; single column under 640 px
- Spacing scale: 4, 8, 12, 16, 24, 32, 48, 64, 96
- Radius: `24px` (`rounded-3xl`) for primary cards, `16px` (`rounded-2xl`) for containers, `12px` (`rounded-xl`) for form inputs, `9999px` (`rounded-full`) for buttons, filter pills, tags, and status badges
- Surface hierarchy: crisp hairline borders (`#DADCE0`) with subtle Material elevation shadows (`--shadow-card`, `--shadow-card-hover`) on interactive cards
- Section header: subtle 4-color Google dot/bar accent or tonal pill eyebrow, clean geometric headline, and optional trailing action pill

## Components
Public components are Blade components.

Masthead navigation (sticky translucent glass header with active pill/indicator), section header, project card, evidence card, timeline entry, level indicator (word plus 4 pill segments, never a percentage), tag, button (primary pill, secondary tonal/outlined pill, text link), form field, pagination, empty state.

## Motion
- Material emphasized-decelerate easing (`cubic-bezier(0.2, 0, 0, 1)`) for entrances and card elevations; standard easing (`cubic-bezier(0.4, 0, 0.2, 1)`) for hover colors and focus states.
- Smooth hover lift (`translateY(-3px)`) and shadow elevation on interactive cards (`280 ms`).
- Progressive scroll-reveal entrance (`520 ms` with gentle `18px` vertical settle and optional stagger) triggered via `IntersectionObserver` only when JS is active (`js-motion` on `<html>`), keeping pages 100% readable when JS is disabled.
- Respect `prefers-reduced-motion: reduce`. No scroll hijacking, no loading screens.

## Accessibility
Contrast AA (4.5:1+ for text); visible focus ring in Google Blue (`--color-accent`); 44 px minimum touch targets; skip link; semantic headings in order; alt text required for meaningful images.

## Admin UI
Use the starter kit's shadcn-vue components and sidebar layout, Inter font, sharing the Google Material Design 3 colour and rounded geometry tokens (`--color-accent`, `--color-ink`, `--color-paper`, `--color-paper-muted`, `--color-rule`, rounded buttons/cards/inputs).

## Do not
Skill percentage bars, stock illustrations, auto-playing media, fake counters, or scroll hijacking.
