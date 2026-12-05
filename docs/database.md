NEXORA — Database Architecture Specification
Version 1.0 | 2026-12-04 | Physical design candidate — final full schema under review

## 5 December 2026 contact-slice approval and schema review

The owner approved all four required contact fields and their lengths, server
validation, rate limiting, a rolling 60-second identical-submission guard and
persistence. This independently unblocks a contact-only migration. The candidate
`contact_messages` table requires non-null name, email, subject and message;
the implementation adds a non-reversible digest and index for duplicate
checking. Its read timestamp is retained; the read actor FK is deferred until
the identity schema and authorization are implemented. Contact retrieval stays
fail-closed. Reference SQL remains a candidate and must not be executed as an
application migration.

The owner also approved account, enrollment, progress, search and file rules.
The remaining full schema is not finalized: PDF-only conflicts with the SRS's
required text materials, and category CRUD, password changes and reactivation
conflict with the existing screen/permission scope. See `business-rules.md`.

### Identity subset reviewed on 5 December 2026

The independent user migration implements the approved name and email limits,
unique normalized email, fixed `student`/`administrator` role domain and
versioned bcrypt-prehash format. It removes the candidate's remember-token and
email-verification assumptions. `session_version` is reserved for invalidating
previous sessions on deactivation; authentication and deactivation behavior
are not yet implemented. The model guards all mass assignment and hides hashes.
SQLite's built-in `lower` and `NOCASE` handle ASCII only; future account
validation must normalize consistently and test non-ASCII email behavior before
claiming complete uniqueness coverage. The legacy reference SQL below has not
been promoted to a final schema.
1. Authority and scope
Sources: supplied SRS v1.0 (sections 5, 10–13, 17, 20, 25–28, appendices A–C); supplied Technical Architecture v1.0 (sections 4.3–4.9, 6, 7, 11, 13, 18–19, 22 and approval record). The latter locks Laravel 13, PHP 8.4, SQLite, Eloquent, native file-backed sessions, local filesystem, file cache and synchronous operations. Its approval explicitly excludes pending business rules. No technology change is proposed. No quizzes, assignments, payments, instructor accounts, tenancy, email delivery or persistent audit dashboard.

Files: schema.sql is executable reference DDL for a fresh SQLite database; seed.sql is disposable fixture data; erd.md describes the model. Laravel migrations are the eventual authoritative deployment path. Do not run the reference SQL against the application database in addition to migrations. Final migration implementation is blocked by business-rule approval.
2. Entities, attributes and keys
Notation: PK primary key; FK foreign key; UQ unique; NN not null; optional means nullable. All IDs use SQLite INTEGER PRIMARY KEY AUTOINCREMENT, compatible with Laravel integer model IDs. Dates use UTC text in YYYY-MM-DD HH:MM:SS format; validate format at application layer. All seven tables have NN TEXT created_at, updated_at, default CURRENT_TIMESTAMP. Eloquent must update updated_at on writes; SQL defaults do not auto-update it.
Table	Attributes (in addition to id PK and common timestamps)	Purpose
users	name TEXT NN; email TEXT NN UQ NOCASE; password TEXT NN; role TEXT NN default student; deactivated_at TEXT optional; deactivated_by INTEGER optional FK users.id	Authentication, profile, eligibility
categories	name TEXT NN UQ NOCASE	Course classification candidate
courses	category_id INTEGER NN FK categories.id; title, description, instructor_name, duration TEXT NN; thumbnail_path TEXT optional; created_by, updated_by INTEGER NN FK users.id	Catalog metadata
learning_materials	course_id INTEGER NN FK courses.id; title, type TEXT NN; file_path TEXT optional UQ; text_content TEXT optional; position INTEGER NN; created_by, updated_by INTEGER NN FK users.id	Flat learning units candidate
enrollments	student_id INTEGER NN; student_role TEXT NN default student; course_id INTEGER NN FK courses.id; enrolled_at TEXT NN default CURRENT_TIMESTAMP; unenrolled_at TEXT optional; composite FK (student_id,student_role) to users(id,role)	Retained student-course association candidate
completions	enrollment_id, material_id, course_id INTEGER NN; completed_at TEXT NN default CURRENT_TIMESTAMP; composite FKs (enrollment_id,course_id) and (material_id,course_id)	Idempotent completion candidate
contact_messages	sender_name, sender_email, subject TEXT optional; message TEXT NN; read_at TEXT optional; read_by INTEGER optional FK users.id	Stored inquiry and read state


password and name follow Laravel authentication conventions. Do not expose password in serialization, logs or responses. No remember_token because persistent remember-me is not approved. duration is display text rather than assumed hours/minutes. No unique course title rule. Thumbnail nullable for missing-image fallback. Mandatory course fields, contact metadata fields, duration format, field length limits and material ordering are design candidates or unresolved, not approvals. SQLite NOCASE covers ASCII case folding only; normalize emails consistently in Laravel and define Unicode/email policy before release.
3. Relationships and referential actions
- Category 1:N courses; RESTRICT category deletion while referenced.
- Course 1:N materials; CASCADE only when course is eligible for hard deletion; dependent material policy pending Q-27.
- Student M:N courses via enrollments; student-only composite FK and course FK RESTRICT. The fixed student_role discriminator is intentional.
- Enrollment 1:N completions and material 1:N completions; composite FKs enforce same-course membership; both RESTRICT deletion. Course_id in completions is constrained redundancy, not an independent business value.
- User 1:N created/updated courses and materials, and 1:N deactivation/read actions; actor FK RESTRICT. Laravel verifies administrator authority; actor FKs alone do not prove it.
- Contact messages have no required user sender relation (public form).
See erd.md for Mermaid and cardinality details. No workspace isolation field because this is single-institution; resource ownership is enforced by Laravel policies, never by UI visibility alone.
4. Constraints and uniqueness
SQL enforces valid roles, student-only enrollment, required references, nonblank mandatory values, bcrypt-shaped password storage, positive integer position, exclusive PDF-vs-text payload, paired read/deactivation fields and unique associations. Password shape is not proof of a valid secure hash: use Laravel Hash::make and never accept hashes from clients. Seed sentinels must not authenticate. Email format and canonicalization, file path validity, actual PDF structure, authorization, UTC timestamps and chronology are application responsibilities. Use allowlisted input fields; role is assigned by server and fixed by trigger. No arbitrary maximum lengths are claimed approved.
Unique key	Reason/status
users.email	Candidate normalized login identifier; pending Q-31
categories.name	Candidate classification uniqueness
users(id,role)	Parent key for student-only composite FK
learning_materials.file_path	Prevent shared PDF ownership; NULL allowed for text
learning_materials(id,course_id)	Parent key for completion integrity
enrollments(student_id,course_id)	Candidate one retained association per pair; stronger than active-only uniqueness
enrollments(id,course_id)	Parent key for completion integrity
completions(enrollment_id,material_id)	Prevent repeated completion inflation


All table PKs are unique. No uniqueness on course titles or contact messages; ordering ties use id. Triggers prohibit role changes and hard deletion of users, messages and enrollment associations. The enrollment trigger is a conservative candidate, not final retention policy. No SQL trigger grants access or enforces authenticated actor identity. Pending mutations must fail closed in services.
5. Indexes and workload
Index	Query
idx_users_role_status(role,deactivated_at,id)	Student list/count and active status
idx_users_deactivated_by(deactivated_by)	Actor reference lookup
idx_courses_category(category_id,id)	Category filter and category deletion checks
idx_courses_created_by / updated_by	Audit FK lookups
idx_materials_order(course_id,position,id)	Ordered materials and course lookup
idx_materials_created_by / updated_by	Audit FK lookups
idx_enrollments_course(course_id,unenrolled_at,id)	Monitoring and course deletion checks
idx_enrollments_student(student_id,unenrolled_at,id)	Student dashboard
idx_completions_material(material_id,course_id)	Reverse material relationship
idx_messages_read(read_at,created_at,id)	Unread count and message list
idx_messages_read_by(read_by)	Actor reference lookup


PK and UNIQUE constraints create their own indexes; avoid duplicate explicit indexes. Parameterize search with Eloquent; escape LIKE metacharacters when literal matching is intended. Leading-wildcard substring search may scan rows even with B-tree indexes; small demo catalog does not justify FTS5 or external search. Approved architecture suggests title, description, instructor and student name/email search; exact matching/fields pending. Use eager loading and bounded pagination if approved. Candidate load: 6–8 courses confirmed; 50 students and 5 PDFs/course illustrative only. Benchmark actual hardware, use EXPLAIN QUERY PLAN for growth.
6. Audit fields and lifecycle
All tables have timestamps; courses/materials have created_by and updated_by; deactivation has actor/time; messages have read actor/time; enrollment has enrollment/unenrollment time; completions have completion time. User self-edits identify owner via user id; admin profile edits are not fully attributable from row timestamps and should be logged appropriately. No persistent audit-event table because architecture section 11 leaves it pending. Use Laravel local logs for appropriate security/operational events without passwords, session IDs, full message content or file contents. These fields are not a complete immutable audit trail.

No generic deleted_at column or Eloquent SoftDeletes trait. Student deactivation preserves records and is not deletion. Candidate unenrollment sets unenrolled_at; reactivation clears it, preserving completions but not every historical enrollment period. A complete timeline would require an approved schema change. Contact messages are retained; no delete feature. Eligible courses may be physically removed only if no enrollment records exist under the conservative candidate. Material removal with completions is restricted; other material removal remains permission-gated pending Q-34. No automatic retention or purging rules; retention/export/privacy obligations remain open, no new UI. Use fictional data only.
7. Normalization
1NF: atomic fields, no CSV enrollment/material lists or serialized relationship arrays. 2NF: link tables hold attributes describing their association. 3NF logical model: categories separate, instructor is a scalar metadata value (no instructor entity), user account shared across roles, materials and completions separate. Physical exceptions are intentional constrained redundancy: enrollments.student_role enables a student-only FK; completions.course_id enables two same-course composite FKs. Therefore this is a 3NF-target logical design, not strict 3NF in every physical table. No stored progress percentage, duplicate student name in enrollments, derived dashboard counters or cached read boolean. Read state is read_at IS NOT NULL; enrollment activity is unenrolled_at IS NULL; account eligibility is deactivated_at IS NULL under candidate rules.
8. Transaction and authorization strategy
Set DB_CONNECTION=sqlite, DB_FOREIGN_KEYS=true, file sessions/cache and sync queue. Ensure foreign_keys=ON on every connection outside transactions; configure bounded busy_timeout (5000 ms proposed), optionally WAL after local testing. SQLite has one writer; do not assume SELECT FOR UPDATE locks rows. Keep writes short; use Laravel transactions and constraints, acquire write lock before read-check-write where necessary using a tested SQLite-compatible transaction strategy; retry bounded transient busy failures, not validation errors. Test real separate connections for race conditions.
- Enrollment: authenticate eligible student; verify course; insert association in transaction; handle unique conflict safely. Unenroll/reactivate only under separately approved rules.
- Completion: verify active authorized enrollment, same course, material, ownership and approved unit definition inside transaction; insert idempotently using unique association; never trust client percentages. Candidate formula completed/total × 100; zero-material 0%, rounding and first incomplete ordered material are pending. No completion reversal until approved.
- Course deletion: authorize admin, check enrollment existence, delete transactionally; FK restriction resolves race with enrollment; retain data on failure. Course deletion with historical enrollments blocked pending decision.
- PDF: validate content, MIME and size (10 MB proposed); stage private file with generated safe path, save metadata transactionally, compensate on failure; after successful database deletion remove corresponding files, log failures and reconcile manually. Never delete a file before database commit. Local files are not transactional with SQLite. Private PDF references are relative to configured private disk, never public URLs. Thumbnail reference is relative to permitted public disk/static assets, subject to catalog visibility. No public private-material symlink. Do not expose storage paths to clients.
- Contact read: set read_at/read_by once with authorized admin; repeated request preserves initial actor/time. Sender field policy pending. Role, profile allowlist, protected materials, session invalidation and guest access are Laravel policy decisions. Deny unresolved permissions.
9. Seed requirements
seed.sql creates three fictional accounts, three candidate categories, six courses, seven text materials, two example enrollments, one completion and one contact inquiry. All email domains are example.invalid. Fixed IDs are for a fresh disposable database only, not a production seeder. SQL is intentionally not rerunnable: a second execution fails on uniqueness instead of overwriting records; rollback on error. Passwords are intentionally unusable bcrypt-shaped sentinels; no default usable password is shipped. Before login, controlled Laravel seeder must replace each sentinel using Hash::make with locally supplied credentials (do not commit secrets); block login for sentinels. Provision predefined admin without public admin registration. Use Laravel factories for tests. Actual sample PDF files and thumbnail assets were not provided; seed SQL does not fabricate references. Laravel demo seeder must copy licensed/original PDFs to private storage, verify existence and insert matching metadata, and supply thumbnails before SRS demo acceptance. Demo enrollments and completions are hypothetical fixtures for the pending model, not authorization to activate those workflows.
10. Migration strategy
1. Approve pending rule register below; revise schema and seed if needed.
2. Set up Laravel SQLite connection and create empty database/database.sqlite; keep live DB, .env, logs and sessions out of Git. Remove/adapt unneeded default Laravel migrations for sessions, password resets, cache and jobs; retain Laravel migration ledger managed by Artisan.
3. Create migrations in dependency order: users (self FK), categories, courses, learning_materials, enrollments, completions, contact_messages; indexes and triggers after tables. Use Schema Builder where it produces equivalent constraints; use DB::statement for SQLite-specific CHECKs/composite constraints/triggers where required. Preserve exact constraint semantics and names. Eloquent models use explicit fillable/hidden casts/relationships; Enrollment and Completion use surrogate id PKs, not composite model PKs.
4. Implement seeders in dependency order, using local credentials and real assets, then optional demo fixtures. Run php artisan migrate --seed on a fresh local database. Repeated Laravel seeder runs should use safe stable identifiers or refuse nonempty demo DB, never overwrite real credentials.
5. Rollback order: drop triggers then contact_messages, completions, enrollments, learning_materials, courses, categories, users. For SQLite table rebuilds use tested transactional migration steps, preserve data, run foreign_key_check and integrity_check; never disable FK enforcement casually. Back up before destructive changes. No migrate:fresh on valuable data.
6. Backup DB and private/public uploaded media as one consistent set while application stopped or using SQLite supported backup with coordinated media snapshot. Test restore; frequency/retention pending. Use manual commands, no worker.
7. PHPUnit tests on separate temporary SQLite and fake filesystem. Compare migrated schema with reference DDL constraints and indexes; validate fresh install, rollback/reapply, concurrent writes, failure compensation, ownership, protected access, deactivation, idempotency and persistent restart. Do not mark Laravel integration tested until run.
11. Approval register and blockers
Decision	Candidate / safe interim state
Q-01, PRG-06 learning units	Flat PDF/text materials; block completion workflow until approved
Q-04, ENR-07/09 enrollment lifecycle	Single retained association, no duplicate, preserve progress, revoke access; pending
Q-05 historical course deletion	Block any referenced course conservatively
Q-14/17/18/28/33 progress	First incomplete, 0% for empty, rounded percentage; changes/reversal/full completion unresolved
Q-06/07/19/20 profile and access	Name/email candidate; guest browsing, reactivation, existing session invalidation pending; deny unresolved access
Q-08/21/22/27/34 files	Private authorized PDFs, proposed 10 MB, thumbnails local, cascade eligible course materials; viewer/edit/delete policy pending
Q-23 categories	Predefined categories, no category CRUD
Q-24/25/26/31 contact and validation	Contact sender metadata optional in SQL pending mandatory fields; email uniqueness candidate; field lengths/search behavior pending
Q-13/16/32 metrics/security	Actual counts, credential initialization, password policy, session lifetime, retention and backups pending
Audit history	Row timestamps/actor fields plus local logs; no audit-event feature


12. Verification and limitations
Reference SQL and seed executed successfully on Python SQLite 3.46.1; foreign_key_check empty. Verified six courses, duplicate enrollment/completion rejected, non-student enrollment rejected, cross-course completion rejected, enrolled course deletion rejected, eligible course deletion cascades to materials. These are SQL-level smoke tests, not Laravel/PHPUnit or concurrency tests. Database design decisions made here without explicit business approval include integer IDs, normalized category table, candidate uniqueness and lifecycle, material sequence, contact nullability, constraints, index set, conservative deletion and actor metadata. Approve or revise before final migrations. No real application code, working demo credentials or actual sample PDFs are delivered by these four files.
