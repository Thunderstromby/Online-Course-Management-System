# AGENTS.md — NEXORA (Online Course Management System)

This file is the working contract for every agent on this repository. Read it before acting.
All authority comes from the documentation in `docs/`. When this file and a source document
disagree, the source document wins and this file must be corrected.

---

## CRITICAL — Architecture is locked

The technology architecture was approved by the Project Owner on 4 December 2026 and is
recorded in `docs/architecture.md` under **Architecture Approval Record**:

> TECHNOLOGY ARCHITECTURE: APPROVED AND LOCKED
> BUSINESS RULES: PENDING APPROVAL
> IMPLEMENTATION: NOT STARTED

- **Never change the framework, backend, database, authentication architecture or deployment
  architecture without explicit human approval.**
- No technology substitution and no new mandatory dependency may be introduced without
  explicit approval (`docs/architecture.md`, approval statement).
- Architecture approval does **not** approve unresolved business rules, new features, proposed
  performance targets or capacity assumptions (`docs/architecture.md` §22).
- Unresolved permissions and business rules default to **deny / do not implement**
  (`docs/role-permission-matrix.md` §2, §6; `docs/database.md` §11;
  `docs/implementation-plan.md` §5 gates G1–G9).

### Architecture Change Request (ACR)

If an architectural problem is discovered, **stop work**. Do not silently change the system.
Create `docs/architecture-change-request.md` containing:

1. The observed problem and evidence (file/section references).
2. The locked architecture clause it affects.
3. Impact on stack, data, security, cost and timeline.
4. Options with trade-offs and a recommendation.
5. The explicit human approval required before any change.

Then report the blocker and wait. Business-rule decisions require a separate approval record;
they are not resolved by an ACR or by implementation convenience.

---

## 1. Project purpose

NEXORA — Online Course Management System (OCMS). A university semester project and
professional portfolio application for one institution:

- Public website: Home, About, Course Catalog, Course Details, Contact (PG-01–PG-05).
- Student portal: login, registration, dashboard, My Courses, Course Learning, profile
  (PG-06/07, PG-09–PG-12).
- Administrator portal: login, dashboard, course management, materials, students, enrollments,
  messages (PG-08, PG-13–PG-21).
- Exactly **21 designed screens**. No new product pages or features.

Constraints: local-only deployment, **$0 mandatory recurring cost**, two-day development
window, no paid services, no external runtime CDNs, no separate SPA or API server.

## 2. Approved architecture

- Server-rendered **modular monolith** with progressive JavaScript enhancement.
- One application, one SQLite database, same-origin requests, local persistent storage.
- All business rules, security, validation and persistence live on the backend.
- No microservices, no separate SPA, no GraphQL, no public developer API, no cloud storage,
  no hosted auth, no background worker, no Redis.
- Deployment: `http://127.0.0.1:8000` via `php artisan serve --host=127.0.0.1`; the local
  server must not be exposed to the public internet.

## 3. Technology stack (locked)

| Layer | Selected |
|---|---|
| Language / framework | PHP 8.4, Laravel 13.x, Composer 2.x |
| Frontend | Blade templates, Tailwind CSS 4.x, Vite, native JavaScript ES modules |
| Database / ORM | SQLite (`database/database.sqlite`), Eloquent, migrations |
| Authentication | Laravel native session guard, file session driver, bcrypt |
| Authorization | Middleware + Policies + Gates |
| API | Same-origin REST-style web routes; JSON where useful |
| Storage | Local filesystem: private materials, public thumbnails, `public/assets/` |
| Cache / queue | File cache, synchronous queue, no worker |
| Motion / 3D | CSS + Web Animations API + Intersection Observer; Three.js + GLB (homepage only) |
| Icons / fonts | Lucide (local, pinned); Cormorant Garamond + Manrope (local WOFF2) |
| Testing / formatting | PHPUnit (Laravel feature tests), Laravel Pint, local Git checks |

**Explicitly avoided** (`docs/architecture.md` §12): Redux, React Hook Form, Axios, TanStack
Query, Chart.js/Recharts, GSAP, Lenis, React Three Fiber, shadcn/ui, Bootstrap, Filament,
Docker, Redis; also Clerk/Firebase/Auth0/Supabase Auth, hosted search, SMTP/email services,
payment gateways, runtime Tailwind CDN and Google Fonts/unpkg CDNs. PDF.js is a **conditional
fallback only** if the approved PDF viewing method requires it.

## 4. Folder structure

Approved Laravel standard conventions (`docs/architecture.md` §14). The application root is
the repository root; keep the existing top-level documentation/assets folders at the root.

```text
<repository root>/
├── app/
│   ├── Console/Commands/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/{Public,Auth,Student,Admin}/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Providers/
│   └── Services/{EnrollmentService,ProgressService,LearningMaterialService,CourseService,DashboardService}.php
├── bootstrap/
├── config/
├── database/{factories,migrations,seeders,database.sqlite}
├── public/{assets/{fonts,images,models,brand},index.php}
├── resources/
│   ├── css/{app,tokens,components,motion}.css
│   ├── js/{app.js,components,motion/{reveals,magnetic,counters,tilt,cursor}.js,
│   │        three/knowledge-sculpture.js,learning}
│   └── views/
│       ├── layouts/{public,auth,student,admin}.blade.php
│       ├── components/{public,portal,ui}/
│       └── {public,auth,student,admin}/
├── routes/{web.php,console.php}
├── storage/app/{private/materials,public/thumbnails}/, framework/, logs/
├── tests/{Feature,Unit}/
├── docs/            # requirements, design, architecture, plans
├── design/          # original Stitch exports — read-only, never modify
├── database/        # reference SQL/ERD material (read-only unless approved)
├── scripts/         # local verification scripts
├── .env.example     # placeholders only
├── .gitignore
├── composer.json / composer.lock
├── package.json / package-lock.json
├── vite.config.js
├── artisan
├── AGENTS.md
└── README.md
```

Lockfiles are committed. `.env`, the live SQLite database, logs, sessions, cached files and
private uploads are never committed.

## 5. Coding conventions

- Follow Laravel and PSR-12 style; run Laravel Pint (`vendor/bin/pint --test`) before commits.
- Keep controllers thin: validation in Form Requests, multi-record or transactional logic in
  focused service classes, authorization in Policies/Gates. No business logic in Blade.
- Use Eloquent relationships and eager loading; avoid N+1 queries. Do not add repository
  wrappers that merely duplicate Eloquent methods.
- Use explicit field allowlists and guarded models; never mass-assign client-supplied role,
  ownership, progress or identifier values.
- Native JavaScript ES modules only. No client framework or state-management library.
- Do not fabricate data, success states, counters or persistence. A write is successful only
  after the backend confirms it.

## 6. Naming conventions

- PHP classes `PascalCase` (singular model names: `Course`, `Enrollment`, `ContactMessage`).
- Methods/functions `camelCase`; constants and environment variables `UPPER_SNAKE_CASE`.
- Database tables `snake_case` plural; columns `snake_case`; migrations timestamp-prefixed and
  descriptive (`create_courses_table`).
- Routes: lowercase, hyphenated URL segments; route names `resource.action` (e.g.
  `admin.courses.create`).
- Blade views: `kebab-case.blade.php`; components referenced with dot notation
  (`components.ui.button`).
- CSS custom properties and utility names `kebab-case` with semantic tokens
  (`--color-surface`, `text-on-background`).
- Tests: `<FeatureName>Test.php`, classes `PascalCase`, methods `test_...` or descriptive
  `it_...`.
- Commit messages: `<type>: <short description>` (see §Git rules).

## 7. Component rules

- Four shared layouts only: `public`, `auth`, `student`, `admin`.
- Extract Stitch HTML into reusable Blade components; never duplicate markup or CSS per page.
- Add Course and Edit Course share one course form component with different actions/data.
- Reuse table, pagination, status badge, empty state, dialog, alert, progress bar, material
  navigation and reader components.
- **A shared visual component never means shared permissions.** Every action in a component
  must be separately authorized on the server for the current actor and resource.
- Decorative controls from Stitch (role previews, state-preview toggles, proposed admin links,
  fake save/upload buttons) are not requirements and must not ship.
- No new routes or pages beyond the 21-screen sitemap.

## 8. API rules

- Same-origin Laravel web routes with REST-style conventions; no separate API server, GraphQL
  or public developer API.
- Use `GET` for reads, `POST`/`PATCH`/`DELETE` for mutations with CSRF protection.
- Return JSON only for asynchronous frontend updates or where the SRS requires structured
  responses; server-rendered forms may redirect with validation messages.
- Validation lives in Form Requests; authorization is checked before data retrieval/mutation.
- Consistent status codes: 200, 201, 401, 403, 404, 409, 422, 429, 500. Safe error messages;
  never expose internal paths, credentials or stack details.
- Proposed route contracts are in `docs/architecture.md` §4.7 and §15 (use
  `/admin/courses/create`, not the sitemap's `/new`; confirm the final map at M0).
- No endpoints for excluded features (quizzes, payments, social login, password recovery,
  email, exports, audit UI, etc. — `docs/role-permission-matrix.md` §3.19).

## 9. Database rules

- SQLite file at `database/database.sqlite`; enable foreign keys on every connection outside
  transactions; configure a bounded `busy_timeout` (5000 ms proposed); WAL only after local
  testing.
- Use migrations for schema and Artisan seeders for disposable demo data. Keep short
  transactions and test concurrent enrollment/deletion behavior realistically.
- **Do not implement final migrations before business-rule/schema approval** (`docs/database.md`
  §1, §11; `docs/implementation-plan.md` gates). Only the approved contact slice may proceed
  after its explicit gate.
- Remove irrelevant default Laravel migrations for sessions, password resets, cache and jobs;
  retain the migration ledger.
- Enforce constraints in the database as well as application: unique normalized email, only
  `student`/`administrator` roles, valid foreign keys, at most one active enrollment per
  student/course, unique completion per enrollment/material, foreign-key restriction on
  courses with enrollment records.
- Never store an independently editable progress percentage. Progress is computed from
  persisted completion records using approved rules.
- Never commit the live database, WAL/SHM files, or demo uploads.

## 10. Authentication rules

- Laravel native session-based authentication only. File session driver; bcrypt hashing;
  regenerated session ID after login; logout invalidates the session.
- One `users` table, two dedicated login experiences: student and administrator. No role
  selection at runtime.
- Registration always assigns the Student role on the server. Administrator is predefined via
  a controlled setup command/seeder using locally supplied credentials — no committed usable
  default password.
- Rate-limit login attempts; check expected role and account eligibility on every protected
  request; fail closed for unresolved rules (deactivation, session invalidation).
- No hosted auth, JWT, Fortify feature set (password recovery/email verification), social
  login, OTP, MFA, "remember me" or password-change UI.

## 11. Design-system rules

- Single semantic token set from `docs/design.md` §2.4 plus the DC-05/DC-06 overrides in
  `docs/design-changes.md`: ivory/cream light workspaces, charcoal sidebar, centered light
  admin login, gold as accent only. Older dark-workspace instructions are superseded.
- Fonts: Cormorant Garamond for public expressive headings; Manrope for functional text,
  portals, forms, tables and statistics. Bundle local WOFF2 files; no runtime font CDN.
- Icons: Lucide rounded outline, 1.75px stroke, pinned/local; inline SVG only for the approved
  N monogram. No other icon family, icon fonts or emoji.
- One reusable brand marquee component below the footer on the five public pages, using the
  silver/chromium treatment from `docs/architecture.md` §5.4; pause control and reduced-motion
  fallback required.
- Bundle all assets locally. No runtime Tailwind CDN, Google Fonts CDN, unpkg `@latest`, or
  remote Googleusercontent images in shipped pages.
- Never introduce a generic blue-and-white theme, neon gradients, stock classroom photography,
  gamification or marketplace patterns.

## 12. Motion rules

- Native CSS transitions/animations, Web Animations API and Intersection Observer only.
- Follow the duration targets in `docs/architecture.md` §5.3 (public page 300 ms, portal
  150 ms, hero 1200 ms, heading 600 ms, card hover 250 ms, button 150 ms, modal 250 ms,
  progress 300 ms, counters 800 ms).
- Respect `prefers-reduced-motion`: static alternative, no continuous animation.
- Keep the accessible Pause/Play Effects control for continuous motion.
- Progressive View Transition API enhancement is optional; unsupported browsers use native
  navigation. No scroll hijacking or smooth-scroll library.

## 13. 3D rules

- Three.js with GLTFLoader and an optimized GLB scene; homepage only, at most one live canvas.
- Dynamic import on the homepage; never load Three.js on portal or other public pages.
- Pixel ratio capped at 1.5×; hero model target ≤2 MB; fallback threshold 30 FPS.
- Fallback order: full interactive → simplified materials/resolution → static poster (≤250 KB)
  → branded CSS placeholder. Mobile/coarse pointer and reduced motion default to the poster.
- Pause rendering when offscreen or when the tab is hidden.
- The sculpture is decorative and hidden from assistive technology. No hosted 3D service.

## 14. Accessibility rules

- Target WCAG 2.2 AA (design target, not certification): 4.5:1 normal text, 3:1 large text and
  meaningful controls.
- Keyboard access to all essential actions; visible 2px focus indicator with 3px offset;
  44×44px touch targets.
- Persistent form labels, associated error messages, `aria-live` status regions, semantic
  progress with numeric values, native `<dialog>` where suitable with focus management.
- Responsive down to 320px and readable at 200% zoom; no horizontal overflow.
- Reduced-motion handling and pause control for continuous animation; 3D hidden from AT.
- Testing: axe-core, Lighthouse, browser dev tools and manual keyboard testing. No paid
  accessibility service.

## 15. SEO rules

- Native Blade server-rendered metadata: unique `<title>` and meta description per page.
- Semantic HTML (`header`, `nav`, `main`, `section`, `footer`) and logical H1–H4 hierarchy.
- Descriptive alt text for meaningful images; decorative images use empty alt.
- Dynamic course metadata rendered server-side. Protected pages use `noindex`.
- No SEO package, analytics platform or external tracking requests.

## 16. Testing rules

- PHPUnit feature tests with a **separate disposable SQLite test database** and temporary
  storage; never mutate live demo data.
- Commands: `php artisan test --filter=<Class>` (F), `vendor/bin/pint --test` (L),
  `npm run build` (B), `php artisan test` for full runs.
- Required coverage: authentication, role separation, ownership/IDOR, deactivation, course
  create/update/eligible delete, enrollment (including duplicate/concurrent), PDF upload
  validation, protected material access, idempotent completion, contact validation/read-state,
  statistics from real records, persistence across restarts.
- Browser verification uses the real local app and persisted state; no fabricated success.
  Manual checklist in `docs/architecture.md` §19.2.
- Test failures block commits. Do not mark a failed task as done.

## 17. Security rules

- Enforce this order for every protected request: authentication → account eligibility → role →
  resource ownership/permission → input validation → authorized operation → permitted response.
  Any failure terminates the request before the protected operation.
- Use Eloquent/parameterized queries (SQL injection), Blade escaping (XSS), Laravel CSRF,
  one-way bcrypt hashing, rate limiting, session regeneration, server-assigned roles,
  ownership checks, private filesystem + authorized routes for PDFs, explicit field allowlists.
- Protected PDFs live in `storage/app/private/materials/` and are served only through
  authorized routes with `Cache-Control: private, no-store`, `X-Content-Type-Options: nosniff`
  and correct content type. Never place them in a public directory or expose filesystem paths.
- Validate file type, content, structure and size; random storage names; no executable content;
  compensate staged files on failure. Upload limits are proposals pending approval.
- Keep error messages safe and logs private. Never log passwords, session identifiers, PDF
  content or sensitive message contents. No audit dashboard or audit data exposure without
  approval.
- Do not expose the local development server publicly; secure cookies are required for any
  future HTTPS deployment.

## 18. Git rules

- Default branch `main`; remote `origin` as configured. Commit and push after every completed
  step. If no remote is authorized, record `PUSH BLOCKED` and keep the local commit.
- Commit format: `<type>: <short description>` where type is one of
  `feat, fix, docs, chore, perf, test, refactor`. No vague messages such as "update", "changes"
  or "final".
- Never commit secrets, `.env`, live database, logs, sessions, private uploads or generated
  cache. Stage only reviewed files.
- Use task branches `task/<ID>` for bounded tasks from `docs/implementation-plan.md`; integrate
  in dependency order; rerun checks after merges.
- Track evidence, commit hash and exceptions in `docs/implementation-status.md` once that file
  exists.
- Commit both dependency lockfiles (`composer.lock`, `package-lock.json`).

---

## Section 2a — Folder structure rules

1. Use Laravel's standard directory layout from `docs/architecture.md` §14; do not invent an
   elaborate custom structure.
2. The application root is the repository root. Existing `docs/`, `design/`, `database/`,
   `tests/` and `scripts/` stay at the root; do not delete or repurpose them.
3. `design/` is a read-only reference. Never edit, regenerate or reformat Stitch exports.
4. `database/` holds reference SQL/ERD material; the live application database is
   `database/database.sqlite` and is never committed.
5. Static assets go in `public/assets/{fonts,images,models,brand}`; private PDF materials in
   `storage/app/private/materials/`; thumbnails in `storage/app/public/thumbnails/`.
6. No separate SPA or API project. `frontend/` and `backend/` are not used for a second
   application; any change to that boundary requires an ACR.
7. Source files are created only when their task is unblocked by the implementation-plan gates.

## Section 21a — Security hardening: architecture boundary

- Locked stack and boundaries are non-negotiable. No substitution of framework, backend,
  database, auth or deployment; no new mandatory dependency; no second application.
- Use an Architecture Change Request (above) for any architectural problem. Stop work first.
- Unresolved business rules default to denial; do not implement them by inference from Stitch
  HTML or prompt documents.

## Section 21b — Security hardening: input and data

- Validate every request with a Form Request; allowlist fields; reject injected roles, IDs,
  ownership values and progress values.
- Authorize before retrieval or mutation, including direct file requests; recheck ownership and
  deletion eligibility at the point of mutation.
- Parameterized queries only; escaped output; CSRF on all mutations; rate-limited authentication.
- Temporary test storage and disposable databases only. No live data in tests.

## Section 22a — Security hardening: secrets and configuration

- `.env` is generated locally from `.env.example`; `APP_KEY` is generated with
  `php artisan key:generate` and never committed.
- Approved local values (`docs/architecture.md` §7.4): `APP_NAME=NEXORA`, `APP_ENV=local`,
  `APP_DEBUG=false`, `APP_URL=http://127.0.0.1:8000`, `DB_CONNECTION=sqlite`,
  `DB_FOREIGN_KEYS=true`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`,
  `FILESYSTEM_DISK=local`.
- `database/database.sqlite`, logs, sessions, cache and private uploads are excluded by
  `.gitignore` and verified with `git check-ignore`.
- No usable default credentials or sentinel logins in committed seeders; credentials are
  supplied locally by the owner.
- HTTP-only and SameSite cookies; secure cookies for any future HTTPS deployment.

## Section 18a — UX and state patterns

- Preserve sitemap section order for all 21 screens; modal overlays for confirmations and
  message details instead of new pages.
- Implement every operational state: loading, pending, empty, no results, error with safe
  retry, disconnected, restricted, disabled and confirmed success.
- Never claim saved, enrolled, complete, read or uploaded until the backend confirms it.
  Failed writes preserve safe input and do not modify unrelated records.
- Admin statistics come from real persistent records; no demo counters, "Fictional" badges or
  state-preview controls in the product UI.

## Section 19a — Motion and visual patterns

- Visual complexity decreases from public discovery to functional portals: ivory/cream light
  workspaces, charcoal navigation, restrained gold accents and editorial public pages.
- Use the approved durations (§12), subtle functional transitions in portals, and no decorative
  motion or live 3D outside the homepage.
- Reduced motion and the pause control are mandatory; continuous motion must never trap or
  distract the user.
- Keep one semantic token set; do not maintain conflicting old-dark and new-light styles.

## Section 26d — Anti-generic design rules

- Do not replace NEXORA's "Art of Learning" identity with generic SaaS styling: no blue-white
  admin template, neon gradients, stock smiling-student photography, cartoons, mascots,
  gamification, marketplace cards or unrelated icon families.
- No Filament/AdminLTE/shadcn/Bootstrap dashboard template; no complete third-party template.
- Do not add sections, pages, CTAs or "helpful" features not in the SRS/sitemap. Do not invent
  testimonials, counts, dates, statuses, prices or workflows.
- Keep editorial hierarchy, generous whitespace, cinematic imagery and restrained metallic
  detail; visual polish never overrides authorization, accessibility or correctness.

## Section 3b / 27a — Commit rules

- After every completed step: run the applicable checks (Pint, tests, build), review the diff,
  then commit and push. Do not batch unrelated steps into one commit.
- Use `git commit -m "<type>: <short description>"` with an allowed type from §18.
- Push with `git push -u origin HEAD` on a task branch, or `git push` on `main` when already
  tracking. If push fails or no remote is authorized, report the exact error and record
  `PUSH BLOCKED`; never force-push or invent a workaround.
- A step is incomplete until its checks pass, its diff is reviewed and its commit is recorded.
