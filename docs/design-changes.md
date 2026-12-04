# NEXORA — UI Design Changes & Implementation Handoff

**Suggested location:** `docs/design-changes.md`  
**Date:** 2026-12-04  
**Status:** Latest requested design revisions; final rendered screens not fully verified.  
**Applies to:** All 21 existing NEXORA screens generated in Google Stitch.

## 1. Instructions for the implementation model

Read this document alongside `design.md` (Master Design Blueprint), `sitemap.md`, `srs.md`, `template-check.md` and the exported Stitch designs. This document supersedes earlier visual specifications only where explicitly stated below. The SRS continues to govern functionality, permissions and business rules. Do not regenerate or redesign the application from the original prompts without applying these changes.

Use the latest Stitch output as the visual reference, subject to the revisions below. If the export still contains outdated styling, correct it during implementation. Do not infer that a requested revision has been successfully generated merely because a refinement prompt was issued.

## 2. Change summary

| ID | Affected screens | Previous design | Revised design |
|---|---|---|---|
| DC-01 | PG-01 Home | Oversized generated hero and incorrectly composed sculpture | Balanced one-viewport split hero with recognizable Knowledge Sculpture |
| DC-02 | PG-01 Home | Three identical boxed course cards | Asymmetric editorial course discovery layout |
| DC-03 | PG-01 Home | Horizontal five-icon learning workflow | Two-column editorial layout with five numbered vertical steps |
| DC-04 | PG-01 Home | Footer ends the page | Animated NEXORA typography strip directly below footer |
| DC-05 | PG-09–PG-21 | Predominantly dark student/admin workspaces | Warm ivory workspaces with charcoal navigation and restrained gold accents |
| DC-06 | PG-08 Administrator Login | Dark centered login | Warm ivory centered login with cream form panel |

PG-02–PG-07 retain their existing Stitch appearance. PG-01 retains its existing appearance except for the explicitly requested refinements. PG-08 was initially protected by the global restyling prompt, then separately targeted for light-theme conversion.

## 3. Homepage revisions (PG-01)

### DC-01 — Correct cinematic hero

- Keep existing sticky navbar and 50/50 desktop hero composition.
- Desktop hero height: approximately one viewport, `calc(100svh - 72px)`. Do not stretch the hero across multiple viewport heights. Allow content to fit without clipping at narrow or short viewports.
- Vertically center the ivory text column. Remove excessive empty space.
- Headline: “Knowledge takes new form.”, Cormorant Garamond, 96px desktop, three balanced lines; final phrase italic per original blueprint.
- Preserve supporting copy, Explore Courses and About NEXORA CTAs immediately below it.
- Right charcoal panel: show a complete, centered open sculptural book, two orbital glass/metal rings and one floating prism. Use brushed charcoal metal, translucent optical glass and muted gold edges. No elongated pillar or distorted/cropped artwork.
- Only this hero may have live 3D. Preserve original scene performance budgets, pointer limits, reduced-motion behavior and static fallbacks. Use a static cinematic render if interactive 3D cannot be supported.
- Mobile: text and actions first, square artwork second, content-driven height; tablet uses stacked composition per blueprint.

### DC-02 — Replace course discovery card grid

The cosmetic refinement was insufficient: the user reported that the section still looked the same. The latest structural refinement replaces the original three equal boxed cards on the homepage only.

- Preserve the section purpose, heading “Discover your next course.”, Explore All Courses link and three course previews.
- Desktop: 12-column asymmetric editorial grid. One large featured course occupies seven columns on the left; two smaller horizontal course previews stack in five columns on the right.
- Remove enclosed card backgrounds, repetitive borders and rounded card containers in this section.
- Place course information directly on warm ivory; use fine architectural rules to separate items.
- Use editorial numbers 01, 02, 03; expressive Cormorant Garamond course titles; restrained Manrope category, instructor and duration metadata; understated View Course arrow links.
- Use distinct, believable subject-specific cinematic educational imagery, intentional cropping and warm-neutral grading rather than repetitive abstract sculptures.
- Subtle image-scale hover only; no exaggerated tilt.
- Tablet/mobile: adapt into readable stacked layouts preserving course order and accessible actions. Exact intermediate breakpoint composition was not separately specified.
- This override applies only to homepage Course Discovery. The Course Catalog and enrolled-course grids retain their existing structural patterns.

### DC-03 — Replace learning experience workflow

Remove the horizontal five-icon feature row. Replace it with an asymmetric two-column editorial section.

- Keep the section in its existing sitemap position, after Course Discovery and before Cinematic Statement. Retain the soft sand background from the blueprint.
- Left five columns: eyebrow “THE LEARNING JOURNEY”, 64px desktop Cormorant Garamond heading “Learning, at your own pace.”, short supporting paragraph, one restrained educational sculpture artwork.
- Right seven columns: five vertically stacked steps with oversized bronze serif numbers, titles, concise descriptions and fine horizontal dividers.
- Exact step sequence:
  1. Browse courses
  2. Enroll instantly
  3. Access learning materials (PDF and text)
  4. Track your progress
  5. Continue learning
- No icon boxes, feature cards or horizontal connector lines. Use progressive scroll reveals within existing motion limits.
- Bronze is decorative; ensure meaningful numbers/text have accessible contrast using the approved accessible accent token if needed.
- Stack naturally on mobile; maintain all five steps and avoid excessive whitespace.
- Do not imply that Continue Learning resumes the exact reading position: its selection rule remains pending in the SRS.

### DC-04 — Animated brand signature below footer

This is an explicitly requested new decorative section, not a new page or business feature.

- Place directly below the existing homepage footer, as the final visual element of PG-01. Do not replace the footer.
- Full-width charcoal background `#191917`.
- Repeating uppercase `NEXORA` wordmark in Manrope 700, generous letter spacing; approximately 140px desktop and 64px mobile.
- Alternate solid muted-gold lettering and thin outlined lettering. Use generous horizontal spacing and natural clipping at viewport edges.
- Seamless right-to-left marquee, slow 35-second linear loop. Prevent horizontal page overflow.
- No promotional copy, unrelated icons or CTA buttons. An accessible Pause/Play Effects control is required for continuous motion and is an exception to the no-buttons decorative rule.
- Respect `prefers-reduced-motion`: show a static version. Keep repeated decorative lettering hidden from assistive technology or expose a single meaningful brand label.
- Do not automatically add the strip to every other page: the request was made in the homepage refinement context.

### Revised homepage order

1. Navbar
2. Cinematic Hero
3. Platform Introduction
4. Course Discovery (revised)
5. Learning Experience (revised)
6. Cinematic Statement
7. Final CTA
8. Footer
9. Animated NEXORA Brand Signature (new decorative section)

All other homepage sections remain unchanged.

## 4. Light portal theme (DC-05)

Apply to every desktop, tablet and mobile variant of PG-09 through PG-21. Replace the original dark workspace theme, not the layout or application behavior. The target is a warm contemporary academic workspace that visually belongs to the same brand as the public website.

### Exact theme tokens

| Token | Hex |
|---|---|
| Main workspace / topbar background | `#F4EFE6` |
| Cards, form panels and table surfaces | `#FFFCF7` |
| Secondary surfaces / table header | `#DED5C6` |
| Sidebar background | `#191917` |
| Sidebar alternate surface | `#292927` |
| Primary workspace text | `#191917` |
| Secondary workspace text | `#625C52` |
| Sidebar primary text | `#F4EFE6` |
| Sidebar muted text | `#BDB8AE` |
| Brand gold / dark navigation accent | `#BDA477` |
| Accessible light accent / focus | `#70552F` |
| Decorative bronze | `#8C7354` |
| Decorative borders | `#DED5C6` |
| Control borders | `#857C6D` |
| Primary button background | `#191917` |
| Primary button text | `#F4EFE6` |
| Primary hover (existing light token) | `#363630` |
| Success | `#286348` |
| Warning | `#785009` |
| Error | `#A52F35` |
| Information | `#345C86` |
| Disabled surface (existing light token) | `#E7E0D5` |
| Disabled text (existing light token) | `#625C52` |

Use the original dark semantic tokens where controls are on dark sidebar surfaces. Target color distribution: 70% light neutrals, 20% charcoal, 10% accent/supporting colors (visual target, not literal measurement). Gold must not be used for low-contrast small text on ivory. Ensure progress indicators have an accessible boundary and numeric label.

### Shared components

- **Sidebar:** keep 248px desktop width, existing role-specific links and active states, bottom logout, mobile drawer. Charcoal background, ivory text, muted gold active icons/indicator, subtle gold-tinted active surface, thin borders.
- **Topbar:** keep 64px height; ivory background, sand bottom border, charcoal title, muted metadata, existing identity controls.
- **Cards:** cream surfaces, thin sand borders, minimal shadows, charcoal statistics and headings. Keep existing dimensions/layouts and 12px card radius; 20px feature panel radius where specified.
- **Typography:** use Cormorant Garamond selectively for major page titles and welcome headings; Manrope for functional headings where appropriate, navigation, body, tables, forms, buttons, statistics and controls. Preserve original portal type scale unless a specific revision says otherwise. Avoid oversized editorial headings in dense admin workflows.
- **Buttons:** charcoal/ivory primary; transparent or ivory secondary with neutral border; 8px radius. Gold remains an accent, not a blanket primary-button fill. Destructive confirmation remains accessible red with white text.
- **Tables:** cream body, sand header, charcoal text, neutral separators, restrained row hover, labeled actions, semantic status indicators. Preserve 48px header, 56px minimum rows, internal scrolling and all existing columns.
- **Forms:** cream panels, ivory/cream fields, meaningful control borders, persistent labels, accessible focus, existing field order and validation. Keep 48px input heights and 8px radii.
- **Dialogs/feedback:** apply light theme tokens to panels and states, retain original dialog dimensions, focus management, scrim, conditional behavior and safe retry rules.
- **Learning reader:** quiet ivory reading surface, charcoal Manrope text, comfortable measure and spacing, restrained progress accents; preserve material navigation, authorized PDF/text access and completion controls.
- **Imagery/icons/motion:** retain Lucide rounded outline icons and existing cinematic thumbnails. No new live 3D or decorative motion in portals. Preserve subtle functional transitions, confirmed progress/counter updates and reduced-motion support.

### Screen-by-screen application

| Page | Required restyling; existing structure and functionality retained |
|---|---|
| PG-09 Student Dashboard | Ivory workspace, cream welcome/summary/course cards, charcoal headings and actions, subtle gold progress/geometry |
| PG-10 My Courses | Light enrolled-course cards, accessible progress, charcoal Continue Learning, red secondary Unenroll, light confirmation dialog |
| PG-11 Course Learning | Light material-navigation panel and quiet ivory reader, charcoal text, restrained progress, dark primary completion action |
| PG-12 Student Profile | Cream information panel, light fields, initials avatar, charcoal Save Changes |
| PG-13 Admin Dashboard | Ivory workspace and cream statistics/action cards; charcoal primary Add Course, restrained gold icons, actual metrics only |
| PG-14 Course Management | Light table and delete dialog, charcoal Add Course, semantic destructive feedback |
| PG-15 Add Course | Cream shared course form and thumbnail panel, charcoal Create Course |
| PG-16 Edit Course | Same light form as Add Course, charcoal Save Changes and consistent materials-access panel |
| PG-17 Learning Material Management | Cream document, PDF-upload and text-editor panels, charcoal save/upload actions |
| PG-18 Student Management | Light search and table, accessible initials and account status labels |
| PG-19 Edit Student | Light information and separate account-management panels; semantic error styling and light confirmation dialog |
| PG-20 Enrollment Monitoring | Cream read-only table and statistic card; no new actions or charts |
| PG-21 Contact Messages | Light message table and details dialog; accessible read/unread labels and existing Mark as Read action |

## 5. Administrator Login (DC-06, PG-08)

The original PG-08 remained dark in the screenshot after PG-09–PG-21 were targeted. A subsequent refinement prompt explicitly requested conversion of both desktop and mobile PG-08. The revised render has not yet been independently verified.

- Keep AUTH-02 centered administrator-only login layout, not the student split-artwork layout.
- Page/header/footer background: `#F4EFE6`; panel: `#FFFCF7`; text: `#191917`; secondary text: `#625C52`; accent: `#BDA477`; decorative borders: `#DED5C6`; control borders: `#857C6D`; focus: `#70552F`; errors: `#A52F35`.
- Header: charcoal NEXORA logo, Administrator Portal label, Back to Home, thin sand bottom border.
- Centered geometric N monogram, Cormorant Garamond Administrator Access heading, authorized-personnel notice. Manrope for all functional text.
- Cream form panel, maximum 480px wide, 12px radius, thin border and subtle shadow. Account identifier and password fields retain existing approved credential format; 48px height, 8px radius.
- Full-width Access Dashboard button: charcoal background and ivory text.
- Remove predominantly dark backdrop and radial lighting. No large artwork or live 3D.
- Footer: muted copyright and thin sand top border.
- Preserve centered composition on mobile, readable spacing, validation, authentication loading, unauthorized/invalid credentials and connection failure feedback.
- No registration, password recovery, role selection or additional account functionality.

## 6. Unchanged requirements and scope boundaries

- Exactly 21 screens; no additional routes. The homepage marquee is decorative only.
- Existing navigation hierarchy, role separation, section order (except the explicit homepage addition), forms, data fields and business operations remain intact.
- Preserve public page colors and existing designs on PG-02–PG-07, plus unmodified portions of PG-01.
- Keep original brand identity, local font licensing, logo direction, Lucide 1.75px outline icons, responsive 12/8/4-column grid, spacing scale and component geometry except where revised above.
- Preserve accessibility target: WCAG 2.2 AA as a design target, 4.5:1 normal text contrast, 3:1 large text/meaningful controls, 2px focus ring with 3px offset, 44px touch targets, keyboard access, 200% zoom and reduced motion. No horizontal page overflow at 320px.
- Preserve loading, pending, empty, error, no-results, disconnected, restricted, disabled and confirmed-success states. Never invent persisted success, progress or metrics.
- Preserve server-side authorization, protected materials and student ownership. A UI export is not proof of functional backend or security implementation.
- No quizzes, assignments, examinations, grading, certificates, payments, video lessons, instructor portals, notifications, email delivery, password recovery, advanced analytics or other excluded features.
- Open business rules remain open: anonymous catalog access, completion unit and progress formula, Continue Learning destination, unenrollment/history retention, PDF viewing/download method and size limit, editable profile fields, deactivation behavior, dashboard metrics, contact fields/details, thumbnail method, category rules and post-registration authentication.
- No frontend framework or paid template is selected by these changes.

## 7. Implementation and verification checklist

- [ ] Compare current Stitch export against every revision above, including desktop and mobile variants.
- [ ] Correct homepage hero height and sculpture composition if still incorrect.
- [ ] Verify Course Discovery is asymmetric, not the earlier three equal cards.
- [ ] Verify Learning Experience uses five numbered vertical steps, not a horizontal icon row.
- [ ] Verify the marquee is below the homepage footer, loops seamlessly, pauses and respects reduced motion.
- [ ] Verify all 13 portal screens use light workspaces and charcoal role-specific navigation.
- [ ] Verify both PG-08 variants use the revised light centered login.
- [ ] Verify PG-02–PG-07 and unrelated homepage sections remain unchanged.
- [ ] Verify shared tokens/components are reused instead of maintaining conflicting old dark and new light workspace styles.
- [ ] Test contrast, keyboard focus, dialog behavior, responsive layouts and operational states.
- [ ] Confirm no new pages, fields, permissions or business features were introduced.

## 8. Evidence and limitations

The user stated that pages 1–8 generally looked good and requested a palette change for the remaining generated pages. The later PG-08 screenshot showed the old dark administrator login, prompting a separate correction. The user also rejected the initial cosmetic homepage refinement because its two sections still looked the same. The structural homepage revisions and global portal theme are the latest requested directions. Final Stitch exports and complete post-refinement screenshots were not supplied for verification, so this document records intended implementation changes, not a claim of completed visual QA. The exact mobile arrangement of the new asymmetric course section was left to responsive adaptation without changing content order or features.
