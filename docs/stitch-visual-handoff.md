# NEXORA — Stitch Visual Handoff Guide

**Path:** `docs/stitch-visual-handoff.md`
**Date:** 4 December 2026
**Status:** Inspection record and implementation guidance — not approval of the exports as final design.
**Scope:** One extracted Stitch export set. Every `code.html` file was opened and read directly; no file was renamed, edited, regenerated or reformatted.

## Verification basis (read this before using the document)

- All **42** HTML files were opened and read: 21 screens × 2 breakpoints (`_desktop_1440px` and `_mobile_375px`).
- **No PNG, JPG, WebP, GIF or SVG screenshot files exist anywhere in the project.** No rendered image was inspected. Visual appearance, animation behavior, contrast and responsive rendering are therefore **UNPROVEN** — only markup, generated CSS, classes and inline scripts were inspected.
- Imagery in the exports is referenced by remote `https://lh3.googleusercontent.com/...` URLs; no local image asset ships with the exports. Asset availability is **UNPROVEN**.
- The words "inspected" and "observed" below mean "read in the HTML source". They do not mean rendered visual QA.

---

## 1. Source packages

| Surface | ZIP name | HTML file count | PNG count | Archive test result |
|---|---|---:|---:|---|
| `design/stitch_nexora_academic_portal_homepage` (single extracted export set) | **None present.** No ZIP exists in the project; the reserved `design/stitch-exports/` folder is empty. | **42** (21 screens × desktop 1440px + mobile 375px; one `code.html` per folder) | **0** (no screenshot or image file of any extension in the project) | **N/A — no archive to test.** An archive integrity test (`unzip -t` equivalent) could not be run. Whether the original Stitch ZIP was complete or error-free is **UNPROVEN**. The extracted HTML set was inspected directly as the only available source. |

No second surface (e.g. a separate admin-only package) exists. File names were not used as evidence for content; each file's `<title>`, `<h1>` and body were read. Page identities in section 8 come from those reads.

---

## 2. Authority statement

**Stitch HTML and screenshots are a visual reference only.** They are generated prototypes with simulated states and hardcoded demonstration data. They do **not** decide behavior, data, access, business rules or page scope.

The deciding authorities are, in order: the **SRS** (`docs/srs.md`), the **role and permission matrix** (`docs/role-permission-matrix.md`), the **business rules** (currently empty in `docs/business-rules.md`; rules stated in `docs/discovery.md` and the SRS govern until it is populated), and the **sitemap** (`docs/sitemap.md`). `docs/design.md` and `docs/design-changes.md` decide visual direction; this guide interprets them for implementation; Stitch HTML and screenshots are the last reference.

Anything in an export that contradicts those documents is a generated-content problem (section 6), not a requirement. A visual component that appears in an export is not proof that an operation is permitted, implemented, persisted or authorized.

---

## 3. Token reconciliation

Targets come from `docs/design.md` §2.4, §3, §4 and `docs/design-changes.md` §4 (DC-05) and §5 (DC-06). Observations are from the actual `code.html` files (palette block at lines 12–54, font families at 81–92, Google Fonts link at 134, Lucide script at 135 in every file).

| Area | Target | Observed in exports | Unification rule |
|---|---|---|---|
| Brand palette | `#F4EFE6`, `#191917`, `#BDA477`, `#DED5C6`, `#292927`, `#8C7354` (`docs/design.md` §2.1) | Present as named tokens (`light-background`, `dark-background`, `muted-gold`, `soft-sand`, `graphite`, `antique-bronze`) in all 42 files. | Keep one token source. No per-surface palette variants. |
| Semantic light/dark pairs | Full light **and** dark maps in `docs/design.md` §2.4 (`#FFFCF7`/`#292927`, `#625C52`/`#BDB8AE`, `#A52F35`/`#FF9B9B`, etc.) | Both maps declared in all 42 files. Dark values are used as fixed colors for sidebars/dark sections; **no `dark:` utility, no `data-theme`, no toggle, no persistence** in any file. | Implement dark mode by switching the semantic token set on a theme root (e.g. `data-theme`), not by hardcoding `bg-dark-*` classes. Dark rendering is **UNPROVEN**. |
| Portal theme (DC-05 / DC-06) | Warm ivory workspace (`#F4EFE6`), cream surfaces (`#FFFCF7`), charcoal sidebar (`#191917`), gold accent (`#BDA477`), light primary buttons (DC-05/06 supersede the original dark SHELL-S/A workspace) | PG-08 and PG-09–PG-21 use light body/main/topbar backgrounds with dark sidebars and light primary buttons (e.g. PG-08 desktop L142–147, L196; PG-15 L145/L150). Consistent with DC-05/06 at class level. | Treat DC-05/06 as authoritative where they conflict with the original `docs/design.md` shell description. Rendered result is **UNPROVEN** (no screenshots). |
| Typography families | Cormorant Garamond for public expressive headlines; Manrope for all functional text and portals; **bundle locally, no runtime font CDN** (`docs/design.md` §3.4) | Correct families declared, but delivered through `https://fonts.googleapis.com/css2?family=Cormorant+Garamond...&family=Manrope...` in every file. | Bundle licensed font files locally; remove the runtime font CDN. Font licensing/delivery is **UNPROVEN**. |
| Typography application | Public H1–H4/hero Cormorant; portal functional text Manrope; DC-05 allows Cormorant selectively for major page/welcome titles | Public pages use Cormorant for hero/H1. PG-09–PG-21 declare `font-h1…h4` but apply `font-body` (Manrope) to headings — the serif face never renders in portals. | Unify by role of text, not by page: editorial/public display → Cormorant; portal functional headings, forms, tables, stats → Manrope. Optional Cormorant welcome headings must be an explicit, repeated token, not a one-off. |
| Icons | Lucide rounded outline, 1.75px stroke, 20px standard, single family only (`docs/design.md` §4) | Lucide via `<script src="https://unpkg.com/lucide@latest">` + `<i data-lucide="…" stroke-width="1.75">` + `lucide.createIcons()` in all 42; one inline SVG N monogram. No Material Symbols, icon fonts or emoji observed. | Keep Lucide as the only family; install a pinned local version instead of `@latest`; keep the inline SVG only for the approved monogram. Pinning is **UNPROVEN** in exports. |
| Extra decorative colors | Bronze decorative only; gold glow ≤12% decorative; no gradients behind forms/tables/learning content | PG-01–PG-05 add a fixed signature gradient (`#F6F7F8 → #C8CCD0 → #8F949A → #E2E5E8 → #6B7076`), stroke `#B5BAC0`, glow `rgba(189,164,119,0.12)` (e.g. PG-01 desktop L163, L200–208). | Permit these only in the hero/signature decoration. All meaningful UI colors must come from semantic tokens. |
| Status colors | Success `#286348`, Warning `#785009`, Error `#A52F35`, Info `#345C86` (light) | Present and used via `text-light-success`, `text-light-error`, `text-light-info` (e.g. PG-04 D L333, PG-05 D L304/L335). | Keep semantic names; never encode status by color alone — pair with text/icon. |
| Comment vs CSS conflicts | n/a | Stale comments: `/* #222220 */` next to `bg-dark-background` (`#191917`) and `Main Workspace (#191917)` above a light `main` (PG-15–PG-21 around L149–150/L258). | CSS values are authoritative; comments are **UNPROVEN** and must not be copied into implementation docs. |

**Unification rule (all surfaces):** one semantic token set from `docs/design.md` §2.4 plus the DC-05 portal overrides; surfaces differ by **shell composition and density**, never by a separate palette, font pairing or icon family. Public = editorial and spacious; student/admin = functional and dense. Any deviation requires an explicit change to `docs/design.md` or `docs/design-changes.md`.

---

## 4. Visual grammar to preserve

These are observed structural patterns, not new requirements. Preserve them unless a source-of-truth document says otherwise.

- **Page shell.** Public pages: sticky `h-16 lg:h-18` header with centered nav and guest actions, mobile drawer; footer plus animated brand signature on PG-01–PG-05. Authentication: AUTH-01 split 6/6 artwork + form (PG-06/07), AUTH-02 centered panel without artwork (PG-08). Portals: persistent 248px charcoal sidebar + 64px light topbar; sidebar replaced by a modal drawer below 1024px; workspace padding 32/24/20px desktop/tablet/mobile; logout anchored at the bottom.
- **Hierarchy.** Public: eyebrow → Cormorant hero (96px desktop / 52px mobile) → H1 64/40 → H2 48/32 → Manrope lead/body. Portal: Manrope H1 32/28, H2 24/22, table 14, statistic 32; primary page action aligned right of the title block.
- **Cards.** Cream surfaces `#FFFCF7`, thin `#DED5C6` borders, 12px radius, 20px for specified feature panels; restrained hover. Homepage course discovery is an asymmetric 7/5 editorial layout without boxed card containers (DC-02); catalog and My Courses retain card grids.
- **Tables.** Header ≈48px, rows ≥56px, internal horizontal scrolling with `min-w-[680px…960px]` variants, sand header on cream body, restrained row hover, labeled actions, skeleton rows, empty/error states. PG-20 is explicitly read-only (no Actions column).
- **Forms.** Persistent labels, 48px inputs, 8px radius, meaningful control borders, accessible focus ring, inline error text, validation summary, preserved inputs on failure. Do not add fields not in the SRS.
- **Charts.** **None observed** anywhere. Admin overview uses statistic cards, progress bars and skeletons — not charts. Do not introduce charts (DC-05: "no new actions or charts" on PG-20).
- **Status display.** `role="status" aria-live="polite"` feedback regions; `role="progressbar"` with `aria-valuenow`; badges such as Active/Deactivated, Unread/Read, `(Proposed)`; loading skeletons, empty, no-results, error, retry and restricted states. Each must eventually reflect real server state — the exports simulate them with `setTimeout` and hardcoded values.
- **Mobile behavior.** Single-column stacking; drawer navigation; decorative rings and custom cursor/tilt disabled; table scroll hints; reduced-motion media queries; no bottom navigation; content-driven hero height on small screens.
- **Motion.** Only the homepage hero/signature may use continuous/decorative motion; `Pause Effects` and `Pause Brand Signature` controls exist and must remain accessible. Portals use subtle functional transitions only (DC-05).

---

## 5. Page patterns per surface and role, and reusable component map

### Surface/role patterns

| Surface | Pages | Pattern to reuse | Permission boundary |
|---|---|---|---|
| Public / Guest | PG-01–PG-05 | Editorial storytelling (hero, sections, CTAs) → utility header for catalog → detail with locked/gated resources → contact form. | Guest may view approved public pages and submit contact. Anonymous catalog access is **OQ-02** — unresolved, fail closed on protected data. "View Course" is not enrollment. Public pages must not expose admin functionality; the `Administrator Login (Proposed)` links are unapproved. |
| Authentication | PG-06, PG-07, PG-08 | AUTH-01 student split-artwork form; AUTH-02 centered administrator form. Email + password only, show/hide password convenience toggle. | Registration creates **Student** accounts only. Administrator is predefined; no role selection, social login, OTP, remember-me or password recovery (permission matrix §3.19). |
| Student | PG-09–PG-12 | Dashboard (welcome, progress summary, enrolled courses, Continue Learning) → enrolled-course cards → material navigation + reader + completion → personal profile. | Own profile, own enrollments and own progress only. No admin actions. Unenroll is a logical edit on own current enrollment (OQ-10). Material access eligibility is OQ-11 — fail closed. |
| Administrator | PG-13–PG-21 | Overview statistics → course management CRUD with delete guard → course form (add/edit) → materials management → student management + deactivation → read-only enrollment monitoring → contact messages with Mark as Read. | Admin-only. Course deletion only when no enrollments exist; no student deletion, no reactivation (OQ-07), no admin enrollment creation, no export/archive, no role grants, no report builder. |

### Reusable component map

Component IDs below are taken from the exports' comments/`data-component-id` attributes and `docs/design.md`. A shared visual component **never means shared permissions** — the same card, table row, modal, badge or form control may be rendered for different roles with entirely different actions, and each action must be authorized server-side.

| Component | Observed in | Reuse rule |
|---|---|---|
| `NAV-01` public sticky nav + mobile drawer | PG-01–PG-05 | Guest actions only; do not inject admin links. |
| `HERO-01` cinematic split hero; `HERO-02` editorial; `HERO-03` utility | PG-01, PG-02, PG-03/PG-05 | Use by page type; no new hero per page. |
| `AUTH-01` split artwork form; `AUTH-02` centered form | PG-06/07; PG-08 | Do not cross-use; no extra login methods. |
| `SHELL-S` / `SHELL-A`, sidebar, topbar, drawer | PG-09–12; PG-13–21 | Same geometry, role-specific nav; nav labels do not grant access. |
| `CARD-03` statistic; `CARD-04` material row; `CARD-05` quick link; `CARD-06` principle | PG-09/13, PG-11/17, PG-13, PG-02 | Statistics only from confirmed data; component shape does not authorize the link target. |
| Course card | PG-01, PG-03, PG-10 | Public preview, catalog, enrolled view are the same visual family with different data and actions. |
| `FORM-01` course form | PG-15, PG-16 | Reuse, but Add vs Edit permissions differ at the server. |
| `TABLE-01` data table + skeleton/empty/error | PG-14, PG-18, PG-20, PG-21 | Read-only and actionable tables share markup; row actions must be role-gated server-side. |
| `MODAL-01` confirmation/details dialog | PG-10, PG-14, PG-19, PG-21 | Cancel-first focus pattern; confirm only when the operation is authorized. |
| Progress bar / status badge | PG-09/10/11/17/18/21 | Values must come from approved calculations (many are pending OQ-14/OQ-17). |
| `AS-05` / `AS-08` imagery placeholders | PG-15/16 and course thumbnails | Replace with licensed local assets; placeholder approval is self-declared and **UNPROVEN**. |
| Feedback region (`role="status"`) | PG-04–PG-08, PG-13–PG-21 | One pattern for loading/pending/success/error/disconnected/restricted; never claim persisted success without a confirmed write. |

---

## 6. Known generated-content problems, not requirements

All entries are observations from opened files. "Not observed" means the check was performed and no instance was found; it is not a guarantee about future renders. No export was modified.

| Observed issue | Where | Instruction |
|---|---|---|
| Icon set matches Lucide (correct) but is loaded from unpinned `https://unpkg.com/lucide@latest`; inline SVG monogram also present. No Material Symbols, icon font or emoji observed. | All 42 files, script L135 and `<i data-lucide>` tags; monogram e.g. PG-01 D L245 | Keep Lucide as the only family, pin/localize the dependency, retain `stroke-width="1.75"`. Do not substitute other icon families. Pinning is **UNPROVEN**. |
| Dark-mode variants missing: `darkMode: 'class'` and full `dark-*` tokens declared, but **zero** `dark:` classes, no `data-theme`, no toggle and no persistence. "Dark" tokens are fixed sidebar/section colors. | All 42 files, L9 and L36–53 (e.g. PG-15 D L145/L150) | Implement the token switch as a real theme root; dark rendering and contrast are **UNPROVEN** and must be tested. Do not treat the sidebar as a theme switch. |
| Placeholder links: every navigation item is a named fragment; many targets do not exist in the file (`#home`, `#login`, `#register`, `#student-login`, `#admin-login`, `#course-*`). No bare `href="#"` or `javascript:void(0)` observed. | PG-01 D L244/262/266/394; PG-02–07; PG-09–21 nav links | Replace with real routes from `docs/sitemap.md` only when those routes exist. Do not invent destinations. |
| Fake live/sync/quota indicators: none observed (no "Live", "Syncing", "Storage 78%", "Online" as indicators). "Online" in PG-02 is prose; `active:scale` is a CSS state. | PG-02 L268/293; all files | Do not add live/sync/quota widgets. Simulated status text below is still not a requirement. |
| Fake operation states presented as real: "Authenticating…", "Saving…", "Changes saved.", "Course created and saved.", "Unenrolling…", "Status: Completed", "Completion saved for this learning unit.", "Message marked as read.", "Account deactivated." — all driven by `setTimeout`/local DOM changes, no API call. | PG-04 D L542–548; PG-06 D L306–312; PG-10 D L443–454; PG-11 D L485; PG-12 D L352–363; PG-15 D L482–485; PG-16 D L510–513; PG-19 D L459–538; PG-21 D L504 | Implement against real server responses only. Success must follow confirmed persistence; failure must preserve input and offer safe retry. All persistence is **UNPROVEN**. |
| Hardware/telemetry terms: none observed (no CPU/GPU/FPS/memory/WebGL/sensor/bandwidth/performance counters). `performance.now()` in PG-20 animates a counter; it is not a UI telemetry term. `prefers-reduced-motion` is an accessibility setting. | PG-20 D L556 / M L485; PG-13 D L533 | Do not surface hardware/perf metrics. Keep reduced-motion support. |
| Offline features: none observed. No `download` attribute, service worker or "offline"/"cached" claim. Closest text: unenrollment "revokes access to its protected PDF and text materials" (PG-10 D L373) and a PG-11 desktop PDF placeholder describing future policy. | PG-10 D L373; PG-11 D L359 (absent on mobile) | Do not implement offline mode or downloads. PDF viewing/download method remains OQ-13; fail closed. |
| Extra login methods: none observed. Email/password only; show/hide password is a convenience toggle. No Google/Facebook/SSO/biometric/remember-me/OTP/forgot-password. | PG-06 D L206–234; PG-07 D L206–248; PG-08 D L196–210 | Keep exactly one credential path per role. Do not add recovery/social/MFA. |
| Hardcoded currency: none observed. `$` occurrences are JS template literals such as `` `${e.clientX}px` ``; text says "without payment". | PG-01 D L728; PG-04 D L305 | No pricing or payment UI; payments are explicitly excluded. |
| Stale demo dates: five past dates (`14 Oct 2026`, `11 Oct 2026`, `02 Sep 2026`, `28 Aug 2026`, `19 Aug 2026`) relative to 4 Dec 2026, labelled "Enrollment Date (Proposed)". | PG-20 D L328/353/378/403/428; M L279/304/329/354/379 | Do not copy demo dates into data or fixtures. Date semantics are unapproved (OQ-17). |
| Invented workflows/statuses: public role preview (`Visitor / Eligible Student / Enrolled Student / Administrator`), `Administrator Login (Proposed)`, `Pending institutional specification`, `(Fictional)`, `Active/Deactivated`, `Active/Completed/Withdrawn (Proposed)`, `Unread/Read`, `Ready/Saving/Created/Failed`, `Not Found`, `No Materials`, `Upload interrupted`, `No matching results`, `Subject to approval`, plus component IDs `AS-05`, `AS-08`, `EDGE-55`, `FORM-01`, `TABLE-01`, `MODAL-01`. | PG-01–05 (proposed labels, role preview), PG-08–21 (state panels) | Treat as demo scaffolding. Only statuses in the SRS/business rules may exist. Remove state-preview controls from product UI. |
| Invented calculations/statistics: `42%`, `5 of 12`, `60%/33%/25%`, `3 of 5`, `8 of 8 fictional courses`; admin `12/148/312/134/7` with animated counters; `142` enrollments while only 5 rows exist; `65%` progress with a `w-2/3` (~66%) bar; `2 Unread` from 3 hardcoded messages; durations 4–10 weeks. | PG-03 D L317/641; PG-09 D L267–301; PG-10 D L268–326; PG-11 D L263–264; PG-13 D L315–399; PG-17 D L370–371; PG-20 D L279/553–556; PG-21 D L290 | No number is authoritative. Progress formula (OQ-14) and dashboard metrics (OQ-17) are open; display only confirmed, server-derived values. Internal inconsistencies prove these are fabricated. |
| Buttons/actions beyond a role's permissions or beyond real capability: public pages link a proposed administrator login; PG-04 public detail page offers an Administrator role-preview state; PG-14 shows `Delete` on rows with `data-has-enrollments="true"` then blocks it client-side; PG-15/16/17/19/21 submits mutate local state only; PG-19 deactivation and PG-21 Mark as Read change in-memory objects only. Good examples to keep: PG-16 has no delete control, PG-18 no create-student button, PG-20 no Actions column. | PG-01–05 footers; PG-04 D L309–315; PG-14 D L306/L328/L350 + L594–599; PG-15 D L507–539; PG-16 D L531–560; PG-17 D L457–460; PG-19 D L332/L391/L538–545; PG-21 D L511/L626 | Server-authorize every action; hide/disable only as UX, never as enforcement. Course deletion must be blocked server-side when enrollments exist (and fail closed when history is uncertain, OQ-03). Deletion is irreversible; no reactivation/undo. |
| External runtime dependencies: Tailwind CDN, Google Fonts CDN, Lucide CDN and remote Googleusercontent images in every file. | All 42 files, L5/L134/L135 and `<img src="https://lh3.googleusercontent.com/…">` | Replace with local, licensed, pinned dependencies and assets. Runtime availability is **UNPROVEN**. |

---

## 7. Variants

- **No alternative exported page versions were found.** No `_1`, `_2`, "Variant 1" or "Variant 2" files or in-content labels exist. `data-component-variant="primary/secondary/display/standard/with-icon"` and IDs such as `MODAL-01 wide variant` are **component** variants, not alternative screens.
- The only systematic variants are the two breakpoints per screen: `_desktop_1440px` and `_mobile_375px`.
- **Canonical version chosen: the desktop 1440px file for each of the 21 screens.** Reason: the desktop files consistently carry the fuller content; mobile files omit elements that the desktop files contain. Examples: PG-04/PG-05 `Retry`; PG-09 empty-state panel; PG-11 PDF-material area; PG-13 animated counters and skeleton markup (and label `Confirmed (Fictional)` vs `Confirmed`); PG-14 one course row; PG-15 one category and two thumbnails; PG-16 not-found detail and thumbnail; PG-17 `Upload Success` state and JS branch; PG-18 one student row; PG-19 editable-field note, status line and deactivation JS; PG-20 `Table State:` label and one skeleton row; PG-21 `Inbox State:` label. Mobile files remain canonical for responsive behavior only.
- **Requested revisions vs exports:** `docs/design-changes.md` DC-01–DC-06 describes later requested revisions (hero composition, asymmetric course discovery, five-step learning journey, brand signature, light portals, light admin login). The HTML class structure is consistent with DC-05/DC-06 (light workspaces/panels), but the final rendered result was never supplied. Whether DC-01–DC-04 were successfully generated is **UNPROVEN** — implementation must check against the exported files and follow `docs/design-changes.md` where they differ.

---

## 8. Screen register

Source folder names below are abbreviated; each row covers both `pg_XX_*_desktop_1440px/code.html` and `pg_XX_*_mobile_375px/code.html`. Headings and roles were read from the files, not inferred from folder names.

| Source folder | Main heading observed | Mapped sitemap page / route | Role | Notes |
|---|---|---|---|---|
| `pg_01_home_*` | `Knowledge takes new form.` | PG-01 Home `/` | Guest | Combined hero + platform intro + course discovery + 5-step journey + statement + CTA + footer + brand signature. Component reference HERO-01, CARD-06, CTA-01, FTR-01; state reference: pause controls, reduced motion. |
| `pg_02_about_us_*` | `About NEXORA` | PG-02 About Us `/about` | Guest | 7/5 editorial hero, 2×2 `CARD-06` principles, dark experience section, pending institutional specification callout. |
| `pg_03_course_catalog_*` | `Explore Courses` | PG-03 Course Catalog `/courses` | Guest | 8 fictional course cards, client-side search/category filter, `Showing 8 of 8 fictional demonstration courses`, no-results state. Entry-only; anonymous access OQ-02. |
| `pg_04_course_details_*` | `Spatial Poetics` | PG-04 Course Details `/courses/:id` | Guest (with demo role preview) | Combined detail + soft-sand enrollment panel + `Preview role state` select (Visitor/Eligible/Enrolled/Administrator) + gated PDF/Text resource cards. Admin option is demo-only. Mobile omits Retry. |
| `pg_05_contact_us_*` | `Contact NEXORA` | PG-05 Contact Us `/contact` | Guest | Institutional details + 4-field form + proposed-field labels + feedback. Supports PUB-05/CNT submission only. Mobile omits Retry. |
| `pg_06_student_login_*` | `Welcome Back` | PG-06 Student Login `/login` | Guest → Student | AUTH-01 split artwork; email/password + show/hide; simulated verification. Component reference AUTH-01. |
| `pg_07_student_registration_*` | `Create Your Account` | PG-07 Student Registration `/register` | Guest → Student | AUTH-01 split artwork; 3 fields; password rules explicitly pending. Creates Student only. |
| `pg_08_administrator_login_*` | `Administrator Access` | PG-08 Administrator Login `/admin/login` | Administrator | AUTH-02 centered light panel (DC-06), no artwork, predefined accounts notice. No registration/recovery. |
| `pg_09_student_dashboard_*` | `Dashboard` (topbar); `Welcome back, Clara` panel | PG-09 Student Dashboard `/student/dashboard` | Student | Combined welcome + progress summary (42%, 5/12) + Continue Learning + enrolled courses; SHELL-S/drawer; `role="progressbar"`. Mobile omits empty state. |
| `pg_10_my_courses_*` | `My Courses` | PG-10 My Courses `/student/courses` | Student | Enrolled-course cards, 60/33/25% progress, Unenroll + confirm modal. Mobile omits retention-policy sentence. |
| `pg_11_course_learning_*` | `Spatial Poetics` (topbar `Course Learning`) | PG-11 Course Learning `/student/courses/:id/learn` | Student | Material navigation + reader (`IV. Silence & Acoustic Restraint`) + completion + desktop-only PDF placeholder; `3 of 5 materials`, 60%. Mobile buttons inert and PDF area absent. |
| `pg_12_student_profile_*` | `My Profile` (topbar `Profile`) | PG-12 Student Profile `/student/profile` | Student | Initials avatar + personal-information form; email editability pending; simulated save. Mobile does not update displayed name/initials. |
| `pg_13_admin_dashboard_*` | `Platform Overview` (topbar `Administration`) | PG-13 Admin Dashboard `/admin/dashboard` | Administrator | Combined welcome geometry + 5 statistic cards (12/148/312/134/7) + quick actions + state-preview panel. SHELL-A. |
| `pg_14_course_management_*` | `Manage Courses` (topbar `Course Management`) | PG-14 Course Management `/admin/courses` | Administrator | Table + skeleton/empty/error + state-preview + delete modal; `Delete` shown on enrolled rows then blocked client-side. Desktop 4 rows vs mobile 3. |
| `pg_15_add_course_*` | `Create New Course` | PG-15 Add Course `/admin/courses/new` | Administrator | Shared `FORM-01` + thumbnail selector + 16:9 preview + state feedback. Mobile omits a category and two thumbnails. |
| `pg_16_edit_course_*` | `Edit Course` (secondary `Spatial Poetics`) | PG-16 Edit Course `/admin/courses/:id/edit` | Administrator | Same form + not-found panel + materials access panel; deliberately no delete control. |
| `pg_17_learning_material_management_*` | `Manage Learning Materials` (secondary `Spatial Poetics`) | PG-17 Learning Materials `/admin/courses/:id/materials` | Administrator | Combined material rows, PDF upload with 65% progress, text editor, state-preview; deletion intentionally absent pending retention rules. Mobile omits Upload Success state. |
| `pg_18_student_management_*` | `Manage Students` | PG-18 Student Management `/admin/students` | Administrator | Search + table + `Active/Deactivated` labels + skeleton states; no create-student control. Mobile omits one student row. |
| `pg_19_edit_student_*` | `Edit Student` (secondary `Clara Vance`) | PG-19 Edit Student `/admin/students/:id/edit` | Administrator | Information form + account-management panel + `Deactivate Account` modal. No delete, no reactivation. Mobile omits field note/status line and JS updates. |
| `pg_20_enrollment_monitoring_*` | `Enrollment Monitoring` | PG-20 Enrollment Monitoring `/admin/enrollments` | Administrator | Read-only table (`142` counter vs 5 rows), proposed lifecycle statuses, stale demo dates, state-preview. No Actions column. |
| `pg_21_contact_messages_*` | `Contact Messages` | PG-21 Contact Messages `/admin/messages` | Administrator | Message table + detail modal + `Mark as Read` + unread badge (`2 Unread`); no delete/reply/export. Mobile omits `Inbox State:` label. |

---

## 9. Per-screen acceptance checklist

Each item is an acceptance check for the **implementation**, not a claim that the export passes it.

| Screen | Checks |
|---|---|
| PG-01 Home | [ ] H1 is real text "Knowledge takes new form." with italic final phrase; [ ] hero ≈ one viewport, no clipping; [ ] course discovery is asymmetric 7/5 with editorial numbers, not three equal boxes; [ ] learning journey has five vertical numbered steps in the exact order; [ ] brand signature is below footer, loops, pauses, respects reduced motion; [ ] no horizontal overflow at 320px; [ ] no admin link presented as active. |
| PG-02 About Us | [ ] 7/5 hero and 2×2 principle cards; [ ] pending institutional text is not rendered as approved data; [ ] no extra CTA or section; [ ] contact/admin links resolve or are removed. |
| PG-03 Catalog | [ ] Search/category filter operate on approved catalog data only; [ ] anonymous access follows OQ-02 decision (deny until resolved); [ ] "8 of 8 fictional" replaced by real count; [ ] each View Course goes to a real route; [ ] loading/empty/no-results states are real. |
| PG-04 Details | [ ] Role-preview control removed from product UI; [ ] enrollment CTA reflects actual authentication/enrollment state; [ ] PDF/Text stay gated pending OQ-11/OQ-13; [ ] no invented instructor/monograph/essay counts; [ ] Retry behavior identical desktop/mobile. |
| PG-05 Contact | [ ] Four fields match the approved contact schema (OQ-16); [ ] submission is persisted server-side before success text; [ ] "proposed" field labels removed or approved; [ ] no email delivery claimed. |
| PG-06 Student Login | [ ] Only email/password; [ ] real server verification with safe errors; [ ] no SSO/social/recovery; [ ] show/hide password accessible; [ ] redirect follows approved post-login policy. |
| PG-07 Registration | [ ] Student-only account creation; [ ] approved password complexity applied (currently pending); [ ] no role-selection control; [ ] post-registration destination uses the approved policy. |
| PG-08 Admin Login | [ ] Centered AUTH-02 light panel, no artwork; [ ] predefined admin accounts only; [ ] real verification; [ ] no registration/recovery; [ ] mobile composition centered and readable. |
| PG-09 Student Dashboard | [ ] Only own data; [ ] all four numbers come from approved calculations; [ ] progress bars have numeric labels and boundaries; [ ] mobile has parity with desktop states; [ ] no admin data. |
| PG-10 My Courses | [ ] Only own enrollments; [ ] unenroll is a server-side logical edit; [ ] confirmation explains protected-material revocation; [ ] no undo/reactivation; [ ] empty state works on both breakpoints. |
| PG-11 Course Learning | [ ] Material access authorized per OQ-11 (deny until resolved); [ ] "Mark as Complete" persists and cannot inflate progress; [ ] no undo; [ ] reader measure/line height preserved; [ ] no invented PDF policy or download; [ ] mobile controls are functional. |
| PG-12 Student Profile | [ ] Own profile only; [ ] editable fields match approved allowlist (OQ-06); [ ] role/credentials cannot be changed; [ ] success only after confirmed save; [ ] mobile updates displayed identity consistently. |
| PG-13 Admin Dashboard | [ ] Metrics match approved set (OQ-17); [ ] no "Fictional Placeholder"/"Pending Approval" badges in product UI; [ ] state-preview toggles removed; [ ] quick links respect role; [ ] no invented counts. |
| PG-14 Course Management | [ ] Delete blocked server-side when any enrollment or uncertain history exists; [ ] no delete control offered where it cannot succeed; [ ] row actions authorized; [ ] table scroll/empty/error states work; [ ] fictional notice removed. |
| PG-15 Add Course | [ ] Admin-only; [ ] real persistence before success; [ ] thumbnail/asset licensed and local (AS-05/08 placeholders replaced); [ ] category rules approved (OQ-05); [ ] mobile field parity. |
| PG-16 Edit Course | [ ] Admin-only; [ ] save persists; [ ] no delete control; [ ] not-found state real; [ ] materials panel links to a route that exists. |
| PG-17 Materials | [ ] Admin-only; [ ] real PDF validation (type, emptiness, size pending OQ-22) and upload; [ ] 65% progress replaced by real progress; [ ] text save persists; [ ] no deletion until retention rules approved; [ ] mobile state parity. |
| PG-18 Student Management | [ ] Admin-only; [ ] search authorized; [ ] no create-student control; [ ] status labels backed by data; [ ] no password representation exposed; [ ] mobile row parity. |
| PG-19 Edit Student | [ ] Admin-only; [ ] only approved fields editable; [ ] deactivation persists and applies fail-closed session rules (OQ-07/09); [ ] no delete/reactivation; [ ] mobile matches desktop behavior. |
| PG-20 Enrollment Monitoring | [ ] Read-only — no Actions column, Edit, Delete or Export; [ ] `142` and all dates replaced by real data; [ ] proposed status labels resolved or removed; [ ] no report builder. |
| PG-21 Contact Messages | [ ] Admin-only; [ ] Mark as Read persists; [ ] no mark-unread/delete/reply/export; [ ] unread badge computed from real records; [ ] sender/subject fields match approved schema. |

Global checks: every screen must be checked against the permission matrix at the server, contain no placeholder links in the shipped product, use the unified token set, and render correctly at 320/375/640/768/1024/1440px with keyboard access, 200% zoom and reduced motion.

---

## 10. Source-of-truth order

When sources conflict, resolve in this order:

1. **SRS and confirmed requirements** (`docs/srs.md`, plus approvals recorded in `docs/agreement.md` / `docs/scope.md`).
2. **Role & permission matrix** (`docs/role-permission-matrix.md`) and **business rules** (`docs/business-rules.md`; currently empty — treat rules in `docs/discovery.md` and the SRS as governing until it is filled).
3. **Sitemap** (`docs/sitemap.md`) and **design blueprint** (`docs/design.md`, with `docs/design-changes.md` overriding where it explicitly states a revision).
4. **This guide** (`docs/stitch-visual-handoff.md`) — interpretation only.
5. **Stitch HTML and screenshots** — visual reference only, lowest authority.

A generated export never overrides an open question: unresolved items default to denial / no implementation.

---

## 11. What is deliberately not decided here

- **No architecture decision:** framework, frontend/backend split, language, database, hosting, 3D engine, animation library, authentication library or deployment model are not selected. `docs/architecture.md` remains empty.
- **No permission decision:** this guide does not grant or expand any role; it only maps visual patterns. All server enforcement remains governed by the matrix.
- **No business-rule decision:** anonymous catalog access (OQ-02), credential/session/account rules (OQ-03, 06–09, 13–14), enrollment retention (OQ-10), material access/PDF method and size (OQ-11–13, 22), progress formula and Continue Learning (OQ-14), admin metric set (OQ-17), export/archive (OQ-18), contact fields (OQ-16), thumbnail/category rules (OQ-04/05) and all other open questions stay open.
- **No data authority:** every number, date, name, status, course, message and file in the exports is demonstration content. None is approved data.
- **No claim of rendered visual QA:** no screenshots exist; contrast, animation, layout and responsive rendering are **UNPROVEN** until tested in a browser.
- **No claim that DC-01–DC-06 were successfully generated:** the requested revisions are known; their rendered result is **UNPROVEN**.
- **No asset/licensing decision:** local font licensing, image licensing, logo finalization and replacement of remote images are out of scope.
- **No implementation code:** exports were not modified, and no component library, source files, routes or API were created here.
