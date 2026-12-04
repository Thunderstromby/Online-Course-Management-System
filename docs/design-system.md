NEXORA — Design System
Version 1.0 | Status: Implementation-ready design proposal, pending approval | 2026-12-04
1. Brand
Concept: The Art of Learning. Personality: intellectual, premium, calm, trustworthy, sophisticated, futuristic and professional. Keywords: cinematic luxury, editorial, architectural, minimal, immersive, warm, precise. Archetypes: Sage and Creator.

Principles: (1) functionality before spectacle; (2) editorial hierarchy and generous whitespace; (3) restrained gold and dimensional detail; (4) consistent, predictable controls; (5) accessible by default; (6) progressively enhance, never block; (7) reuse assets and components. Public pages use ivory with charcoal cinematic sections; student and administrator portals use charcoal; the learning reader uses a quiet, high-contrast surface. No generic blue-and-white theme, neon, gamification or commercial marketplace patterns.

Logo proposal: geometric N monogram and uppercase NEXORA wordmark, tracking .16em, monochrome charcoal/ivory with optional gold accent. Minimum monogram 24px; clear space 25% of mark height. Final artwork and licensing pending.
2. Color and tokens
Primary brand = warm ivory #F4EFE6; secondary = charcoal #191917; accent = muted gold #BDA477. Public action primary is charcoal; portal action primary is gold. Gold is not small text on ivory. Sand and graphite provide tonal depth; bronze is decorative only. Semantic foregrounds below are deliberately adjusted from creative-direction swatches to improve contrast.
Semantic token	Light	Dark
Background	#F4EFE6	#191917
Surface	#FFFCF7	#292927
Surface alternate	#DED5C6	#222220
Text	#191917	#F4EFE6
Muted text	#625C52	#BDB8AE
Decorative border	#DED5C6	#3C3C37
Control border	#857C6D	#85857D
Primary action	#191917	#BDA477
On primary	#F4EFE6	#191917
Primary hover	#363630	#D1B98C
Accent text / focus	#70552F	#BDA477
Success	#286348	#80C7A5
Warning	#785009	#E7B965
Error	#A52F35	#FF9B9B
Information	#345C86	#9EC3EA
Disabled surface	#E7E0D5	#363633
Disabled text	#625C52	#BDB8AE


Status colors are foregrounds, not universal fills; use on background or surface with icon and text. Destructive filled buttons use light error background and white text in both themes. Never use decorative borders as the only control boundary. No text directly over unpredictable imagery without opaque backing or validated scrim.
3. Typography
Cormorant Garamond (500, 600) for public headings; Manrope (400, 500, 600, 700) for body, controls and portals. Bundle licensed local WOFF2 fonts; fallback Georgia and system-ui. No runtime CDN dependency. All dimensions below assume 16px root; use rem and fluid clamp. Portal H1–H4 use Manrope at 32/24/20/18px desktop and 28/22/18/16px mobile; line-height 1.3, weight 700 for H1/H2, 600 otherwise.
Style	Desktop / mobile px	Weight	Line height	Tracking
Hero	96 / 52	500	1.0	-.035em
H1	64 / 40	600	1.08	-.025em
H2	48 / 32	600	1.12	-.02em
H3	32 / 26	600	1.2	-.01em
H4	24 / 20	600	1.3	0
Lead	18 / 17	400	1.6	0
Body	16 / 16	400	1.6	0
Small	14 / 14	400	1.5	0
Eyebrow	12 / 12	600	1.5	.08em
Button	14 / 14	600	1.4	0
Field label	14 / 14	600	1.4	0


Reader measure 65–75 characters, body 16–18px; tables 14px; statistics 32px, weight 700, tabular numerals. Semantic heading order independent of visual size. Avoid truncating essential titles; wrap long words.
4. Layout
Container max 1440px including gutters; centered. Grid 4/8/12 columns; gaps 16/24/32px. Spacing scale in px: 0,4,8,12,16,20,24,32,40,48,56,64,72,80,96,120,140. Use multiples of 4; no arbitrary spacing except hairlines. Public sections 64px mobile, 80px tablet, 120px desktop; portal sections 24–32px; card padding 20px mobile/24px desktop; form field gap 20px.
Viewport	Gutter	Grid	Catalog	Portal
<640px	20px	4	1 column	Drawer; stacked content
640–1023px	32px	8	2 columns	Drawer; 2-column stats if space
1024–1439px	48px	12	3 columns	248px sidebar; main min-width 0
>=1440px	80px	12	4 columns	248px sidebar; centered content


Navbar 72px desktop/64px mobile; portal topbar 64px; sticky header must not obscure focus. Hero min-height calc(100svh - header), never fixed height; 6/6 split desktop, stacked mobile. Forms max 480px for login, 760px for edit forms. Footer stacks on mobile. Tables scroll within their own labeled region; no horizontal page overflow. At 320px use single column and wrap controls. Z layers: base 0, decoration 1, sticky 20, dropdown 30, scrim 40, dialog 50, toast 60.

Radii: 4px small, 8px controls, 12px cards, 20px feature panels, 999px avatars/progress/tags only. Borders 1px. Shadows: subtle 0 2px 8px rgba(0,0,0,.06); card 0 8px 24px rgba(0,0,0,.10); elevated 0 16px 40px rgba(0,0,0,.15); dark 0 8px 24px rgba(0,0,0,.25); gold glow 0 0 24px rgba(189,164,119,.12). Use tonal separation rather than shadows on dashboards.
5. Component contracts
All interactive components have default, hover (fine pointer only), focus-visible, active, disabled and pending variants where applicable. Native controls preferred. Component APIs below are framework-neutral contracts; actual authorization and validation belong on the server. No control implies an unapproved feature.
Component / proposed props	Anatomy, dimensions and behavior
Navbar (links, activePath, session)	Brand, Home/About/Courses/Contact links, session-appropriate CTA; 72/64px height. Active underline and aria-current=page. Mobile menu button with aria-expanded and labeled navigation; Escape closes, focus returns. Catalog access follows policy.
Portal shell (role, activePath)	248px sidebar, 64px topbar, content and logout. Student: dashboard, My Courses, profile; admin: overview, courses, students, enrollments, messages. Drawer on smaller screens; no role switching.
Button (variant, size, disabled, pending, icon)	Primary, secondary outline, tertiary text, destructive. 48px standard, 56px large, 40px compact desktop only; touch min 44px. Padding 20–28px, radius 8px, gap 8px. Primary uses action/on-action; outline uses control border and text. Pending spinner + operation label; guard duplicate requests. Disabled uses disabled palette.
Input / Textarea (id, label, value, error, hint, required, disabled)	Persistent label, 8px gap, 48px height, 12–16px inset, 8px radius, control border, surface fill. Textarea min 120px, vertical resize. Error text + error border and aria-invalid/aria-describedby. Placeholder never replaces label.
Select / Dropdown (options, value, label, disabled)	Native select preferred for category and filters; 48px, chevron 16px. Custom menu only if needed: correct expanded state, Escape, keyboard navigation, viewport collision handling, focus restoration. Selected item has text/check, not color alone.
Course card (course, enrollmentState, progress, action)	16:9 image, category, title, description excerpt, instructor/duration as appropriate, action. 12px radius, 1px border, 20–24px padding, 16px internal gap. Title link or explicit CTA; no nested interactive link. Student card shows confirmed progress and Continue Learning when eligible. Public-only tilt.
Stat card (label, value, status)	Label, large tabular value, optional icon; 24px padding, graphite surface, no tilt. Zero is valid; failed/missing values show unavailable, not fabricated zero.
Material row (title, type, completion, allowedActions)	20px icon, title, PDF/Text label, confirmed completion status and permitted action. 16px padding; mobile stacks. Completion unit is supplied by approved business model, not inferred by component.
Modal (title, description, open, actions, busy)	480px default / 640px wide; max width calc(100% - 32px), max height 90dvh, internal scroll; 24px padding, radius 12px, .60 charcoal scrim. Focus enters, stays inside, returns to trigger; Escape closes when safe. Destructive confirm defaults focus to Cancel. Explain actual consequences; no optimistic deletion.
Table (columns, rows, loading, error, empty)	Caption, semantic headers, 48px header, >=56px row, 12–16px cell padding, 14px text. Left-align text/right-align numeric values; row actions explicitly labeled. No unapproved bulk actions/export/sorting. Mobile scroll region with accessible label; optional record cards preserving fields.
Form (fields, submit, pending, errors)	20px field gap, 24px section gap, error summary after failed submit, focus first invalid field or summary. Preserve non-sensitive inputs on failure, do not expose passwords. Single column mobile; two columns for related desktop fields. Success only after server confirmation.
File input (accept, state, error)	PDF label, native choose-file control, filename, upload progress if measurable, retry on failure. Show approved limit only; no invented limit. Server validates content. Drag/drop optional enhancement, never sole path.
Footer (links, brand)	Logo, short description, public navigation, approved contact info only; 48px top padding, 24px gap, 1px top border. Admin login link if approved IA places it here. No invented social/contact/legal links.
Progress (value, label, state)	8px track, gold fill, numeric label and accessible progressbar name/value. Clamp visual range only after validating data; invalid/missing value = unavailable. Zero-unit behavior TBD.
Badge (status, label)	12–14px label, icon if meaningful, radius 999px, 4px 8px padding; semantic foreground on surface. Use actual status, not fabricated state.
Feedback (kind, title, message, retry)	Loading skeleton, empty state, inline error, success status, disconnected, restricted. Error uses alert when newly triggered; nonurgent status uses polite live region. Toast optional, never sole error channel.


Icons: one rounded outline family, 1.75px stroke, 20px standard, 16px small, 32–48px decorative. Decorative icons aria-hidden; icon-only controls require accessible name and 44px target. Forms, tables and learning controls remain stable, no magnetic effects.
Screen composition
Home: cinematic hero, editorial content sections, course discovery CTA. About: alternating image/text. Catalog: heading, search/category controls, responsive grid and result feedback. Details: artwork, metadata, description, enrollment CTA based on role/state. Contact: two-column information/form, stacked on mobile. Student auth: split artwork/form; admin auth: dark, restrained, no admin registration. Student dashboard/My Courses: progress and course cards; learning: material navigation + reader + completion control; profile: labeled form. Admin overview: approved real statistics; course/student/enrollment/message management: shared table and detail/form patterns; materials: PDF upload/text editor. No quizzes, assignments, grading, certificates, payments or instructor-account screens.
Operational state rules
Loading: preserve layout, skeletons aria-hidden, busy region and text. Empty: explain absence, relevant permitted CTA. No search results: clear filters. Error: explain failure and retry if safe. Disconnected: retain safe input, never claim saved; verify ambiguous writes before retry. Restricted: no protected content, appropriate sign-in/back action. Missing thumbnail: branded 16:9 placeholder. Missing material: unavailable message. Blocked course deletion: explain enrollment restriction; enforce server-side. Do not expose internal error details. Do not offer unapproved reactivation, undo completion or download behavior.
6. Motion
Effect	Timing / implementation	Scope
Page transition	300ms crossfade, no navigation delay	All, portal 150ms
Hero entrance	1200ms total, opacity + 24px rise, stagger 80ms	Home
Heading reveal	600ms, 16px rise or decorative mask; text always accessible	Public sections
Scroll reveal	600ms once, threshold 15%, stagger 60ms capped 240ms	Home/About
Parallax	Max 16px travel, no pinned scroll or hijacking	Selected public artwork
Smooth scroll	Native smooth anchor scroll only	Public
Hover	250ms, card lift 4px, image max scale 1.04	Public cards
Card tilt	Max +/-4 degrees, reset on pointer leave, no layout shift	Public only
Magnetic CTA	Max 6px visual child movement; stationary hit area	Selected public discovery links only
Mouse follow	Hero sculpture orientation +/-6 degrees, damped	Fine pointer only
Cursor	16px decorative ring following pointer, pointer-events none; native cursor retained	Selected hero artwork
Micro-interaction	150ms color/opacity; active scale .98 optional	Buttons/controls
Modal	250ms opacity + 8px translation; focus immediate	Dialogs
Counter/progress	800ms count, 300ms width; accessible value is final confirmed value	Dashboard
Loading	Spinner 800ms rotation; static skeleton or subtle 1.5s pulse	Actual pending work
Floating	8s cycle, max 8px vertical, gentle rotation	Hero/decorations


Easing: cubic-bezier(.22,1,.36,1) for entrances; ease-out for hover; linear for spinner. Motion intensity relative: home 85, about 60, catalog 40, details 35, auth 20, student 25, reader 10, admin 15. Use transform/opacity, requestAnimationFrame for pointer-driven effects, cancel on unmount, pause offscreen/hidden. Content is visible before enhancement; never hide content indefinitely if scripts fail. Provide Pause effects control for persistent decorative motion; honor reduced motion and coarse pointer. No audio. Reduced motion: no tilt, parallax, floating, magnetic effect, smooth scroll, masked reveal, animated counters or custom cursor; instant progress and navigation, static loading label. User can still operate all controls.
7. 2D visual language
Use thin architectural rules, concentric rings, geometric N motifs, restrained arcs and generous negative space. Illustrations are editorial sculpture renders: glass, bronze, dark metal, stone; warm directional light, subdued saturation, consistent grading. Course thumbnails 16:9, no embedded text, subject centered, original or licensed assets. Decorative imagery empty alt; meaningful imagery descriptive alt. Gradients: light radial gold at 12% opacity into transparent; dark radial graphite into charcoal; image scrim charcoal 75% to transparent only when text contrast validated. Glass only on selected decorative/navigation panels, opaque fallback, never behind tables or reader text. No heavy blur, cartoons, neon or clutter.
8. 3D specification
Enabled selectively, as explicitly approved. Signature homepage Knowledge Sculpture: sculptural open book with glass rings and abstract prisms, brushed dark metal and muted gold edges. Warm key light, soft fill/rim, charcoal or ivory studio backdrop. Proposed camera: perspective 40-degree field of view, fixed framing, no orbit/zoom controls, object orientation reacts +/-6 degrees to pointer. Slow float 8s, rotation +/-3 degrees; pause control. No navigation or essential action inside canvas. Decorative canvas aria-hidden; hero headline and CTA ordinary HTML. Reserve scene aspect ratio 4:3 desktop / 1:1 mobile; poster visible immediately; only one live scene, reuse static renders elsewhere.
Area	Treatment
Home hero	Interactive 3D on capable desktop/laptop
Home/About sections	Reused sculpture renders or lightweight dimensional effects
Catalog/details	Static cinematic images; CSS perspective tilt on cards
Authentication	Static artwork
Student/admin dashboards	Static accents, no live scene in operational content
Reader/forms/tables	No 3D


Fallback order: interactive full -> simplified (lower resolution/material complexity) -> static poster -> branded CSS placeholder. Mobile/coarse pointer defaults to poster or simplified scene without pointer dependence; reduced motion defaults to poster. WebGL unavailable, context lost, load failure or low performance must preserve layout and all actions. Proposed implementation budgets: one live canvas, pixel ratio capped 1.5, hero asset <=2MB, poster <=250KB, thumbnail <=150KB, target 30fps minimum before fallback; pause rendering offscreen/hidden. These are proposed QA budgets, not measured or approved targets. No engine selected; local assets only, no mandatory external service.
9. Accessibility
Proposed target WCAG 2.2 AA, not a certification. Normal text >=4.5:1, large text >=3:1 (24px regular or ~18.67px bold), meaningful non-text boundaries/focus >=3:1 against adjacent surfaces. Validate actual rendered states including hover, error, gradients and overlays. Visible 2px focus ring with 3px offset; use theme focus color, with contrasting separator if adjacent fill is similar. Never remove focus without replacement. Underline inline links. Native keyboard controls; logical tab order, skip link, landmarks, one main landmark, semantic headings and tables, modal focus management. No hover-only action. 44px touch targets; support 200% text zoom and 320 CSS px reflow except necessary data table scroll. Persistent labels, instructions, required text, errors linked to fields. Status and progress use text plus color. Reduced-motion media query and explicit pause for persistent decorative movement. PDF accessibility depends on actual supplied content; use readable text material and accessible PDFs where available, do not claim remediation of unknown files.
10. Implementation handoff and QA
Use companion design-tokens.css as source of semantic variables and baseline utilities. Load locally licensed fonts separately (not included). Set data-theme="dark" on portal root and cinematic sections; default light. Components consume semantic tokens, not raw hex, except decorative brand art. No automatic OS theme switch required. CSS is framework-neutral; interaction contracts require implementation and tests. Prefer P0 tokens, shells, forms, cards, tables, states and accessibility; P1 hero, thumbnails, interactive sculpture and shared motion; P2 magnetic/cursor/parallax refinements. Priorities do not remove approved motion requirements.

Acceptance checklist: verify light/dark color pairs; keyboard-only login/enrollment/admin workflow; mobile 320/375/640/768/1024/1440 widths; 200% zoom; reduced motion; touch and mouse; loading/empty/error/restricted/disconnected states; no false success; PDF and image failure; 3D unavailable/context lost; actual data counters; course deletion blocked by approved rule; no excluded features; all assets available locally. Test actual browser/device matrix once agreed.
Decisions and blockers
Exact shades, semantic adjustments, typefaces, dimensions, responsive rules, logo and scene design, component APIs, proposed performance budgets and WCAG target are design decisions proposed here, not newly approved business requirements. Source documents: discovery notes §§13–20; SRS §§19,21–24,28; creative direction §§4–27. Learning-unit structure, progress/reenrollment/Continue Learning rules, historical enrollment deletion eligibility, public course access, PDF access method/limits, profile fields, dashboard metrics and contact details remain open. Components accept authoritative states rather than resolve those decisions. Production artwork/fonts and licensing not delivered; no application or 3D engine implemented or tested. Two-day, zero-budget constraint remains a feasibility risk; any incomplete approved effect requires explicit exception. No framework, database or animation/3D library selected.