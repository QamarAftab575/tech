# Design System Inspired by Bitsclan

> Auto-extracted from `https://www.bitsclan.com/ai-automation-agency` on 2026-06-27

## 1. Visual Theme & Atmosphere

Friendly, approachable design with rounded shapes and generous whitespace.

The hero section leads with "Top AI Automation Development Agency" followed by "Recover 20–30% More Productivity Across Your Business with AI Automation".

**Key Characteristics:**
- Outfit as the heading font
- Outfit as the body font for all running text
- Heading weight 600, letter-spacing 3px
- Light/white background (#ffffff) as the primary canvas
- Primary accent `#80b927` used for CTAs and brand highlights
- 8 shadow level(s) detected — tinted shadows
- Rounded corners (100px+) creating a friendly, approachable feel
- Tags: light, rounded, colorful, compact, sans-serif

## 2. Color Palette & Roles

### Primary
- **Primary Accent** (`#80b927`) · `--color-primary`: Brand color, CTA backgrounds, link text, interactive highlights.
- **Secondary Accent** (`#0d6efd`) · `--color-secondary`: Secondary brand, hover states, complementary highlights.
- **Background** (`#ffffff`) · `--color-bg`: Page background, primary canvas.

### Text
- **Text Primary** (`#212529`) · `--color-text`: Headings and body text.
- **Text Secondary** (`#666666`) · `--color-text-secondary`: Muted text, captions, placeholders.

### Borders & Surfaces
- **Border** (`#f4f6f7`) · `--color-border`: Dividers, outlines, input borders.

### Full Extracted Palette

| # | Hex | CSS Variable | Role | Area | Contrast |
|---|---|---|---|---|---|
| 1 | `#08172c` | `--palette-1` | section | large | text-light |
| 2 | `#ffffff` | `--palette-2` | block | large | text-dark |
| 3 | `#80b927` | `--palette-3` | text-accent | large | text-dark |
| 4 | `#f4f6f7` | `--palette-4` | section | large | text-dark |
| 5 | `#fde8e8` | `--palette-5` | badge | small | text-dark |
| 6 | `#000000` | `--palette-6` | button | small | text-light |
| 7 | `#00b67a` | `--palette-7` | text-accent | small | text-light |
| 8 | `#0d6efd` | `--palette-8` | text-accent | small | text-light |
| 9 | `#e7eaee` | `--palette-9` | badge | small | text-dark |
| 10 | `#25303f` | `--palette-10` | text-accent | small | text-light |

## 3. Typography Rules

- **Heading Font:** `Outfit`, sans-serif
- **Body Font:** `Outfit`, sans-serif

### Type Hierarchy

| Role | Font | Size | Weight | Line Height | Letter Spacing |
|---|---|---|---|---|---|
| H1 | Outfit | 14px | 600 | 16.8px | 3px |
| H2 | Outfit | 12px | 600 | 14.4px | 2px |
| H3 | Outfit | 21px | 500 | 25.2px | normal |
| H4 | Outfit | 21px | 600 | 25.2px | normal |
| Body | Outfit | 14px | 500 | 21px | 1.12px |

### Type Scale

| Token | Size | Suggested Usage |
|---|---|---|
| Display | `60px` | headings |
| H1 | `56px` | headings |
| H2 | `55px` | headings |
| H3 | `44px` | headings |
| H4 | `42px` | headings |
| Body L | `40px` | body / supporting text |
| Body | `38px` | body / supporting text |
| Small | `36px` | body / supporting text |
| XS | `34px` | body / supporting text |
| Caption | `32px` | body / supporting text |

## 4. Component Stylings

### Primary Button

```css
.btn-primary {
  background: transparent;
  color: #000000;
  border-radius: 0px;
  padding: 0px 0px;
  font-size: 16px;
  font-weight: 500;
  border: none;
  cursor: pointer;
}
```

### Pill Button

```css
.btn-pill {
  background: #80b927;
  color: #ffffff;
  border-radius: 100px;
  padding: 15px 16px;
  font-size: 14px;
  font-weight: 500;
  border: 1.6px solid rgba(0, 0, 0, 0);
  cursor: pointer;
}
```

### Card

```css
.card {
  background: #ffffff;
  border-radius: 14px;
  padding: 12px;
  box-shadow: rgba(15, 23, 42, 0.05) 0px 6px 18px 0px;
}
```

## 5. Layout Principles

- **Base spacing unit:** `12px` — use multiples (24px, 36px, 48px, etc.)

### Spacing Scale (extracted from real elements)

| Token | Value | Role |
|---|---|---|
| spacing-1 | `12px` | element |
| spacing-2 | `8px` | element |
| spacing-3 | `15px` | element |
| spacing-4 | `45px` | card |
| spacing-5 | `30px` | card |
| spacing-6 | `6px` | element |
| spacing-7 | `7px` | element |
| spacing-8 | `80px` | section |

### Border Radius Scale

| Token | Value | Element |
|---|---|---|
| radius-pill | `100px` | pill |
| radius-button | `14px` | button |
| radius-card | `16px` | card |
| radius-card | `50px` | card |
| radius-button | `12px` | button |
| radius-card | `18px` | card |

## 6. Depth & Elevation

| Level | Shadow | Usage |
|---|---|---|
| High | `rgba(15, 23, 42, 0.05) 0px 6px 18px 0px` | Modals, floating elements |
| Deep | `rgba(15, 23, 42, 0.05) 0px 12px 30px 0px` | Hero sections, deep layers |
| Mid | `rgba(0, 0, 0, 0.05) 0px 4px 12px 0px` | Dropdowns, popovers |
| Deep | `rgba(0, 0, 0, 0.176) 0px 16px 48px 0px` | Hero sections, deep layers |
| High | `rgba(15, 23, 42, 0.1) 0px 6px 16px 0px` | Modals, floating elements |

> **Note:** This site uses chromatic (color-tinted) shadows rather than pure black — this is a deliberate brand choice that adds warmth to elevation.

## 7. Do's and Don'ts

### Do
- Use `#ffffff` as the primary background color
- Use `Outfit` for all headings and `Outfit` for body text
- Use `#80b927` as the single dominant accent/CTA color
- Maintain `12px` as the base spacing unit — all gaps should be multiples
- Use rounded corners (`100px`+) consistently for all interactive elements
- Embrace bold color combinations — playful energy is the point
- Apply the shadow system for elevation — use the extracted shadow values
- Use weight 600 for headings to match the brand's typographic voice

### Don't
- Don't use colors outside the extracted palette without justification
- Don't substitute Outfit/Outfit with generic alternatives
- Don't use irregular spacing — stick to 12px grid
- Don't use dark/black backgrounds — this is a light-themed design
- Don't use sharp corners — they feel hostile in this rounded design language
- Don't use oversized hero text — this brand uses restrained type
- Don't use pure black (#000000) for text — use `#212529` instead
- Don't add decorative elements not present in the original design — no badges, ribbons, banners, or ornaments unless the source site uses them
- Don't invent UI patterns the source site doesn't have — if the original has no NEW badge, don't add one just because a red is in the palette

## 8. Responsive Behavior

| Breakpoint | Width | Notes |
|---|---|---|
| Mobile | < 640px | Single column, stack sections, reduce font sizes ~80% |
| Tablet | 640–1024px | 2-column where appropriate, maintain spacing ratios |
| Desktop | 1024–1440px | Full layout as designed |
| Wide | > 1440px | Max-width container, center content |

- Touch targets: minimum 44×44px on mobile
- Maintain 12px base unit across breakpoints — only scale multipliers

## 9. Agent Prompt Guide

### Quick Color Reference

```
Background:  #ffffff
Text:        #212529
Accent:      #80b927
Secondary:   #0d6efd
Border:      #f4f6f7
```

### Example Prompts

1. "Build a hero section with a `#ffffff` background, `Outfit` heading in `#212529`, and a `#80b927` CTA button with 100px radius."
2. "Create a pricing card using background `#ffffff`, border `#f4f6f7`, `Outfit` for text, and 36px padding."
3. "Design a navigation bar — `#ffffff` background, `#212529` links, `#80b927` for active state."
4. "Build a feature grid with 3 columns, 36px gap, each card using the card component style."
5. "Create a footer with `#212529` background, `#ffffff` text, and 24px padding."

### Iteration Guide

1. Start with layout structure (sections, grid, spacing)
2. Apply colors from the palette — background first, then text, then accents
3. Set typography — font families, sizes from the type scale, weights
4. Add components — buttons, cards, inputs using the specs above
5. Apply border-radius consistently across all elements
6. Add shadows for depth — use the extracted shadow values, not defaults
7. Check responsive behavior — test mobile and tablet layouts
8. Final pass — verify all colors match, spacing is consistent, fonts are correct

## 10. CSS Custom Properties

> 40 custom properties extracted from `:root` / `html` stylesheets.

### Color Variables

| Variable | Value |
|---|---|
| `--swiper-theme-color` | `#007aff` |
| `--toastify-color-light` | `#fff` |
| `--toastify-color-dark` | `#121212` |
| `--toastify-color-info` | `#3498db` |
| `--toastify-color-success` | `#07bc0c` |
| `--toastify-color-warning` | `#f1c40f` |
| `--toastify-color-error` | `#e74c3c` |
| `--toastify-color-transparent` | `#ffffffb3` |
| `--toastify-toast-background` | `#fff` |
| `--toastify-text-color-light` | `#757575` |
| `--toastify-text-color-dark` | `#fff` |
| `--toastify-text-color-info` | `#fff` |
| `--toastify-text-color-success` | `#fff` |
| `--toastify-text-color-warning` | `#fff` |
| `--toastify-text-color-error` | `#fff` |
| `--toastify-spinner-color` | `#616161` |
| `--toastify-spinner-color-empty-area` | `#e0e0e0` |
| `--toastify-color-progress-light` | `linear-gradient(90deg,#4cd964,#5ac8fa,#007aff,#34aadc,#5856d6,#ff2d55)` |
| `--toastify-color-progress-dark` | `#bb86fc` |

### Spacing Variables

| Variable | Value |
|---|---|
| `--swiper-navigation-size` | `44px` |
| `--toastify-toast-width` | `320px` |
| `--toastify-toast-offset` | `16px` |
| `--toastify-toast-min-height` | `64px` |
| `--toastify-toast-max-height` | `800px` |
| `--toastify-toast-bd-radius` | `6px` |
| `--toastify-z-index` | `9999` |
| `--toastify-color-progress-bgo` | `0.2` |

### Typography Variables

| Variable | Value |
|---|---|
| `--toastify-font-family` | `sans-serif` |

### Other Variables

| Variable | Value |
|---|---|
| `--toastify-icon-color-info` | `var(--toastify-color-info)` |
| `--toastify-icon-color-success` | `var(--toastify-color-success)` |
| `--toastify-icon-color-warning` | `var(--toastify-color-warning)` |
| `--toastify-icon-color-error` | `var(--toastify-color-error)` |
| `--toastify-toast-top` | `max(var(--toastify-toast-offset),env(safe-area-inset-top))` |
| `--toastify-toast-right` | `max(var(--toastify-toast-offset),env(safe-area-inset-right))` |
| `--toastify-toast-left` | `max(var(--toastify-toast-offset),env(safe-area-inset-left))` |
| `--toastify-toast-bottom` | `max(var(--toastify-toast-offset),env(safe-area-inset-bottom))` |
| `--toastify-color-progress-info` | `var(--toastify-color-info)` |
| `--toastify-color-progress-success` | `var(--toastify-color-success)` |
| `--toastify-color-progress-warning` | `var(--toastify-color-warning)` |
| `--toastify-color-progress-error` | `var(--toastify-color-error)` |
