# NEXORA — UI verification record (prototype stage)

Each page is checked **twice, separately**:

1. **Visual pass** — compare the rendered page against the corresponding Stitch screen.
2. **Functional pass** — compare behavior, fields and actions against the SRS, role/permission
   matrix and business rules.

## Visual pass status

**NOT PERFORMED / UNPROVEN for all 21 screens.** The export package contains 42 HTML files and
no PNG/JPG/WebP screenshots (`docs/stitch-visual-handoff.md` §1). The HTML was inspected directly,
but no rendered screenshot exists to compare against a rendered Blade page. A visual pass requires
a browser and the original rendered Stitch screens. Do not mark any row visual-complete until that
comparison is actually performed.

## Functional pass status

Structural review only: views were authored from `docs/sitemap.md`, `docs/srs.md`,
`docs/role-permission-matrix.md`, `docs/design.md` and `docs/design-changes.md`. No runtime,
browser or functional test was executed because the locked stack is not yet installed in the
repository. Functional pass is therefore **structural / UNPROVEN at runtime**.

| Page | View | Visual pass | Functional pass (structural) |
|---|---|---|---|
| PG-01 | `public/home.blade.php` | UNPROVEN | Section order from sitemap; five learning steps in order; no invented counters. |
| PG-02 | `public/about.blade.php` | UNPROVEN | Informational sections only; no admin/public feature leakage. |
| PG-03 | `public/courses/index.blade.php` | UNPROVEN | GET search/filter form; loading/empty/no-results states; guest access unresolved (OQ-UI-03). |
| PG-04 | `public/courses/show.blade.php` | UNPROVEN | No protected material content; CTA is guest link or POST form; no fake enrollment state. |
| PG-05 | `public/contact.blade.php` | UNPROVEN | Four sitemap fields, persistent labels, no claimed persistence. |
| PG-06 | `auth/login.blade.php` | UNPROVEN | Email/password only; no social/OTP/recovery. |
| PG-07 | `auth/register.blade.php` | UNPROVEN | Student-only fields; no role selection. |
| PG-08 | `auth/admin-login.blade.php` | UNPROVEN | DC-06 centered light panel; no registration or recovery. |
| PG-09 | `student/dashboard.blade.php` | UNPROVEN | Own data only; progress unavailable until OQ-UI-01. |
| PG-10 | `student/courses.blade.php` | UNPROVEN | Own enrollments; unenroll modal Cancel-first; no undo. |
| PG-11 | `student/learning.blade.php` | UNPROVEN | No PDF embed/download; completion disabled unless confirmed; OQ-UI-05. |
| PG-12 | `student/profile.blade.php` | UNPROVEN | Name/email only; no role or credential fields; OQ-UI-06. |
| PG-13 | `admin/dashboard.blade.php` | UNPROVEN | Stat cards show unavailable, not fabricated values; OQ-UI-02. |
| PG-14 | `admin/courses/index.blade.php` | UNPROVEN | Delete gated by eligibility; no delete on enrolled rows; no export. |
| PG-15 | `admin/courses/create.blade.php` | UNPROVEN | Allowlisted fields only; no delete control. |
| PG-16 | `admin/courses/edit.blade.php` | UNPROVEN | Shared course form; no delete control; OQ-UI-06/08. |
| PG-17 | `admin/courses/materials.blade.php` | UNPROVEN | No unapproved upload limit, no delete, no download. |
| PG-18 | `admin/students/index.blade.php` | UNPROVEN | Read-only table; no create-student button; no password exposure. |
| PG-19 | `admin/students/edit.blade.php` | UNPROVEN | Admin-only deactivation modal; no delete/reactivation/role field. |
| PG-20 | `admin/enrollments/index.blade.php` | UNPROVEN | Read-only; no Actions column; no chart/export. |
| PG-21 | `admin/messages/index.blade.php` | UNPROVEN | Mark-as-read/view only; no delete/reply/export. |

## Checklist disposition

- Fixtures: `frontend/src/fixtures/*.php`, each beginning with `visual-only sample data`.
- Data access: `app/Support/PrototypeData/DataSource.php` holds the single fixture/real switch;
  components receive data from routes and do not import fixtures.
- Computed values: `DataSource::computedValue()` returns `null`; views render an unavailable
  placeholder and `docs/open-questions.md` records the open questions.
- Charts: none implemented. If introduced, each must state period, unit and source and be
  marked illustrative while fixtures are active (OQ-UI-08).
- Role guards: `app/Http/Middleware/PrototypeRoleGuard.php` is applied to student and admin
  routes. It is structural only; real server enforcement belongs to the feature milestones.
- Production audit: `scripts/check-production-fixtures.ps1` fails the release if fixture
  markers, sample names or placeholder currency appear in `public/build`.
