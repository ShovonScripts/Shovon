# 05. Design System

## Direction
Editorial, broadsheet-inspired: strong type hierarchy, column grid, visible rules and borders, generous whitespace. Premium through typography, not effects.

## Colour tokens
| Token | Light | Use |
|---|---|---|
| `--color-ink` | `#111111` | Text, heavy rules |
| `--color-paper` | `#FFFFFF` | Background |
| `--color-paper-muted` | `#F5F4F1` | Alternate bands |
| `--color-ink-muted` | `#555555` | Secondary text |
| `--color-rule` | `#D9D7D2` | Hairlines |
| `--color-accent` | `#B3121B` | Links, key actions, one highlight per view |

Define tokens in Tailwind 4 `@theme`. No raw hex values in components. Dark mode is out of v1.

## Type
| Role | Family |
|---|---|
| Headlines | Playfair Display |
| Body and UI (public) | Source Serif 4 for long text, Inter for labels and controls |
| Bangla | Hind Siliguri |
| Code and data | JetBrains Mono |

Self-host fonts, `font-display: swap`, subset where possible. Body 17-18 px, line height 1.6, measure 60-75 characters. Fluid headline sizes with `clamp()`.

## Layout
- 12-column grid, max width 1200 px; single column under 640 px
- Spacing scale: 4, 8, 12, 16, 24, 32, 48, 64, 96
- Radius: 0 (2 px for inputs at most). Separate with borders, not shadows
- Section header: heavy top rule, small caps label, headline

## Components
Public components are Blade components.

Masthead navigation, section header, project card, evidence card, timeline entry, level indicator (word plus 4 segments, never a percentage), tag, button (primary, secondary, text), form field, pagination, empty state.

## Motion
Short fades or underline transitions under 200 ms. Respect `prefers-reduced-motion`. No scroll hijacking, no loading screens.

## Accessibility
Contrast AA; visible focus ring in accent; 44 px touch targets; skip link; semantic headings in order; alt text required for meaningful images.

## Admin UI
Use the starter kit's shadcn-vue components and sidebar layout, Inter only, same colour tokens. Favour clarity and density over the editorial style.

## Do not
Gradient blobs, glassmorphism, skill percentage bars, stock illustrations, auto-playing media, fake counters.
