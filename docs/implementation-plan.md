NEXORA — Implementation Plan

## 5 December 2026 authorization update

The owner approved the contact input rules and first-slice implementation.
The contact-only migration and public submission can proceed independently.
Administrator retrieval remains closed pending authentication and authorization.
Other approvals and SRS/scope conflicts are recorded in `business-rules.md`;
resolve each affected contract before implementing the dependent task. The
gate table below is retained as historical planning context, not as a claim
that the contact decisions are still unapproved.
Path: docs/implementation-plan.md
Version: 1.0 | December 4, 2026
Status: Proposed execution plan; architecture locked; business rules and final schema pending approval.
Delivery: Two-day local academic demonstration, zero mandatory service fees.
1. Authority and execution constraints
Inputs: SRS v1.0 (sections 5–28 and appendix B), Technical Architecture v1.0 (especially §§4–7, 14–22 and signed approval record), Database Architecture v1.0 (§§2–12), Master Design Blueprint v1.0 (§§2–18), Section-Wise Sitemap v1.0 (PG-01–21). The architecture approval record controls technology; it does not approve business rules. The database document explicitly prohibits final migrations before approval. The actual SQL files, permission matrix, API specification and Stitch exports were not separately supplied; obtain them at M0. Do not treat their absence as permission to invent behavior.

Locked stack: Laravel 13, PHP 8.4, Blade, Tailwind CSS, Vite, native JavaScript ES modules, SQLite, Eloquent, native file-backed sessions, bcrypt, middleware/policies/gates, same-origin REST-style web routes, local private/public filesystem, file cache, synchronous operations, CSS/Web Animations API/Intersection Observer, Three.js, Lucide, PHPUnit, Pint and local Git checks. No separate SPA/API server, hosted auth, Redis, worker, CDN dependency or mandatory cloud deployment. PDF.js only if approved viewer fallback is necessary; no new mandatory dependencies without approval.

Use latest revised design from architecture §§5.4–5.5: ivory student/admin workspaces, cream panels, charcoal sidebar, centered light admin login, Cormorant Garamond/Manrope, shared smaller silver/chromium marquee below the footer on all five public pages. Older dark-workspace instructions are superseded. Use sitemap section order otherwise. Proposed routes follow architecture §15 (including /admin/courses/create, rather than sitemap /new); confirm final route map at M0. No extra product pages.
2. Execution protocol
Each task is one bounded agent session: inspect its inputs, implement only its component/page/operation, write focused tests, run checks, review diff, commit and push. All tasks start TODO; none are implemented by this document. Dependencies are completion gates, not suggestions. [P] means eligible for parallel work after dependencies; use isolated branches/worktrees, merge shared routes/layouts/migrations serially and rerun checks after merge. [S] means serialize. IDs remain stable. Paths are proposed Laravel paths; expand abbreviations below. Risk is delivery/security risk (H/M/L). MUST/SHOULD/COULD is delivery priority, not approval to remove scope.

Path shorthand: V=resources/views, C=app/Http/Controllers, R=app/Http/Requests, S=app/Services, T=tests/Feature, U=tests/Unit, M=app/Models, P=app/Policies. F(Class) means php artisan test --filter=Class; named tests are planned names, not existing files. B means npm run build; L means vendor/bin/pint --test (use platform equivalent). Every code task additionally runs applicable L/B and relevant regression tests before commit. Test DB/storage must be disposable, never live demo data. Browser checks use local application and actual persisted state; no fabricated success.

Every task ends with a commit and push line. Commands assume the task's branch is checked out and only reviewed files are staged. git push -u origin HEAD applies when an approved remote is configured; if no remote is authorized, record PUSH BLOCKED and retain the local commit (remote hosting is optional under architecture §6.4). Never push secrets, live DB, logs, sessions or private uploads. Never commit a failed task as done. Use a task branch named task/<ID>; integrate in dependency order. Track evidence, commit hash and exceptions in docs/implementation-status.md.
3. Dependency map and timebox
```mermaid
graph TD
 M0[Setup and approvals] --> M1[Foundation and contact vertical slice]
 M1 --> M2[Authentication and policies]
 M2 --> M3[Catalog and course management]
 M3 --> M4[Enrollment and learning]
 M3 --> M5[Remaining admin and public screens]
 M4 --> M5
 M1 --> M6[Visual integration]
 M4 --> M7[QA and security]
 M5 --> M7
 M6 --> M7
 M7 --> M8[Local delivery]
```
Proposed two-day allocation (16 working hours, not a guarantee): Day 1 M0/M1 2h, M2 1.5h, M3 2h, M4 2.5h. Day 2 M5 2h, M6 2.5h, M7 2.5h, M8 1h. Independent visual/asset work may overlap after slice verification if multiple agents are available. Tasks are session-sized, not one hour each; the number of tasks and approval gates make this schedule high risk for a single developer. Replan at end of Day 1; reserve QA/handover time, never compress security to meet a deadline.
4. Milestones and tasks
Total: 65 bounded tasks across nine milestones.
M0 — Setup, source audit and approval gates
Entry gate: None.

Definition of done: Locked stack boots; source inventory and route/decision register recorded; secrets excluded; required approvals recorded or dependent tasks explicitly blocked.
M0-01 — Initialize repository and local runtime [S]
- Priority / risk: MUST / H.
- Files: .gitignore, .env.example, composer.json, composer.lock, package.json, package-lock.json, vite.config.js, README.md.
- Depends on: None.
- Acceptance: Laravel 13/PHP 8.4 with SQLite and Vite boots on loopback; file sessions/cache, sync queue, debug off; lockfiles committed.
- Check: php -v; php -m; composer install; npm ci; php artisan about; B; git check-ignore .env database/database.sqlite
- Commit and push: git commit -m "chore: initialize locked nexora stack" && git push -u origin HEAD
M0-02 — Audit inputs and freeze implementation contracts [S]
- Priority / risk: MUST / H.
- Files: docs/implementation-status.md, docs/decision-register.md, docs/api.md.
- Depends on: M0-01.
- Acceptance: Inventory 21 Stitch exports, permission matrix, schema.sql/seed.sql/ERD and assets; reconcile route names and all 32 logical API operations with web routes; record missing inputs and owner decisions; no unauthorized controls.
- Check: Review architecture approval, SRS appendix B, database §11 and sitemap; owner signs decisions; route/operation trace review
- Commit and push: git commit -m "docs: record implementation contracts and approval gates" && git push -u origin HEAD
M1 — Foundation and first vertical slice
Entry gate: M0-01; M0-02 records contact schema approval and migration approval for slice.

Definition of done: A real PG-05 contact form writes validated data through POST /contact to migrated SQLite; reload/restart proves persistence; invalid input writes nothing; base styling and test setup work. No other feature expansion before this gate.
M1-01 — Isolate test environment [P]
- Priority / risk: MUST / H.
- Files: phpunit.xml, tests/TestCase.php, config/database.php, tests/Feature/EnvironmentTest.php.
- Depends on: M0-01.
- Acceptance: Temporary SQLite and fake storage isolated; foreign keys on; bounded busy timeout configured and documented; no live mutations.
- Check: F(EnvironmentTest); verify PRAGMA foreign_keys and test DB path
- Commit and push: git commit -m "test: isolate sqlite and filesystem tests" && git push -u origin HEAD
M1-02 — Create approved identity and contact migrations [S]
- Priority / risk: MUST / H.
- Files: database/migrations, M/User.php, M/ContactMessage.php, database/factories.
- Depends on: M0-02, M1-01; approved database subset.
- Acceptance: Implement users then contact_messages with approved keys, constraints, indexes, timestamps and actor FK; remove irrelevant default migrations. No final migration if approval missing.
- Check: F(FoundationSchemaTest); disposable migrate rollback/reapply; foreign_key_check
- Commit and push: git commit -m "feat: migrate identity and contact foundation" && git push -u origin HEAD
M1-03 — Build shared tokens and public shell [P]
- Priority / risk: MUST / M.
- Files: resources/css/tokens.css, resources/css/app.css, V/layouts/public.blade.php, V/components/public.
- Depends on: M0-01.
- Acceptance: Local fonts/icons, ivory/charcoal palette, semantic colors, navbar/footer, keyboard focus and responsive container; shared page metadata; no runtime CDN.
- Check: B; browser at 320, 768, 1440px; keyboard navigation
- Commit and push: git commit -m "feat: establish public design foundation" && git push -u origin HEAD
M1-04 — Implement contact submission endpoint [S]
- Priority / risk: MUST / H.
- Files: C/Public/ContactController.php, R/StoreContactRequest.php, routes/web.php, T/ContactSubmissionTest.php.
- Depends on: M1-02; approved contact fields.
- Acceptance: POST /contact validates approved fields, persists once per successful request, escapes text, handles DB errors safely; CSRF enforced; no mail.
- Check: F(ContactSubmissionTest): valid, invalid, failed write, XSS payload; browser CSRF rejection
- Commit and push: git commit -m "feat: persist validated contact messages" && git push -u origin HEAD
M1-05 — Build Contact page and prove vertical slice (PG-05) [S]
- Priority / risk: MUST / H.
- Files: V/public/contact.blade.php, routes/web.php, docs/implementation-status.md.
- Depends on: M1-03, M1-04.
- Acceptance: Sitemap contact sections, approved details only, real feedback. Submit through browser, verify row via SQLite/Eloquent, restart app and verify row remains; invalid submission and simulated failure do not report success.
- Check: F(ContactSubmissionTest); B; browser GET /contact → POST /contact → SQLite SELECT; restart and record evidence
- Commit and push: git commit -m "feat: complete contact vertical slice" && git push -u origin HEAD
M2 — Authentication and authorization
Entry gate: M1 vertical slice passed; approved credential and lifecycle decisions.

Definition of done: Student registration/login/logout and separate admin login work, controlled admin provisioned, protected routes deny guests/wrong roles/deactivated accounts under approved rules; no public admin registration.
M2-01 — Provision predefined admin [P]
- Priority / risk: MUST / H.
- Files: database/seeders/AdminSeeder.php, config, T/AdminProvisionTest.php.
- Depends on: M1-02, M1-05; approved credential initialization.
- Acceptance: Local supplied credentials hashed via Hash::make; no usable committed default or sentinel login; rerun safe and no public registration.
- Check: F(AdminProvisionTest); inspect git diff for secrets
- Commit and push: git commit -m "feat: provision predefined administrator" && git push -u origin HEAD
M2-02 — Implement role and eligibility enforcement [S]
- Priority / risk: MUST / H.
- Files: app/Http/Middleware, bootstrap/app.php, P, app/Providers, T/AccessTest.php.
- Depends on: M1-05, M2-01; approved deactivation behavior.
- Acceptance: Role gates and per-request eligibility; deny unresolved permissions; owner checks reusable; no UI-only authorization.
- Check: F(AccessTest): guest, wrong role, deactivated, role injection
- Commit and push: git commit -m "feat: enforce role and account eligibility" && git push -u origin HEAD
M2-03 — Build shared auth shell [P]
- Priority / risk: MUST / M.
- Files: V/layouts/auth.blade.php, V/components/ui, V/components/auth.
- Depends on: M1-05.
- Acceptance: Student split artwork/form; centered light admin variant; local artwork, accessible labels and error summaries.
- Check: B; desktop/mobile keyboard check
- Commit and push: git commit -m "feat: add reusable authentication shell" && git push -u origin HEAD
M2-04 — Student registration (PG-07, API-01) [P]
- Priority / risk: MUST / H.
- Files: C/Auth/RegisterController.php, R/RegisterRequest.php, V/auth/register.blade.php, routes/web.php, T/RegistrationTest.php.
- Depends on: M2-02, M2-03; approved email/password/redirect rules.
- Acceptance: Name/email/password validated, server assigns student, hashed credential, approved duplicate handling and post-registration destination; no extra fields.
- Check: F(RegistrationTest): valid, invalid, duplicate, injected role
- Commit and push: git commit -m "feat: implement student registration" && git push -u origin HEAD
M2-05 — Student login (PG-06, API-02) [P]
- Priority / risk: MUST / H.
- Files: C/Auth/StudentLoginController.php, V/auth/login.blade.php, routes/web.php, T/StudentLoginTest.php.
- Depends on: M2-02, M2-03.
- Acceptance: Expected student role, bcrypt check, eligibility, rate limit, regenerated session and safe errors; reject admin credentials on student login.
- Check: F(StudentLoginTest): valid, invalid, wrong role, throttling, session rotation
- Commit and push: git commit -m "feat: implement student login" && git push -u origin HEAD
M2-06 — Admin login (PG-08, API-03) [P]
- Priority / risk: MUST / H.
- Files: C/Auth/AdminLoginController.php, V/auth/admin-login.blade.php, routes/web.php, T/AdminLoginTest.php.
- Depends on: M2-02, M2-03.
- Acceptance: Separate light form; approved identifier; only eligible admin; throttled and session regenerated.
- Check: F(AdminLoginTest): correct/wrong role, invalid credentials, throttle
- Commit and push: git commit -m "feat: implement administrator login" && git push -u origin HEAD
M2-07 — Logout (API-04) [P]
- Priority / risk: MUST / H.
- Files: C/Auth/LogoutController.php, routes/web.php, T/LogoutTest.php.
- Depends on: M2-05, M2-06.
- Acceptance: POST logout with CSRF invalidates session and regenerates CSRF token; protected request denied afterwards.
- Check: F(LogoutTest); browser back/reload check
- Commit and push: git commit -m "feat: invalidate authenticated sessions" && git push -u origin HEAD
M2-08 — Student and admin portal shells [P]
- Priority / risk: MUST / M.
- Files: V/layouts/student.blade.php, V/layouts/admin.blade.php, V/components/portal, resources/css/components.css.
- Depends on: M2-03, M2-02.
- Acceptance: Light workspace, charcoal sidebar, role-specific navigation/topbar, mobile drawer, logout action; links match sitemap and no role switcher.
- Check: B; keyboard drawer focus and mobile nav; route access tests
- Commit and push: git commit -m "feat: establish light portal layouts" && git push -u origin HEAD
M3 — Catalog and course administration
Entry gate: M2 complete; approved category, field, thumbnail and deletion schema decisions.

Definition of done: Catalog/details display real courses with authorized search/filter; administrators create/update courses; deletion implementation is completed in M4 after enrollment integrity is available.
M3-01 — Course/category migrations and models [S]
- Priority / risk: MUST / H.
- Files: database/migrations, M/Course.php, M/Category.php, P/CoursePolicy.php.
- Depends on: M1-02, M2-02; approved schema.
- Acceptance: Approved category representation, metadata, actor references, indexes and constraints; no category CRUD.
- Check: F(CourseSchemaTest); foreign_key_check; rollback/reapply
- Commit and push: git commit -m "feat: migrate course catalog schema" && git push -u origin HEAD
M3-02 — Seed catalog fixtures [P]
- Priority / risk: MUST / M.
- Files: database/seeders/CourseSeeder.php, public/assets/images, database/factories.
- Depends on: M3-01, M2-01.
- Acceptance: Six to eight fictional courses across categories; fictional instructor names; valid local thumbnails or documented placeholder; safe repeat or refuse nonempty demo.
- Check: F(CourseSeedTest); verify counts and image references
- Commit and push: git commit -m "feat: seed fictional course catalog" && git push -u origin HEAD
M3-03 — Catalog endpoint with search/filter (API-07/09/10) [P]
- Priority / risk: MUST / H.
- Files: C/Public/CourseController.php, routes/web.php, T/CatalogTest.php.
- Depends on: M3-01, M2-02; approved catalog visibility/search.
- Acceptance: Authorized queries use Eloquent and parameters; combined filter/search, correct count, empty and clear results; no guest leakage.
- Check: F(CatalogTest): role, query, filter, combined, injection, no results
- Commit and push: git commit -m "feat: query authorized course catalog" && git push -u origin HEAD
M3-04 — Catalog screen (PG-03) [P]
- Priority / risk: MUST / M.
- Files: V/public/courses/index.blade.php, V/components/public/course-card.blade.php.
- Depends on: M3-03, M1-03.
- Acceptance: Sitemap grid, search/category/clear and real counts, 1–4 columns; loading/error/empty states; safe missing thumbnails.
- Check: B; browser search/filter/no-match; F(CatalogTest)
- Commit and push: git commit -m "feat: render searchable course catalog" && git push -u origin HEAD
M3-05 — Course detail screen and endpoint (PG-04, API-08) [P]
- Priority / risk: MUST / M.
- Files: C/Public/CourseDetailController.php, V/public/courses/show.blade.php, routes/web.php, T/CourseDetailTest.php.
- Depends on: M3-03.
- Acceptance: Correct metadata and authorized availability only; 404/restricted handling; enrollment actions wired in M4; no protected content preview.
- Check: F(CourseDetailTest); B; compare section order
- Commit and push: git commit -m "feat: render authorized course details" && git push -u origin HEAD
M3-06 — Shared admin form and thumbnail control [P]
- Priority / risk: MUST / H.
- Files: V/components/admin/course-form.blade.php, S/ThumbnailService.php, R.
- Depends on: M3-01, M2-08; approved thumbnail method/limits.
- Acceptance: Shared allowlisted fields; approved local image handling, validation, preview and placeholder; no external arbitrary URLs; failed save compensates staged file.
- Check: F(ThumbnailTest); B; invalid file and failed write checks
- Commit and push: git commit -m "feat: share course form and thumbnail handling" && git push -u origin HEAD
M3-07 — Admin course list (PG-14) [P]
- Priority / risk: MUST / M.
- Files: C/Admin/CourseController.php, V/admin/courses/index.blade.php, routes/web.php, T/AdminCourseListTest.php.
- Depends on: M3-01, M2-08.
- Acceptance: Admin-only table with six sitemap columns, authorized edit/material links and deletion slot; empty/error states, no unsupported search/export.
- Check: F(AdminCourseListTest); B; mobile table scroll
- Commit and push: git commit -m "feat: render administrator course list" && git push -u origin HEAD
M3-08 — Add course (PG-15, API-11) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/CourseController.php, R/StoreCourseRequest.php, V/admin/courses/create.blade.php, routes/web.php, T/CreateCourseTest.php.
- Depends on: M3-06, M3-07.
- Acceptance: GET/POST create uses approved fields, actor IDs and transaction; redirects only after success; invalid input and student direct POST denied.
- Check: F(CreateCourseTest); B
- Commit and push: git commit -m "feat: create courses from administrator portal" && git push -u origin HEAD
M3-09 — Edit course (PG-16, API-12) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/CourseController.php, R/UpdateCourseRequest.php, V/admin/courses/edit.blade.php, routes/web.php, T/UpdateCourseTest.php.
- Depends on: M3-08.
- Acceptance: Existing values, validated PATCH, audit actor/time, missing course and failed update handled; only admin.
- Check: F(UpdateCourseTest); B
- Commit and push: git commit -m "feat: update courses from administrator portal" && git push -u origin HEAD
M4 — Enrollment, protected materials and learning
Entry gate: M3 complete; approved learning-unit, access, lifecycle, deletion and progress rules.

Definition of done: Student enrolls, reads PDF/text, completes a unit, sees persisted computed progress, resumes and unenrolls; admin manages materials and eligible deletion; concurrency and ownership checks pass.
M4-01 — Migrate learning and enrollment associations [S]
- Priority / risk: MUST / H.
- Files: database/migrations, M/LearningMaterial.php, M/Enrollment.php, M/Completion.php.
- Depends on: M3-01; approved final schema.
- Acceptance: Migrate in material/enrollment/completion dependency order; approved unique and composite FKs prevent cross-course and duplicate records; no stored percentage.
- Check: F(LearningSchemaTest); foreign_key_check; compare approved DDL
- Commit and push: git commit -m "feat: migrate learning associations" && git push -u origin HEAD
M4-02 — Enroll endpoint (API-14) [P]
- Priority / risk: MUST / H.
- Files: S/EnrollmentService.php, C/Student/EnrollmentController.php, P/EnrollmentPolicy.php, routes/web.php, T/EnrollTest.php.
- Depends on: M4-01, M3-05.
- Acceptance: Eligible student enrolls instantly; transactional uniqueness under approved lifecycle; no payment; role and course checks; correct CTA after refresh.
- Check: F(EnrollTest): duplicate, admin, missing course, concurrent insert
- Commit and push: git commit -m "feat: implement instant enrollment" && git push -u origin HEAD
M4-03 — Unenroll endpoint and confirmation (API-15) [S]
- Priority / risk: MUST / H.
- Files: S/EnrollmentService.php, C/Student/EnrollmentController.php, V/components/student/unenroll-dialog.blade.php, T/UnenrollTest.php.
- Depends on: M4-02; approved retention and reenrollment.
- Acceptance: Only owner can unenroll; approved consequences stated; access revoked under approved policy; no silent history loss.
- Check: F(UnenrollTest): foreign owner, repeat, reenrollment, retention
- Commit and push: git commit -m "feat: implement approved unenrollment lifecycle" && git push -u origin HEAD
M4-04 — Material management page (PG-17) [P]
- Priority / risk: MUST / M.
- Files: C/Admin/MaterialController.php, V/admin/materials/index.blade.php, routes/web.php, T/AdminMaterialListTest.php.
- Depends on: M4-01, M3-07.
- Acceptance: Course-specific list and upload/text sections; approved titles/order; no active deletion control until approved; no path leakage.
- Check: F(AdminMaterialListTest); B; empty state
- Commit and push: git commit -m "feat: render learning material management" && git push -u origin HEAD
M4-05 — PDF upload endpoint (API-18) [S]
- Priority / risk: MUST / H.
- Files: S/LearningMaterialService.php, R/UploadPdfRequest.php, C/Admin/MaterialController.php, T/PdfUploadTest.php.
- Depends on: M4-04; approved PDF size and validation.
- Acceptance: Validate content/MIME/structure/size; random private path, transactional metadata and compensation; no public symlink; only admin.
- Check: F(PdfUploadTest): spoofed, oversized, missing, storage and DB failure
- Commit and push: git commit -m "feat: store validated private pdf materials" && git push -u origin HEAD
M4-06 — Create text material (API-19) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/MaterialController.php, R/StoreTextMaterialRequest.php, V/admin/materials/index.blade.php, T/CreateTextMaterialTest.php.
- Depends on: M4-04.
- Acceptance: Approved plain text stored and safely escaped; course/actor association correct; invalid or unauthorized requests rejected.
- Check: F(CreateTextMaterialTest): empty, XSS, unauthorized
- Commit and push: git commit -m "feat: create text learning materials" && git push -u origin HEAD
M4-07 — Edit text material (API-19) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/MaterialController.php, R/UpdateTextMaterialRequest.php, T/UpdateTextMaterialTest.php.
- Depends on: M4-06; approved effect on progress.
- Acceptance: Only authorized text updates; enforce material/course matching; PDF not accepted as text; approved completion behavior.
- Check: F(UpdateTextMaterialTest): cross-course, wrong type, progress effect
- Commit and push: git commit -m "feat: update text learning materials" && git push -u origin HEAD
M4-08 — Protected material content endpoint (API-17) [P]
- Priority / risk: MUST / H.
- Files: P/LearningMaterialPolicy.php, C/Student/MaterialContentController.php, routes/web.php, T/MaterialAccessTest.php.
- Depends on: M4-02, M4-05, M4-06; approved access and PDF method.
- Acceptance: Verify role, eligibility, approved enrollment predicate and course match on every request; private no-store/nosniff, correct MIME, safe missing-file response; deny unresolved access.
- Check: F(MaterialAccessTest): guest, unrelated student, unenrolled, deactivated, authorized admin/student; direct URL and traversal attempts
- Commit and push: git commit -m "feat: authorize protected learning content" && git push -u origin HEAD
M4-09 — Completion mutation (API-20) [P]
- Priority / risk: MUST / H.
- Files: S/ProgressService.php, C/Student/CompletionController.php, routes/web.php, T/CompletionTest.php.
- Depends on: M4-08; approved unit and reversal rule.
- Acceptance: Server verifies enrollment and same-course unit; idempotent completion with DB constraint; no client percentage or unapproved reversal.
- Check: F(CompletionTest): repeat, cross-course, unauthorized, concurrent
- Commit and push: git commit -m "feat: persist authorized learning completion" && git push -u origin HEAD
M4-10 — Computed progress (API-21) [S]
- Priority / risk: MUST / H.
- Files: S/ProgressService.php, U/ProgressTest.php, T/ProgressReadTest.php.
- Depends on: M4-09; approved denominator, zero, rounding and material-change rules.
- Acceptance: Calculate from current approved records; no independently editable percentage; handle empty and fully complete courses.
- Check: F(ProgressTest); F(ProgressReadTest): zero, partial, full, changed content
- Commit and push: git commit -m "feat: calculate server-side learning progress" && git push -u origin HEAD
M4-11 — Continue Learning destination (API-22) [S]
- Priority / risk: MUST / H.
- Files: S/ProgressService.php, T/ContinueLearningTest.php.
- Depends on: M4-10; approved order and completion destination.
- Acceptance: Deterministic authorized destination per approved rule; empty/full course behavior explicit; no inaccessible links.
- Check: F(ContinueLearningTest): partial, zero, full, revoked access
- Commit and push: git commit -m "feat: resolve continue learning destination" && git push -u origin HEAD
M4-12 — Course learning screen (PG-11) [P]
- Priority / risk: MUST / H.
- Files: V/student/learning.blade.php, C/Student/LearningController.php, V/components/learning, routes/web.php, T/LearningPageTest.php.
- Depends on: M4-08, M4-11, M2-08.
- Acceptance: Responsive material navigation and quiet reader; approved browser PDF view/download, escaped text, completion button and persisted progress; missing/restricted/error states.
- Check: F(LearningPageTest); B; browser PDF/text and completion reload
- Commit and push: git commit -m "feat: integrate student learning screen" && git push -u origin HEAD
M4-13 — My Courses screen (PG-10, API-16) [P]
- Priority / risk: MUST / H.
- Files: C/Student/MyCoursesController.php, V/student/courses.blade.php, V/components/student/enrolled-card.blade.php, T/MyCoursesTest.php.
- Depends on: M4-03, M4-11, M2-08.
- Acceptance: Own enrollments only; actual progress and eligible Continue Learning, approved unenroll dialog, empty/error states.
- Check: F(MyCoursesTest): two student accounts; B; browser unenroll
- Commit and push: git commit -m "feat: render personal enrolled courses" && git push -u origin HEAD
M4-14 — Student dashboard (PG-09) [P]
- Priority / risk: MUST / M.
- Files: C/Student/DashboardController.php, V/student/dashboard.blade.php, T/StudentDashboardTest.php.
- Depends on: M4-13; approved summary metrics.
- Acceptance: Personal greeting, enrolled count, approved summaries, continue section and up to three own course previews; no fake counters.
- Check: F(StudentDashboardTest); B; empty/new student and populated account
- Commit and push: git commit -m "feat: render student learning dashboard" && git push -u origin HEAD
M4-15 — Eligible course deletion (API-13, PG-14 overlay) [S]
- Priority / risk: MUST / H.
- Files: S/CourseService.php, C/Admin/CourseController.php, V/components/admin/delete-course-dialog.blade.php, T/DeleteCourseTest.php.
- Depends on: M4-01, M3-07, M4-05; approved historical and dependent cleanup rules.
- Acceptance: Admin-only transactional deletion; reject existing enrollments; conservative block historical references until decided; remove files only after DB commit, log/reconcile failure; no unsafe confirmation.
- Check: F(DeleteCourseTest): eligible, enrolled, historical, missing, unauthorized, enroll/delete race
- Commit and push: git commit -m "feat: enforce safe course deletion" && git push -u origin HEAD
M4-16 — Seed demo learning content [P]
- Priority / risk: MUST / H.
- Files: database/seeders/DemoSeeder.php, database/seeders, storage/app/private/materials, tests/Feature/DemoSeedTest.php.
- Depends on: M4-01, M3-02, M2-01; approved fixtures.
- Acceptance: Fictional students, original/licensed actual PDF and text files with valid metadata; optional approved enrollment/completion fixtures; local credentials only; safe repeat.
- Check: F(DemoSeedTest); inspect actual files and verify auth; no secrets in Git
- Commit and push: git commit -m "feat: seed complete local learning demonstration" && git push -u origin HEAD
M5 — Remaining public and administration screens
Entry gate: M3/M4 dependencies per task; approved profile, contact, search and metric rules.

Definition of done: All 21 screen IDs functional; profile and student management, read-only enrollment monitoring, real admin stats and stored message management available.
M5-01 — Home page (PG-01) [P]
- Priority / risk: MUST / M.
- Files: C/Public/HomeController.php, V/public/home.blade.php, routes/web.php.
- Depends on: M3-04, M1-03.
- Acceptance: Eight sitemap sections in order; authorized discovery previews only, correct CTAs, poster-first hero; no invented testimonials/statistics.
- Check: B; browser all CTAs; guest catalog policy check
- Commit and push: git commit -m "feat: assemble nexora homepage" && git push -u origin HEAD
M5-02 — About page (PG-02) [P]
- Priority / risk: MUST / M.
- Files: V/public/about.blade.php, routes/web.php.
- Depends on: M1-03, M1-05.
- Acceptance: Eight sitemap sections; institutional information only if supplied, no fabricated claims; shared artwork and CTAs.
- Check: B; compare section order and mobile layout
- Commit and push: git commit -m "feat: assemble about nexora page" && git push -u origin HEAD
M5-03 — Student profile (PG-12, API-05/06) [P]
- Priority / risk: MUST / H.
- Files: C/Student/ProfileController.php, R/UpdateProfileRequest.php, V/student/profile.blade.php, P/UserPolicy.php, T/ProfileTest.php.
- Depends on: M2-08; approved field allowlist.
- Acceptance: Read and edit own approved fields only; validation and unique email behavior per approved rule; reject role/password/status injection.
- Check: F(ProfileTest): own/other, duplicate, invalid, forbidden fields; B
- Commit and push: git commit -m "feat: implement student profile management" && git push -u origin HEAD
M5-04 — Student management list (PG-18, API-23/24) [P]
- Priority / risk: MUST / M.
- Files: C/Admin/StudentController.php, V/admin/students/index.blade.php, T/AdminStudentListTest.php.
- Depends on: M2-08; approved search rules.
- Acceptance: Admin-only student list, searchable approved fields, clear/no-match and status; no admin accounts or credentials in result.
- Check: F(AdminStudentListTest); B
- Commit and push: git commit -m "feat: render searchable student records" && git push -u origin HEAD
M5-05 — Edit student (PG-19, API-25/26) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/StudentController.php, R/UpdateStudentRequest.php, V/admin/students/edit.blade.php, T/AdminStudentEditTest.php.
- Depends on: M5-04; approved admin edit allowlist.
- Acceptance: Existing student only; approved edits saved; reject admin target and privilege/password changes; log appropriate actor without sensitive fields.
- Check: F(AdminStudentEditTest): invalid, missing, admin target, student actor; B
- Commit and push: git commit -m "feat: edit approved student account fields" && git push -u origin HEAD
M5-06 — Deactivate student (API-27, PG-19 overlay) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/StudentController.php, V/components/admin/deactivate-dialog.blade.php, T/DeactivationTest.php.
- Depends on: M5-05, M2-02; approved lifecycle/session rule.
- Acceptance: Admin confirms; preserve records; record actor/time; enforce approved login/session restrictions; no permanent delete or reactivation UI.
- Check: F(DeactivationTest): new login, existing session, unauthorized, admin target, repeat
- Commit and push: git commit -m "feat: enforce student deactivation" && git push -u origin HEAD
M5-07 — Enrollment monitoring (PG-20, API-28) [P]
- Priority / risk: MUST / M.
- Files: C/Admin/EnrollmentController.php, V/admin/enrollments.blade.php, T/AdminEnrollmentTest.php.
- Depends on: M4-03, M2-08; approved fields/count.
- Acceptance: Read-only authorized list with correct student/course and approved lifecycle fields; real count; no manual enrollment/export.
- Check: F(AdminEnrollmentTest); B; empty and historical cases
- Commit and push: git commit -m "feat: render enrollment monitoring" && git push -u origin HEAD
M5-08 — Contact messages list and details (PG-21, API-31) [P]
- Priority / risk: MUST / M.
- Files: C/Admin/MessageController.php, V/admin/messages/index.blade.php, V/components/admin/message-dialog.blade.php, T/AdminMessageTest.php.
- Depends on: M1-05, M2-08.
- Acceptance: Admin-only stored message table, approved fields, escaped full message modal, read status; no reply/delete.
- Check: F(AdminMessageTest): authorized, student, XSS; B; keyboard dialog
- Commit and push: git commit -m "feat: render stored contact messages" && git push -u origin HEAD
M5-09 — Mark message read (API-32) [S]
- Priority / risk: MUST / H.
- Files: C/Admin/MessageController.php, routes/web.php, T/MessageReadTest.php.
- Depends on: M5-08.
- Acceptance: Authorized read mutation records approved actor/time, repeated action does not overwrite first read if approved; feedback reflects committed state.
- Check: F(MessageReadTest): repeat, unauthorized, missing, failure
- Commit and push: git commit -m "feat: mark contact messages as read" && git push -u origin HEAD
M5-10 — Admin dashboard (PG-13, API-29) [P]
- Priority / risk: MUST / M.
- Files: S/DashboardService.php, C/Admin/DashboardController.php, V/admin/dashboard.blade.php, T/AdminDashboardTest.php.
- Depends on: M4-16, M5-06, M5-07, M5-09; approved metric definitions.
- Acceptance: Real database aggregates, approved metrics only, quick links; actual zero distinct from unavailable; no cached authorization or invented charts.
- Check: F(AdminDashboardTest): fixture counts, zero, unauthorized; B
- Commit and push: git commit -m "feat: render database-derived admin statistics" && git push -u origin HEAD
M6 — Visual integration, motion and 3D
Entry gate: M1 slice passed; assets and latest Stitch designs available; individual task deps apply.

Definition of done: All pages match latest design; one interactive desktop hero with graceful fallbacks, shared public chrome marquee, accessible motion controls and no runtime external assets.
M6-01 — Prepare local brand and artwork assets [P]
- Priority / risk: SHOULD / M.
- Files: public/assets/brand, public/assets/fonts, public/assets/images, docs/asset-licenses.md.
- Depends on: M1-05; approved visual assets.
- Acceptance: Logo/monogram, fonts, sculpture poster, course imagery, placeholders and license provenance; optimized files; no fabricated institution imagery.
- Check: Inspect file sizes, licenses, aspect ratios and local requests
- Commit and push: git commit -m "feat: bundle licensed nexora visual assets" && git push -u origin HEAD
M6-02 — Shared chromium footer marquee [P]
- Priority / risk: SHOULD / M.
- Files: V/components/public/brand-marquee.blade.php, V/layouts/public.blade.php, resources/css/motion.css.
- Depends on: M1-05, M6-01.
- Acceptance: Smaller silver/chromium wordmark below footer on all five public pages only; CSS loop, pause and static reduced-motion alternative; size validated against export (80/40px and 35s proposed).
- Check: B; browser five routes, pause, mobile and reduced motion
- Commit and push: git commit -m "feat: add shared chromium brand signature" && git push -u origin HEAD
M6-03 — Core motion and pause controls [P]
- Priority / risk: SHOULD / M.
- Files: resources/css/motion.css, resources/js/motion/reveals.js, resources/js/app.js.
- Depends on: M1-05.
- Acceptance: CSS/WAAPI/Intersection Observer entrances, reveals, transitions, native scroll, real loading states; content visible if JS fails; pause and reduced motion; no scroll hijack.
- Check: B; JS disabled, reduced motion, unsupported View Transition API
- Commit and push: git commit -m "feat: implement accessible motion foundation" && git push -u origin HEAD
M6-04 — Interactive Knowledge Sculpture [P]
- Priority / risk: SHOULD / H.
- Files: resources/js/three/knowledge-sculpture.js, public/assets/models, V/components/public/sculpture.blade.php.
- Depends on: M5-01, M6-01, M6-03.
- Acceptance: One desktop canvas, local optimized GLB or approved procedural geometry, book/rings/prism, fixed camera and restrained pointer movement; dynamic import, mobile static poster, WebGL/error/performance fallback, pause offscreen; CTAs independent.
- Check: B; desktop/touch, disabled WebGL, failed model, reduced motion; measure proposed 2MB/1.5 DPR/30fps budgets
- Commit and push: git commit -m "feat: integrate adaptive three dimensional hero" && git push -u origin HEAD
M6-05 — Public hover and pointer refinement [P]
- Priority / risk: COULD / M.
- Files: resources/js/motion/magnetic.js, resources/js/motion/tilt.js, resources/js/motion/cursor.js, resources/css/motion.css.
- Depends on: M6-03, M3-04, M5-01.
- Acceptance: Bounded magnetic CTA, tilt, parallax and decorative cursor only in specified public areas; native cursor remains; touch/reduced motion disabled; hit area stationary.
- Check: B; keyboard/touch/pointer, pause, no obstructed links
- Commit and push: git commit -m "feat: refine public dimensional interactions" && git push -u origin HEAD
M6-06 — Portal counters and progress micro-interactions [P]
- Priority / risk: SHOULD / M.
- Files: resources/js/motion/counters.js, V/components/portal, resources/css/motion.css.
- Depends on: M4-14, M5-10, M6-03.
- Acceptance: Animate real values only; failure unavailable, valid zero preserved; reduced motion immediate; no decorative motion in tables/reader.
- Check: B; compare visible values against DB; reduced motion
- Commit and push: git commit -m "feat: animate confirmed portal values" && git push -u origin HEAD
M6-07 — Shared layout visual reconciliation [S]
- Priority / risk: SHOULD / H.
- Files: V/layouts, V/components, resources/css/tokens.css, docs/implementation-status.md.
- Depends on: M5-10, M6-02, M6-03.
- Acceptance: Review all 21 routes against final Stitch exports; light portals/admin login and correct sections/controls; record discrepancies; no unsupported features.
- Check: B; screenshots at desktop/mobile; 21-screen checklist
- Commit and push: git commit -m "fix: reconcile shared layouts with final designs" && git push -u origin HEAD
M7 — QA, security and resilience
Entry gate: M4, M5, M6 completed or explicitly approved deferrals recorded.

Definition of done: All mandatory checks pass on isolated DB and local demo; no unresolved security/data integrity failures; acceptance matrix covers all 21 screens and SRS operations; visual exceptions documented and approved.
M7-01 — Security regression suite [P]
- Priority / risk: MUST / H.
- Files: tests/Feature/Security, P, app/Http/Middleware.
- Depends on: M5-10, M4-15.
- Acceptance: Test guest/wrong role/other owner/deactivated, CSRF, IDOR, mass assignment, SQL injection, XSS, rate limit, private content, secret leakage; direct HTTP tests and browser CSRF (test middleware may bypass it).
- Check: php artisan test --testsuite=Feature; browser direct requests; inspect logs and config
- Commit and push: git commit -m "test: verify authorization and security boundaries" && git push -u origin HEAD
M7-02 — SQLite concurrency and recovery suite [P]
- Priority / risk: MUST / H.
- Files: tests/Feature/Concurrency, tests/Feature/Persistence, S.
- Depends on: M4-15, M4-16.
- Acceptance: Real separate SQLite connections test duplicate enrollment/completion and enroll/delete race, bounded busy handling, rollback and file compensation; no orphaned rows/files or false success.
- Check: F(ConcurrencyTest); F(PersistenceTest); PRAGMA integrity_check and foreign_key_check
- Commit and push: git commit -m "test: verify transactional integrity and recovery" && git push -u origin HEAD
M7-03 — Responsive and accessibility verification [P]
- Priority / risk: MUST / H.
- Files: docs/qa-results.md, V/components, resources/css.
- Depends on: M6-07, M6-06.
- Acceptance: All essential workflows keyboard accessible; visible focus, labels/errors/live status, dialogs, contrast, 320px/zoom/mobile, reduced motion; no global horizontal overflow.
- Check: Manual 21-screen matrix; axe/Lighthouse if available; document proposed WCAG target not certification
- Commit and push: git commit -m "test: verify responsive accessibility" && git push -u origin HEAD
M7-04 — Performance, SEO and local logging check [P]
- Priority / risk: SHOULD / M.
- Files: docs/qa-results.md, resources/js, V/layouts, config/logging.php.
- Depends on: M6-04, M6-07.
- Acceptance: Compiled assets, no external runtime calls, lazy 3D/images, no N+1 in catalog/admin queries; metadata and protected noindex; safe logs; measure proposed budgets and document actuals.
- Check: B; browser network/console/Lighthouse; inspect query counts and logs
- Commit and push: git commit -m "test: verify local performance and metadata" && git push -u origin HEAD
M7-05 — End-to-end acceptance walkthrough [S]
- Priority / risk: MUST / H.
- Files: docs/qa-results.md, docs/implementation-status.md.
- Depends on: M7-01, M7-02, M7-03, M7-04.
- Acceptance: Execute SRS §27 and edge cases §28, including register→login→catalog→enroll→read→complete→resume→unenroll→logout; admin CRUD/material/student/message/statistics; contact persistence and restart; all 21 screens covered; blocked items not marked pass.
- Check: php artisan test; L; B; manual walkthrough with two students and admin; record evidence and defect severity
- Commit and push: git commit -m "test: record end to end acceptance evidence" && git push -u origin HEAD
M8 — Local deployment and handover
Entry gate: M7 passed; owner accepts documented nonsecurity exceptions.

Definition of done: Clean installation reproducible on loopback from locked dependencies; backup/restore demonstrated, fictional accounts and PDFs usable, docs and source delivered; no public hosting.
M8-01 — Document clean local installation [P]
- Priority / risk: MUST / H.
- Files: README.md, .env.example, docs/deployment.md.
- Depends on: M7-05.
- Acceptance: Document PHP/Composer/Node prerequisites, env creation, key generation, SQLite path, migrations/seeds, local secret provisioning, Vite build, loopback serve, private storage and troubleshooting.
- Check: Fresh isolated checkout: composer install; npm ci; php artisan key:generate; php artisan migrate --seed; B; php artisan serve --host=127.0.0.1
- Commit and push: git commit -m "docs: document reproducible local installation" && git push -u origin HEAD
M8-02 — Backup and restore rehearsal [S]
- Priority / risk: MUST / H.
- Files: docs/deployment.md, docs/qa-results.md.
- Depends on: M8-01.
- Acceptance: Stop app; backup SQLite and uploaded media as consistent set; restore to isolated location; verify integrity, records and authorized PDFs; no live destructive migrate:fresh.
- Check: Restore rehearsal; integrity_check; foreign_key_check; browser login and PDF
- Commit and push: git commit -m "test: rehearse local database and media recovery" && git push -u origin HEAD
M8-03 — Final handover and release record [S]
- Priority / risk: MUST / H.
- Files: docs/implementation-status.md, docs/qa-results.md, README.md.
- Depends on: M8-02.
- Acceptance: All task commits/evidence recorded, 21-screen inventory, setup and demo credentials delivery out of Git, approved exceptions, known limitations; clean working tree; owner sign-off.
- Check: git status; git log; php artisan test; L; B; final loopback demo; verify no secret or live data tracked
- Commit and push: git commit -m "docs: finalize local nexora handover" && git push -u origin HEAD
5. Approval gates (owner decisions, not implemented defaults)
Gate	Source questions	Decision required before	Safe interim
G1	Q-01, Q-17/18/33, PRG-06	M4-01/09/10	No completion or computed percentage until unit/formula approved
G2	Q-04/05/27, ENR-07/09	M4-01/02/03/15	No unapproved lifecycle mutations; block referenced deletion
G3	Q-07, ENR-08, Q-21	M3-03, M4-08	Deny guest catalog/detail and unresolved material access; no data leakage via home previews
G4	Q-06/19/20/29/31/32, Q-16	M1-02, M2, M5-03/05/06	Approve identity schema and password/session policy; deny unresolved fields and lifecycle permissions
G5	Q-08/22/23/25/34	M3-01/06, M4-01/05/07	No unapproved uploads, category changes or material deletion
G6	Q-24	M1-02/04	Approve contact field schema before vertical slice; no invented required fields
G7	Q-13/14/28	M4-11/14, M5-07/10	No guessed metrics/destination; show unavailable rather than fake values
G8	Q-26	M3-03, M5-04	Approve search fields/matching; no guessed ranking/sort
G9	Q-09/10/11/12/15/30	M0-02, M3-02, M6, M7	Fictional course data, licensed assets; no invented institution; performance/browser targets proposed only


Architecture §22 and database §11 supply candidates, not approval: flat PDF/text units; completed/total × 100; zero 0%; first incomplete; retained unique enrollment; preserve progress on reenroll; block historical course deletion; enrolled-only material access; name/email profile; email/password admin; block deactivated sessions; four contact fields; 10 MB PDF; embedded viewer; local thumbnail upload; predefined categories. Record each explicit decision, revised DDL/API and approver/date. No approval means dependent task remains BLOCKED; a temporary prototype cannot be promoted as final. Material deletion and student reactivation remain absent from current sitemap controls even if future rule discussion occurs.
6. MVP cut list and time-slip procedure
Priority	Deliverables	Cut action
MUST	Secure local runtime, real persistent schema/seeds, all 21 functional screen compositions (basic fidelity), authentication/roles, catalog/filter, course CRUD, PDF/text, enrollment/unenrollment, progress/resume, profile, admin students/deactivation/enrollments/messages/stats, contact, core responsive/accessibility and error states, QA, local handover	Never silently cut; if blocked, report incomplete MVP and request approval to revise scope/time
SHOULD	Full Stitch fidelity, approved cinematic hero with live Three.js on capable desktop, local imagery, chrome footer strip, approved motion and counters, performance tuning beyond essential usability	Simplify with approved static/low-complexity fallback; obtain explicit exception for omitted required effect; reduced-motion and core usability remain MUST
COULD	Fine visual refinements to magnetic buttons, parallax, tilt, cursor and extra optimization of already approved effects	Defer refinements first; if an approved effect itself is absent, record and obtain exception


No cuts add scope. No quizzes, assignments, assessments, grades, certificates, videos, checkout/payments, extra roles, email delivery, password recovery/change, social login, blog, reviews, AI, exports, category CRUD, manual admin enrollment, permanent student deletion, message deletion, external analytics, public deployment or ongoing maintenance. No separate product routes for dialogs or error states.

At end of Day 1 evaluate actual tests, approvals and remaining sessions. Freeze decorative work if MUST path is at risk. Keep QA and handover slots. Missing live 3D on capable desktop is a delivery exception, not a claim that fallback fulfills the whole SRS. Security/data integrity failure blocks release regardless of deadline.
7. Risk register
Risk	Severity	Earliest signal	Fallback / response
Pending business/schema decisions	High	M0 decision register unsigned	Work on environment and nondependent shell only; obtain approval; fail closed
Two-day workload	High	Slice or auth not passing by early Day 1	Replan and cut polish; owner-approved exceptions or extend schedule
Stitch exports unavailable or incompatible	High	M0 inventory	Rebuild Blade from supplied blueprint; validate with owner; no architecture switch
SQLite writer contention	High	M4/M7 separate connections	Short tested transactions, bounded retry, constraints; fail safely, never skip FK
Unauthorized PDF or private data leakage	High	M2/M4 direct request tests	Block route/release; correct policies and storage; regression tests
File/DB partial failure	High	M4 upload/delete failure injection	Stage/compensate, post-commit cleanup, log/reconcile; restore consistent backup
3D asset/GPU or licensing issue	High	M6 asset inventory or FPS check	Original/verified asset or simplified scene/poster; approval if required effect deferred
PDF mobile viewer mismatch	Medium	M4 browser reader test	Approved authorized download/native viewer or locally bundled PDF.js if approved
Environment or missing dependencies	Medium	M0 boot/build	Fix locked runtime prerequisites; no unapproved stack substitution
No authorized Git remote	Medium	M0 git remote check	Local commits, record push blocker, deliver source locally
Unconfirmed institution/metrics	Medium	M0/M5 content check	Do not fabricate; approved placeholders/unavailable state; track incomplete acceptance
Data loss during local handover	High	M8 restore rehearsal	Stop server, coordinate DB/media backup, verify restore before delivery


8. Traceability and release checklist
Screen	Task(s)
PG-01	M5-01, M6-04
PG-02	M5-02
PG-03	M3-03/04
PG-04	M3-05, M4-02
PG-05	M1-04/05
PG-06	M2-05
PG-07	M2-04
PG-08	M2-06
PG-09	M4-14
PG-10	M4-13
PG-11	M4-08–12
PG-12	M5-03
PG-13	M5-10
PG-14	M3-07, M4-15
PG-15	M3-08
PG-16	M3-09
PG-17	M4-04–07
PG-18	M5-04
PG-19	M5-05/06
PG-20	M5-07
PG-21	M5-08/09


Logical API coverage: API-01–04 M2-04–07; 05–06 M5-03; 07–10 M3-03/05; 11–12 M3-08/09; 13 M4-15; 14–16 M4-02/03/13; 17 M4-08; 18 M4-05; 19 M4-06/07; 20–22 M4-09–11; 23–24 M5-04; 25–26 M5-05; 27 M5-06; 28 M5-07; 29 M5-10; 30 M1-04; 31–32 M5-08/09. These are logical operations, not a mandate for separate JSON endpoints.
- [ ] M0 approval and input record complete.
- [ ] M1 browser-to-database slice verified and evidence committed.
- [ ] M2 authorization tests passed.
- [ ] M3 catalog and admin course flows passed.
- [ ] M4 enrollment, protected learning and integrity passed.
- [ ] M5 all remaining approved workflows passed.
- [ ] M6 visual requirements verified or exceptions approved.
- [ ] M7 acceptance, security and quality gates passed.
- [ ] M8 reproducible local installation and recovery verified.
9. Disclosures
Milestone ordering, contact-first slice, task boundaries, branch convention, filenames, test names, time allocation, route conflict recommendation, priority and parallelization are planning decisions introduced here, not additional approved features. The migration split is an execution proposal and must be reconciled with the approved final schema; contact_messages depends on users, while remaining domain tables follow later. The supplied reference SQL smoke-test claims are not Laravel integration results. Actual repository, remote, Stitch exports, final assets, executable SQL/seed files and permission/API contracts were not inspected because they were not supplied as standalone inputs. No code, migration, commit, push or test has been executed as part of this plan. The architecture is locked but the SRS/sitemap/design and database rules have outstanding validation; full two-day delivery cannot be guaranteed. Obtain owner approval for any deviation, and never treat a blocked or deferred item as completed.
