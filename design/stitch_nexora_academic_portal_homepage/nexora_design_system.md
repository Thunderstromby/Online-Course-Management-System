---
name: "NEXORA — The Art of Learning"
description: "Cinematic luxury and editorial architecture design system for NEXORA, an institution-focused Online Course Management System."
---

## Overview

NEXORA is an institution-focused Online Course Management System — "The Art of Learning." Its visual identity merges contemporary digital academy with architectural library and digital art gallery: warm, expressive editorial storytelling on public discovery surfaces, transitioning to calm, structured precision in learning workflows.

The system balances two archetypes — **Sage** and **Creator** — using generous whitespace, fine architectural rules, warm paper-like ivory surfaces, deep charcoal studio sections, and restrained muted gold accents. Never a commercial marketplace or generic SaaS.

## Colors

Public pages target a distribution of roughly 65% warm ivory (`#F4EFE6`), 25% deep charcoal (`#191917`), and 10% metallic and sand accents. Portal surfaces invert to 70% deep charcoal, 20% graphite (`#292927`), and 10% muted gold (`#BDA477`) accents.

### Strict Color Rules

- Never use gold (`#BDA477`) as small body text on warm ivory (`#F4EFE6`).
- Use deep charcoal primary buttons (`#191917`) on public light sections.
- Use muted gold primary buttons (`#BDA477`) on dark charcoal sections and portals.
- Use antique bronze (`#8C7354`) exclusively for decorative artwork, thin underlines, and architectural rules.
- Reserve semantic colors (`success`, `warning`, `error`, `info`) strictly for operational feedback.
- Do not introduce indigo, violet, electric blue, or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only; never place gradients behind forms, tables, or learning content.

```yaml
colors:
  muted-gold: "#BDA477"
  muted-gold-hover: "#D1B98C"
  antique-bronze: "#8C7354"
  soft-sand: "#DED5C6"
  graphite: "#292927"
  light:
    background: "#F4EFE6"
    surface: "#FFFCF7"
    surface-alt: "#DED5C6"
    on-background: "#191917"
    on-surface: "#191917"
    muted: "#625C52"
    border-decorative: "#DED5C6"
    border-control: "#857C6D"
    primary: "#191917"
    on-primary: "#F4EFE6"
    primary-hover: "#363630"
    accent-text: "#70552F"
    success: "#286348"
    warning: "#785009"
    error: "#A52F35"
    info: "#345C86"
    disabled-surface: "#E7E0D5"
    disabled-text: "#625C52"
  dark:
    background: "#191917"
    surface: "#292927"
    surface-alt: "#222220"
    on-background: "#F4EFE6"
    on-surface: "#F4EFE6"
    muted: "#BDB8AE"
    border-decorative: "#3C3C37"
    border-control: "#85857D"
    primary: "#BDA477"
    on-primary: "#191917"
    primary-hover: "#D1B98C"
    accent-text: "#BDA477"
    success: "#80C7A5"
    warning: "#E7B965"
    error: "#FF9B9B"
    info: "#9EC3EA"
    disabled-surface: "#363633"
    disabled-text: "#BDB8AE"
```

## Typography

**Cormorant Garamond** supplies the editorial, literary, and intellectual personality for public storytelling and large expressive headlines (`hero`, `h1`–`h4`). **Manrope** supplies modernity, precision, and functional readability for navigation, body text, forms, tables, statistics, and buttons. Statistics use `tabular-nums`.

- Use tight tracking (`-0.02em`) for editorial headlines, uppercase eyebrows with `0.08em` tracking, and normal tracking for functional text.
- Maintain a comfortable 65–75-character line length for reading content.
- Use Lucide rounded-outline icons exclusively (`1.75px` stroke, `20px` standard, `16px` small, `32px`–`48px` decorative), never mixed icon families.

Icons: Lucide

```yaml
typography:
  hero:
    fontFamily: "Cormorant Garamond"
    fontSize: 96px
    fontWeight: 500
    lineHeight: 96px
    letterSpacing: -1.92px
  hero-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 500
    lineHeight: 35px
    letterSpacing: -0.64px
  h1:
    fontFamily: "Cormorant Garamond"
    fontSize: 64px
    fontWeight: 600
    lineHeight: 69px
    letterSpacing: -1.28px
  h1-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.64px
  h2:
    fontFamily: "Cormorant Garamond"
    fontSize: 48px
    fontWeight: 600
    lineHeight: 54px
    letterSpacing: -0.96px
  h2-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.64px
  h3:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.32px
  h4:
    fontFamily: "Cormorant Garamond"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 31px
    letterSpacing: -0.24px
  lead:
    fontFamily: "Manrope"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 29px
    letterSpacing: 0px
  body:
    fontFamily: "Manrope"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  small:
    fontFamily: "Manrope"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 21px
    letterSpacing: 0px
  eyebrow:
    fontFamily: "Manrope"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.96px
  button:
    fontFamily: "Manrope"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

The public layout uses a **12-column Fixed-Max-Width Grid** (`max-width: 1440px` including `80px` gutters and `32px` gaps on `>=1440px`; `48px` gutters and `32px` gaps on `1024–1439px`), collapsing to an **8-column grid** (`32px` gutters, `24px` gaps) on tablet (`640–1023px`) and a **4-column grid** (`20px` gutters, `16px` gaps) on mobile (`<640px`).

- Public vertical section padding: `120px` desktop, `80px` tablet, `64px` mobile.
- Card padding: `24px` desktop, `20px` mobile.
- Sticky navbar height: `72px` desktop, `64px` mobile.

```yaml
spacing:
  0: 0px
  1: 4px
  2: 8px
  3: 12px
  4: 16px
  5: 20px
  6: 24px
  8: 32px
  10: 40px
  12: 48px
  14: 56px
  16: 64px
  18: 72px
  20: 80px
  24: 96px
  30: 120px
  35: 140px
```

## Elevation & Depth

Hierarchy is established primarily through tonal surface shifts (`#F4EFE6` → `#FFFCF7` → `#DED5C6` in light mode; `#191917` → `#292927` in dark mode) and crisp `1px` architectural borders (`#DED5C6` light, `#3C3C37` dark).

- **Subtle shadow**: `0 2px 8px rgba(0, 0, 0, 0.06)`
- **Card shadow**: `0 8px 24px rgba(0, 0, 0, 0.10)`
- **Elevated shadow**: `0 16px 40px rgba(0, 0, 0, 0.15)`
- **Dark shadow**: `0 8px 24px rgba(0, 0, 0, 0.25)`
- **Accent glow**: `0 0 24px rgba(189, 164, 119, 0.12)` (decorative sections only)

Portal panels rely strictly on tonal contrast and `1px` borders rather than heavy elevation.

## Shapes

Corner radii are restrained and architectural. Pills (`9999px`) are reserved exclusively for avatars, badges, and progress indicators.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 20px
  full: 9999px
```

## Motion & Micro-interaction

Motion is cinematic, restrained, and decelerating (`cubic-bezier(0.22, 1, 0.36, 1)`). Decorative motion is disabled under `prefers-reduced-motion` and accompanied by a Pause Effects control when persistent. Never apply decorative motion to text readers, administrative tables, input fields, or destructive controls.

```yaml
motion:
  homepage-entrance:
    duration: 1200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.22, 1, 0.36, 1)
  reveal:
    duration: 600ms
    delay: 0ms
    timingFunction: cubic-bezier(0.22, 1, 0.36, 1)
  page-transition:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.22, 1, 0.36, 1)
  hover:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.22, 1, 0.36, 1)
  button-press:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.22, 1, 0.36, 1)
```

## Voice & Content Strategy

- **Tone**: Intellectual, poised, clear, and unhurried. Avoids commercial hype ("Reimagine", "Seamlessly", "Elevate", "Unlock").
- **Capitalisation**: Sentence case for editorial headlines and body copy; Title Case for navigation links, course titles, and primary button labels; uppercase with `0.08em` tracking for eyebrows.
- **Action Labels**: Specific verb phrases (`Explore Courses`, `Create Student Account`, `View Course`, `About NEXORA`), never generic `Submit` or `OK`.
- **Operational States**: Explicit, calm, and honest (`Loading…`, `No matching results`, `Unable to load`, `Unavailable`). Never fabricate institutional statistics, testimonials, or unconfirmed progress.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
