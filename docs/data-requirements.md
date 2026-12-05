NEXORA — Data Requirements
Path: docs/data-requirements.md
Version: 1.0 — Draft pending validation
Date: December 4, 2026
Project: Online Course Management System (OCMS)
Sources: SRS v1.0 and Role & Permission Matrix v1.0, both draft. References below use their requirement and open-question identifiers.
1. Scope and conventions
This document defines logical data, integrity and access requirements. It does not select a database, storage engine, schema, SQL, authentication mechanism or indexing implementation.
- Confirmed (C): supported by the supplied SRS.
- Derived (D): necessary logical constraint supporting confirmed functionality, not a physical design commitment.
- OPEN QUESTION (OQ): unapproved rule or field; see section 10. Do not treat it as an approved requirement.
- Identifiers are opaque logical identifiers; Text, Boolean, DateTime, Enum, Decimal, Integer and Reference are conceptual types only. No field lengths, identifier formats or storage representations are selected.
- Unknown authorization is denied, consistent with the permission matrix. Unresolved business operations must not silently choose destructive behavior.
- Only Student and Administrator are authenticated roles. Guest is an access state; System is internal execution, not an account role. Instructor names are course metadata.
- No quizzes, assignments, assessments, grades, certificates, video lessons, nested modules, payments, orders, subscriptions, outbound email, advanced analytics or additional account roles are in scope. No entities are needed for those features.
2. Logical entities and attributes
The seven conceptual entities in SRS §13.2 are retained. Category may be a value rather than a separate stored entity. Progress is a logical association whose exact target remains unresolved. Audit and authentication context are discussed separately, not assumed to be approved persistent entities.
2.1 User Account
Purpose: identify students and the predefined administrator, support authentication, student profile and deactivation. Sources: STU-01–03, ADM-08–10, AUTH-01–10, DB-08, DB-12.
Attribute	Logical type	Requirement
account_id	Identifier	Required, unique (D)
full_name	Text	Required for student registration; nonblank (C/D); administrator requirement open
email	Text	Required for student registration; valid email format (C/D); uniqueness and administrator identifier rules OQ-01
credential_representation	Protected credential value	Required for password authentication; non-reversible, never plaintext (D)
role	Enum	Required; Student or Administrator only (C)
account_status	Enum	Required logical account eligibility state (D); active/deactivated are semantic states, exact lifecycle OQ-03


Registration collects a password as input, not a plaintext persisted attribute. Profile information belongs to the account; no separate profile entity is required by the sources. Editable fields remain OQ-02. No public administrator creation or runtime role assignment.
2.2 Course
Purpose: store course metadata for catalog, details and administration. Sources: CRS-01–08, ADM-03–05, SRC-01–04.
Attribute	Logical type	Requirement
course_id	Identifier	Required, unique (D)
title	Text	Supported (C); mandatory/unique/length rules OQ-04
description	Text	Supported (C); mandatory/length rules OQ-04
thumbnail_reference	Asset reference	Supported (C); storage, requiredness and validation OQ-05
instructor_name	Text	Supported (C); no instructor account; validation OQ-04
category	Category reference or Text	Supported (C); representation and requiredness OQ-06
duration	Duration value	Supported (C); text versus numeric/unit representation, allowed values and requiredness OQ-04


No publication, draft, approval, pricing or archival status is specified. Do not introduce those fields as business requirements.
2.3 Category
Purpose: classify courses and enable category filtering (CRS-05, SRC-02, §13.2).
Attribute	Logical type	Requirement
category_id	Identifier	Conditional on independent entity; unique if used (D/OQ-06)
category_name	Text	Classification value (C); naming, uniqueness and allowed values OQ-06


Standalone category administration is not authorized. A predefined value set or category attribute may satisfy this requirement without a separate entity.
2.4 Learning Material
Purpose: represent protected PDF and text learning content attached to a course (LRN-01–08, ADM-06–07).
Attribute	Logical type	Requirement
material_id	Identifier	Required, unique (D)
course_id	Reference → Course	Required, valid course (D)
material_type	Enum	Required; PDF or Text only (C/D)
pdf_reference	Protected file reference	Required for PDF content if stored separately (D); actual binary/storage representation OQ-07
text_content	Text	Required content for Text type (D); formatting/length rules OQ-07
title	Text	OPEN QUESTION OQ-08; proposed display metadata
sequence	Integer	OPEN QUESTION OQ-08; proposed ordering metadata


PDF and Text are distinct logical content variants. A PDF requires valid PDF content; a Text material requires text content. Neither may be represented by an unrelated executable payload. Whether ancillary descriptions coexist with either variant is undefined. File name, size, media type, checksum and version metadata are not finalized. Do not assume that material itself is the completion unit.
2.5 Enrollment
Purpose: represent a student's enrollment in a course (ENR-01–09, ADM-11).
Attribute	Logical type	Requirement
enrollment_id	Identifier	Required, unique (D)
student_id	Reference → User Account	Required; referenced account must have Student role (D)
course_id	Reference → Course	Required, valid course (D)
enrollment_status	Enum	OPEN QUESTION OQ-09; only needed if lifecycle model retains states
enrolled_at	DateTime	OPEN QUESTION OQ-09/OQ-16; proposed timestamp
unenrolled_at	DateTime	OPEN QUESTION OQ-09; relevant only if historical data is retained


Enrollment is immediate; no payment, approval or administrator-created enrollment. A current enrollment must be distinguishable logically from an unenrolled association, but the representation is not decided. Uniqueness of active student/course pairs is proposed, not approved.
2.6 Learning Progress / Completion
Purpose: persist manual completion and support automatically calculated progress and Continue Learning (PRG-01–07, STU-08–10).
Attribute	Logical type	Requirement
completion_id	Identifier	Logical unique identity (D); may be composite, physical design open
student_id	Reference → User Account	Required logical owner; may be inferred through enrollment (D)
course_or_enrollment	Reference	Required logical learning association (D); exact reference OQ-10
learning_unit_reference	Reference	Required if completion is unit-based; target type OQ-10
completion_information	Boolean or equivalent state	Required logical completion fact (C/D); representation and reversal OQ-11
completed_at	DateTime	OPEN QUESTION OQ-11/OQ-16


Calculated progress (Decimal percentage if that presentation is approved) and Continue Learning destination (Reference) are derived outputs, not necessarily stored attributes. No client may submit an authoritative calculated percentage. The exact unit, formula, weighting, precision, rounding, ordering and persistence strategy remain open. A separate lesson entity is not approved.
2.7 Contact Message
Purpose: store public inquiries and administrator-managed read state (CNT-01–07, ADM-12–13).
Attribute	Logical type	Requirement
message_id	Identifier	Required, unique (D)
message_content	Text	Required nonempty message (C/D)
read_status	Boolean or equivalent Enum	Required logical read/unread state (D); initial state not explicitly approved, OQ-12
sender_name	Text	OPEN QUESTION OQ-12; proposed field
sender_email	Text	OPEN QUESTION OQ-12; proposed field; validate email if approved
subject	Text	OPEN QUESTION OQ-12; proposed field
submitted_at	DateTime	OPEN QUESTION OQ-16


Public submission does not require an account association. No sender inbox, message edit, delete, email reply or mark-unread operation is authorized. An account link, if ever needed, requires approval.
2.8 Conditional supporting data (not approved persistent entities)
- Authentication context: verified account identity, role, validity and termination semantics are logically required. Session/token identifiers, issued/expiry/revocation timestamps and persistent session storage depend on OQ-03/OQ-13 and later architecture. Logout ends the applicable context. No session-listing feature is authorized.
- Audit Event: proposed in permission matrix §5; not approved SRS scope. See section 6 and OQ-17.
- Files/assets: course thumbnails and protected PDFs require retrievable content/references; storage layout and whether a separate asset record is needed are OQ-05/OQ-07. No general asset-management entity is approved.
- Dashboard statistics: derived read outputs, no independent report or analytics-history entity required. Final metrics and source rules OQ-14.
3. Relationships and cardinality
Relationship	Cardinality	Reason / qualification
User Account (Student) → Enrollment	1 to 0..many	Student may have no courses or enroll in several; each enrollment belongs to exactly one student
Course → Enrollment	1 to 0..many	Course may have no students or many; every enrollment belongs to one course
Student ↔ Course	Many-to-many via Enrollment	Represents independent student/course association; repeat enrollment lifecycle OQ-09
Course → Learning Material	1 to 0..many	A course may contain no materials or multiple attached PDFs/text items; each material belongs to one course
Category → Course	1 to 0..many if independent	Course classification/filtering; single category is the SRS logical attribute; requiredness and model OQ-06
Student → Completion	1 to 0..many (logical)	Personal completion facts; owner may be derived through enrollment
Course → Completion	1 to 0..many (logical)	Completion must relate to the correct course; direct versus indirect link OQ-10
Enrollment → Completion	Conditional 1 to 0..many	Applicable if completions are enrollment-scoped; history/re-enrollment OQ-09–10
Learning Material → Completion	Conditional 1 to 0..many	Applicable only if each PDF/text material is approved as a unit; OQ-10
Contact Message → User Account	No required relationship	Guest can submit; account association not specified


Admin management does not imply ownership of each managed record. No instructor, institution or workspace entity has been approved. Category and completion cardinalities must be revisited if their unresolved models change.
4. Integrity constraints and lifecycle
All constraints must be enforced by authoritative server-side operations regardless of UI. Sources: DB-01–12, AZ-01–11, INT-01–09, SEC-01–20, relevant EDGE cases.
ID	Constraint	Status / traceability
DR-01	Every stored logical record is uniquely identifiable; references resolve to valid records.	D; DB-02–06
DR-02	Required fields reject missing/invalid values and whitespace-only input where applicable.	D; EDGE-12–14; lengths OQ-04/OQ-15
DR-03	Student registration must collect name, valid email and password; role assigned as Student by trusted logic. Reject privilege injection.	C/D; AUTH-01,10; SEC-19
DR-04	Only Student and Administrator roles accepted; unknown roles denied. No runtime role changes.	C/D; AZ-01–03; EDGE-98; matrix §4
DR-05	Credentials non-reversible and never exposed to application readers or stored as plaintext; login must verify correct role and eligibility.	C/D; DB-08; SEC-11; INT-09
DR-06	Only approved profile fields can be changed by owner or authorized admin; credentials and roles are not editable via profile operations.	C/D; matrix OQ-06; OQ-02
DR-07	Admin can deactivate student accounts; no permanent student deletion. Enforce deactivation restrictions; deny uncertain protected access.	C/D; ADM-10; DB-12; OQ-03
DR-08	Enrollment requires authenticated Student, own identity and existing course; no payment/approval; admin cannot enroll on behalf of student.	C/D; ENR-01–04; matrix §3.9
DR-09	Student may unenroll only own current enrollment; missing/noncurrent association must not alter unrelated records.	C/D; STU-12; EDGE-39; storage lifecycle OQ-09
DR-10	Prevent unintended duplicate records on retry; exact active-enrollment uniqueness and re-enrollment policy remain open.	D; EDGE-83; ENR-07 is assumption; OQ-09
DR-11	Course permanent deletion allowed only when no enrollments exist. Deny with historical/cancelled records pending clarification or unsafe dependent handling.	C plus matrix conservative posture; ADM-05; OQ-09/OQ-18
DR-12	Enrollment creation and course deletion cannot race into orphan records or prohibited deletion; check condition at mutation.	D; EDGE-38,59
DR-13	Each material belongs to existing course and has approved type/content; PDF must pass content validation, not extension alone. Reject non-PDF and empty files; reject detected corruption per agreed rules.	C/D; LRN-03,08; SEC-17–18; EDGE-64–68; OQ-07
DR-14	No usable material record pointing at incomplete/failed upload; missing stored content handled as unavailable, not success.	D; EDGE-69–73
DR-15	Authorize protected material metadata, text and file bytes before access. Student eligibility and post-unenrollment revocation unresolved; fail closed until verified.	C/D; AZ-09; matrix OQ-11; OQ-19
DR-16	Completion must reference student's own valid authorized association and approved unit belonging to the same course. No cross-course/cross-owner completion.	D; DB-05–06; AZ-04; OQ-10
DR-17	Repeated completion requests cannot inflate progress; effective completion counted at most once per approved scope/unit, even with concurrent retries.	D; PRG-07; INT-08; EDGE-45
DR-18	Progress calculated from approved facts; no invalid results, division by zero or fabricated destination; destination must exist and be authorized.	C/D; PRG-02; EDGE-44,50,53; OQ-11
DR-19	Valid contact submission persists message; invalid/empty content rejected; repeated mark-read requests preserve read state.	C/D; CNT-02–05; EDGE-113–118; OQ-12
DR-20	No unauthorized writes, orphan references or inconsistent partial records after failure. Confirm persistence before reporting success; reconcile uncertain outcomes after reconnect.	D; DB-09–10; EDGE-88–92
DR-21	Text/input handled safely; no unintended executable content or injection; secrets excluded from responses.	D; SEC-14–18
DR-22	Dashboard counts cannot be fabricated, negative or reported as valid when retrieval fails; empty valid count can be zero.	D; EDGE-11,77,99; metric definitions OQ-14
DR-23	Demonstration student and instructor information fictional; local persistent records survive normal restarts.	C; CTN-04–06,10; DB-01


4.1 Status transitions
Object	Confirmed logical transition	Unresolved / denied
Account	Eligible student → deactivated, by admin	Initial status representation, login/session restrictions and reactivation OQ-03; no role change or permanent delete
Enrollment	Not currently enrolled → enrolled immediately; own current enrollment → unenrolled	Physical removal versus retained state, repeats and re-enrollment OQ-09; no pending approval/payment state
Completion	Not complete → complete by authorized student; complete → complete on repeated request	Reversal, reset, unit identity and lifecycle OQ-10–11
Contact message	Mark as read; read → read on retry	Initial unread state OQ-12; no read → unread operation
Course	Create, edit, eligible permanent delete	No approved publication/archival state; dependent deletion OQ-18
Material	Valid PDF upload; valid text create/edit	PDF replacement, individual material removal OQ-07/OQ-18; deny until approved
Authentication context	Valid login → authenticated access; logout/expiry → no further applicable access	Lifetime, persistence and deactivation invalidation OQ-03/OQ-13


These are semantic transitions, not finalized enum literals or physical state machines.
4.2 Referential rules on deletion
Parent/operation	Required handling
Student account deletion	Prohibited in current application; deactivation is not deletion. Preservation details OQ-03/OQ-20.
Course deletion	Block with existing enrollments. Historical/cancelled associations OQ-09. If eligible, associated materials/files/progress must be handled without orphans; cascade, restriction or other cleanup policy OQ-18. Deny if safe handling is undefined.
Category removal	No approved independent delete operation; if future approved, course reassignment/restriction policy OQ-06.
Enrollment removal	Unenrollment approved, physical deletion not selected; dependent completion history OQ-09–11. No independent delete permission.
Material removal/replacement	Denied pending OQ-07/OQ-18. Completion and file-reference effects unresolved.
Contact message deletion	Excluded from application; retention/privacy disposal policy separately OQ-20.
Audit/asset deletion	Not approved as independent runtime operations; OQ-17/OQ-18/OQ-20.


5. Historical data, archival and ownership
5.1 History policy
Data	Confirmed behavior	OPEN QUESTION
User accounts	Persist; admin deactivation supported; no permanent student deletion feature	Whether prior values/status history retained; record preservation and reactivation OQ-03/OQ-20
Courses	Edits persist; eligible permanent deletion supported	Course version history, prior metadata and archive policy OQ-18/OQ-20
Categories	Current classification supported	Historical category names/reassignment OQ-06
Materials	Current content persists	Versions, replacement, file history and completion impact OQ-07/OQ-11/OQ-18
Enrollment	Records persist during normal usage; unenrollment supported	Historical periods, cancelled records, dates and re-enrollment identity OQ-09
Completion	Persists across restarts; repeats cannot inflate progress	Retention after unenrollment/re-enrollment, edited units and reversal OQ-11
Contact messages	Persist and retain read state; application delete excluded	Read-state history, retention and disposal OQ-12/OQ-20
Audit events	No approved log storage	Event set and retention OQ-17


No append-only business history, soft-delete timestamp, archive flag or automated purge is confirmed. Deactivation must not be equated with generic soft deletion. Unenrollment must not be assumed to erase history. No order-price or payroll history applies to this project. Do not overwrite or remove potentially required historical records through an unapproved lifecycle operation.
5.2 Ownership and tenant/workspace isolation
NEXORA is a single institutional platform in the supplied scope (SRS §1,3–4; matrix §4 rule 6). There is no approved tenant ID, workspace entity, tenant membership or cross-tenant administrator. The institution's identity is unresolved (OQ-21). Do not invent a tenancy schema.
Record	Logical ownership and access boundary
User Account	Student owns own profile; admin may view/search permitted student fields; credentials never exposed.
Course / Category	Platform-managed catalog data; admin management, student catalog read; guest catalog denied pending OQ-19.
Learning Material	Platform-managed, scoped to parent course; admin management and verified student eligibility only.
Enrollment	Student owner via student_id; own student access only; authorized admin monitoring across platform.
Completion	Student owner directly or through enrollment; admin individual progress access denied pending OQ-14.
Contact Message	Platform inquiry; public submission only; admin management, no sender retrieval.
Auth context	Bound to authenticated account; applicable own logout; no cross-account access.
Audit Event (conditional)	Security-controlled data, not ordinary student/admin records; no runtime access approved.


Resolve owner identity from verified authentication, not request-provided owner IDs. Scope reads, writes, counts, searches, joins and file retrieval before returning any data. Validate both owner and parent associations. Never fetch another student's private data merely because an identifier is known. Internal system execution inherits the initiating authorized operation, except narrowly scoped approved calculations.

Workspace rule: no operation is authorized to access another workspace's data. In the current single-platform model there are no workspace records to query across. If multi-tenancy is approved later, every tenant-owned record and dependent reference must be tenant-scoped; all reads, joins, mutations, aggregates, files and exports must enforce trusted tenant context, with cross-tenant access denied. This is a future design condition, not approval to add tenants (OQ-21).
6. Audit and ownership attributes
Business ownership is mandatory for enrollment/completion; creator identity is not a substitute for ownership. SRS §13.4 proposes timestamps, and permission matrix §5 proposes audit logging. Neither defines mandatory persistent audit fields.
Proposed attribute	Type	Meaning / status
created_at	DateTime	Creation time; OQ-16
created_by	Actor reference or actor marker	Verified initiating account or guest/setup/system marker where applicable; OQ-16
updated_at	DateTime	Latest successful mutation time; OQ-16
updated_by	Actor reference or actor marker	Verified actor responsible for latest mutation; OQ-16


Applicability if approved: account (registration/setup and profile/deactivation), course (admin create/edit), category (authorized provisioning if independent), material (admin upload/text edit), enrollment (student enroll/unenroll), completion (student marks complete), contact message (guest/authenticated submit, admin marks read). Guest submissions cannot require a valid account creator. Time zone, clock source, nullability, setup identity and whether immutable records need update fields remain open. Values must come from trusted execution if adopted, not client claims.
6.1 Proposed Audit Event model — OPEN QUESTION OQ-17
Field	Logical type
event_id	Identifier
occurred_at	DateTime
actor_id_or_marker	Account reference or guest/system/setup marker
actor_role	Role/actor classification
operation	Text or Enum
resource_type	Text or Enum
resource_id	Optional logical identifier (may be absent on rejected requests)
outcome	Enum (success/failure/denial, final vocabulary open)
sanitized_reason	Text
correlation_id	Identifier


Proposed event coverage from permission matrix §5: registration and privilege rejection; login/logout; authorization denial; profile updates; admin student access/search/update/deactivation; course create/edit/delete (including blocked deletion); PDF upload and text create/edit; protected material access; enrollment/unenrollment; completion; contact submission and admin message access/read-state change; admin enrollment/statistics access; unexpected roles; security-relevant persistence failures; privileged account initialization if approved.

If approved, logs should be append-only for authorized recording, not editable/deletable by ordinary actors; no password, credential representation, session secret, raw file content or full message body in events. Resource identifiers must remain interpretable without forcing deletion of audit history when target is deleted; exact referential policy open. Log access, tamper protection, retention, failure policy and storage must be approved. No audit UI, log-writing grant or external monitoring system is assumed.
7. Volume and principal query requirements
Only approved numerical data volume: 6–8 demonstration courses across multiple categories. A predefined admin account and fictional student accounts, sample PDFs and text materials are required. The number of students, categories, materials per course, messages, enrollment records, completion records and concurrent users is unspecified. File sizes, growth, retention, response targets and storage budgets are OPEN QUESTION OQ-22. Local deployment and a two-day schedule are not capacity estimates.
Entity	Known volume / growth driver	Principal queries and lookup predicates (not index definitions)
User Account	Predefined admin; student count unknown	Authenticate by approved identity and role; own account by ID; admin student search/list and student status counts
Course	6–8 demo courses; future count unknown	Catalog, search/filter by approved fields/category; detail by ID; admin management; count and deletion eligibility
Category	Multiple categories, count unknown	Allowed classification values and category-filtered course lookup
Learning Material	Sample PDFs/text, count and bytes unknown	Materials by course; authorized material by ID and parent; resolve protected file; ordered retrieval only if ordering approved
Enrollment	Driven by student/course participation and history policy	Own current courses by student; enrollment eligibility by student/course; admin monitoring; existence check by course; approved counts
Completion	Driven by learning-unit count and enrollment participation	Own completion facts by student/course or enrollment; effective completion lookup; count/derive progress; Continue Learning selection if approved
Contact Message	Driven by submissions	Admin list/detail; read-state update by ID; unread count if approved
Auth context (conditional)	Driven by login/session policy	Validate current context; terminate on logout; account invalidation if approved
Audit Event (conditional)	Driven by approved event frequency and retention	Restricted lookup by actor/resource/time/outcome only if reader/use cases approved


Logical search candidates: course title, potentially description/instructor; student name/email. Case-insensitive partial matching, search field sets, sorting, pagination and combined filter semantics are proposals (OQ-15). All queries must preserve permission boundaries; indexes later follow approved predicates and measured workloads. No index selection or assumed performance target here.

Conditional volume reasoning (not forecasts): enrollment count depends on students × courses if only one retained association per pair is approved; history could increase that count. Completion count depends on eligible associations × completable units if that model is approved. PDF binary volume depends on file count and file sizes. None of these imply an approved maximum.
8. Personal data retention, export and deletion
Data class	Current scope	Retention/export/deletion decision
Name/email/account status	Student profile and authorized admin access	Duration, correction workflow and privacy disposal OQ-20; no general export or permanent student deletion feature
Credential representation/auth context	Authentication only	Credential/session lifetime and invalidation OQ-03/OQ-13; no credential export or disclosure
Enrollment/completion	Private student learning activity; admin enrollment monitoring	History, expiry, deletion/anonymization and re-enrollment OQ-09–11/OQ-20; no export approved
Contact message/sender details	Admin-only inquiry management	Sender fields OQ-12; retention and privacy disposal OQ-20; no message delete/export feature
Audit metadata (conditional)	Not approved	Retention, access, disposal and redaction OQ-17/OQ-20
Backups/local copies	Persistent local operation required	Backup frequency, recovery, access, retention, secure disposal OQ-20


Demo student information must be fictional. No approved personal-data export, self-service account deletion, anonymization or automatic retention workflow exists. PDF viewing/downloading is a separate unresolved learning-access decision, not personal-data export. Do not infer indefinite retention from the absence of a delete feature. Applicable privacy jurisdiction, responsible party, real-data use and external request handling are not provided; no legal compliance conclusion is made. Before any real personal data is used, these decisions need approval. Project source-code delivery is distinct from delivery of personal data or credentials.
9. Mermaid ER diagram
The diagram depicts logical associations, not tables. Category is shown conditionally as an independent entity. Completion links to Account and Course are logical ownership/association links and may be indirect. Enrollment-scoped and material-scoped alternatives are deliberately not asserted as mandatory relationships.
```mermaid
erDiagram
    USER_ACCOUNT ||--o{ ENROLLMENT : "student participates"
    COURSE ||--o{ ENROLLMENT : "receives"
    COURSE ||--o{ LEARNING_MATERIAL : "contains"
    CATEGORY |o--o{ COURSE : "classifies if separate"
    USER_ACCOUNT ||--o{ LEARNING_PROGRESS : "owns logically"
    COURSE ||--o{ LEARNING_PROGRESS : "scopes logically"

    USER_ACCOUNT {
        identifier account_id
        text full_name
        text email
        protected_value credential_representation
        enum role
        enum account_status
    }
    COURSE {
        identifier course_id
        text title
        text description
        reference thumbnail_reference
        text instructor_name
        value category
        duration duration_value
    }
    CATEGORY {
        identifier category_id
        text category_name
    }
    LEARNING_MATERIAL {
        identifier material_id
        reference course_id
        enum material_type
        reference pdf_reference
        text text_content
    }
    ENROLLMENT {
        identifier enrollment_id
        reference student_id
        reference course_id
    }
    LEARNING_PROGRESS {
        identifier completion_id
        reference student_owner
        reference learning_association
        value completion_information
    }
    CONTACT_MESSAGE {
        identifier message_id
        text message_content
        boolean read_status
    }
```
Conditional alternative relationships, subject to OQ-10: Enrollment 1 → 0..many Completion if enrollment-scoped; Learning Material 1 → 0..many Completion if flat materials are approved; otherwise define the approved unit before adding its relationship. The SRS also proposes simple lessons or whole-course completion as alternatives; none is selected here. The optional category edge represents unresolved requiredness, not an approved nullable field. Contact Message is standalone. Audit and authentication persistence are omitted because their storage is unapproved.
10. Open-question register
All entries below are unresolved; proposed choices must not be treated as approval. SRS Q identifiers and permission matrix OQ identifiers refer to their respective source documents.
ID	OPEN QUESTION	Source / impact
OQ-01	Must student emails be unique, case-normalized, globally unique across roles, and how are duplicate emails handled? What identifier authenticates the predefined admin?	SRS Q-31–32, AUTH; matrix OQ-08,23; account identity
OQ-02	Which fields can students and admins edit, and what validation applies?	Q-06,25; matrix OQ-06
OQ-03	What initial account status, deactivation restrictions, record preservation, existing-session behavior and reactivation are approved?	§10.3, Q-19–20; matrix OQ-07,09
OQ-04	Which course fields are mandatory? What lengths, title uniqueness and duration type/unit/range apply?	§5.2, Q-25, EDGE-63
OQ-05	How are thumbnails supplied, stored, validated and replaced? Size, requiredness, reference lifecycle and permissions?	Q-22; matrix OQ-04
OQ-06	Category value versus separate entity; predefined values versus management; requiredness, uniqueness, case, removal and reassignment?	Q-23, §13.2; matrix OQ-05
OQ-07	PDF storage, file validation, maximum size, metadata, corruption checks, viewing/download, replacement; text format and length?	Q-08,21,34; matrix OQ-12–13
OQ-08	Are material titles, ordering or other metadata required?	§13.4; Q-01,14
OQ-09	Duplicate active enrollments, retained versus removed enrollment, status/date vocabulary, re-enrollment identity, historical/cancelled records and course deletion?	ENR-07, Q-04–05, §13.6; matrix OQ-03,10
OQ-10	What is a completable unit (material, simple lesson or course)? Is completion scoped to enrollment or student/course, and what is its unique logical key?	Q-01, Appendix C; matrix OQ-14
OQ-11	Formula, rounding, zero-unit progress, reversal, completion timestamps, changes to materials, history after unenrollment/re-enrollment, Continue Learning selection and completed-course behavior?	Q-04,14,17–18,28,33; matrix OQ-14
OQ-12	Which contact fields are mandatory, their limits, initial read state, duplicate-submission handling and read history?	CNT-06, Q-24, EDGE-115; matrix OQ-16
OQ-13	Password policy, login abuse protection, credential initialization, session validity/lifetime/persistence, post-registration login and termination strategy?	Q-16,29,32, §20.2; matrix OQ-08–09
OQ-14	Exact dashboard metrics, count semantics, exposed student/enrollment fields, and whether admins may access individual progress?	Q-13, §25; matrix OQ-15,17
OQ-15	Exact search fields/matching, sorting, pagination, input lengths, category filtering and validation limits?	Q-25–26, §17; matrix OQ-23
OQ-16	Approve creation/update actor and timestamp attributes, timezone, requiredness and provisioning attribution?	§13.4
OQ-17	Approve audit event set, persistent model, readers, writes, retention, tamper controls and failure policy?	matrix OQ-19 and §5; not specified by SRS
OQ-18	Course dependent cleanup, individual material deletion, file cleanup, version history, archival/restore and orphan handling?	Q-27,34; matrix OQ-12,18,22
OQ-19	Guest catalog access and exact student material eligibility, enrollment-only access and revocation after unenrollment?	Q-07, ENR-08–09; matrix OQ-02,11
OQ-20	Personal-data retention periods, privacy exports/disposal, jurisdiction, backup/recovery policy, authorized setup and data operators, real-data use?	Q-16, §13.6; matrix OQ-18,20
OQ-21	Institution identity and whether multi-tenancy is ever needed?	Q-09; matrix OQ-21
OQ-22	Target data counts, concurrent users, growth, file/storage limits, demo record selection and performance targets?	Q-08,10,12, §21; CTN-01–06
OQ-23	Is runtime public content/SEO/asset management needed, or only static delivered assets?	matrix OQ-01; SRS §18,22–24


11. Validation checklist and implementation gates
- Verify persistence across normal restarts and unique identity of every stored record (AC-42, DB-01–02).
- Reject invalid references, role injection, unauthorized field changes and cross-owner access (AC-26,43–46).
- Verify valid and invalid PDF uploads, interruption and missing file handling; no unusable references (AC-32–33, EDGE-64–74).
- Verify enrollment without payment/approval, own unenrollment, concurrent enrollment/deletion, historical deletion restrictions and no partial mutations (AC-17,24,30–31,50).
- Verify repeated completion does not inflate progress and approved unit ownership, formula, zero-unit and re-enrollment behavior once resolved (AC-21–23,48).
- Verify valid contact submission, invalid submission, admin-only reading and idempotent mark-read (AC-07–08,40–41).
- Verify missing records, unavailable storage and disconnected operations distinguish failures from empty successful results (AC-47,50, EDGE-75–102).
- Verify demo counts and fictional information; do not introduce excluded entities (AC-49,65–69).
- If audit is approved, verify the agreed event coverage and redaction; otherwise no audit-storage implementation is implied.
Critical blockers before final database design: learning-unit identity and progress lifecycle (OQ-10–11); enrollment history and course deletion/dependent cleanup (OQ-09,18); account identity and deactivation (OQ-01,03,13); learning access and material/file rules (OQ-07,19). Retention, audit scope and volume expectations also require explicit decisions before their respective physical designs can be finalized.
12. Analyst disclosures and approval
- Both supplied sources are drafts. No separate approved discovery, scope or agreement file was supplied in this request; the SRS itself reports pending validation. This document does not certify final scope approval.
- Seven logical entities are documented from SRS §13.2. Category is conditional as an independent entity; completion identity and relationships are provisional logical abstractions, not finalized physical structures.
- Logical types, opaque IDs, semantic lifecycle states, consistent reference checks and query predicates are analyst-derived representations supporting the SRS. No exact enum literals, lengths, SQL, database engine, indexes or storage architecture are selected.
- Audit fields and audit-event storage remain proposals, as in the supplied role-permission matrix. Authentication context is not a decision to store sessions in a database.
- Single-platform ownership is taken from the SRS and permission matrix; no tenant schema is invented. Future tenant isolation is a conditional design safeguard only.
- Conservative denial of unresolved access or destructive operations follows the supplied permission matrix and may block complete learning/deletion journeys until approved.
- No unapproved history, retention duration, soft-deletion scheme, export feature or capacity estimate is asserted.
Project owner approval: ____________________
Data architecture review: ____________________
Date: ____________________
Approved exceptions / resolved questions: ____________________

End of document.
# 5 December 2026 contact-slice decision

The owner approved required name, email, subject and message fields with
lengths 2–100, 254 maximum, 3–150 and 10–2,000 respectively. The contact
slice records a digest for the rolling 60-second duplicate check, not a copy
of the message in logs. Other database requirements remain subject to the
consistency review in `docs/business-rules.md` and `docs/database.md`.
