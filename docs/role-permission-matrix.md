NEXORA — Role & Permission Matrix
Path: docs/role-permission-matrix.md
Version: 1.0 — Draft pending validation

**5 December 2026 update:** The owner approved contact submission fields and
administrator-only retrieval. See the decision record in `business-rules.md`.
Historical pending labels below do not override that decision. Administrator
retrieval is still denied until authentication and role enforcement exist.
Source: NEXORA SRS v1.0, December 4, 2026 (draft)
Scope: Online Course Management System; technology-neutral.
1. Actors
Actor	Description
Guest	Unauthenticated visitor who can access public information, contact submission, registration and login interfaces.
Student	Authenticated registered learner who manages personal enrollment, profile and learning activity.
Administrator	Predefined authenticated privileged account responsible for approved platform management.
System	Internal automated actor that validates, persists and calculates data for authorized operations; not a login role or a general-purpose privileged account.


Only Student and Administrator are authenticated human roles (SRS §4, CON-04). Teachers, instructors, institutions and super-administrators have no separate accounts. Instructor names are course metadata. No separate background worker or service account is approved.
2. Reading and enforcement conventions
- YES: explicitly supported action within the named resource scope; normal authentication and validation still apply.
- NO: denied; NO (OQ-xx) identifies an unresolved permission that defaults to denial. Unannotated NO means the action is outside the approved role/action scope; it is not a claim that the SRS explicitly enumerates every denial.
- CONDITIONAL — condition: permitted only when the stated condition is satisfied. Pending assumptions do not grant access. If an authorization condition cannot be evaluated, deny.
- The System row represents narrowly scoped internal execution, not independent authority. Ordinary server-side execution of a human request inherits that request's authorization; it does not create a separate permission grant. System grants below identify specifically required automated behavior.
- View includes search/filter where stated; create includes submission/upload; edit includes status changes; delete means permanent removal unless explicitly noted; export means a separate downloadable/extracted data operation (PDF download is separately tracked); archive means a distinct archival operation, not deactivation or unenrollment.
- All decisions must be enforced on the server, including direct file requests and any future API. No UI-only enforcement.
3. Resource matrices
3.1 Public pages, branding, SEO, motion and 3D presentation
SRS: PUB-01–02, PUB-05, VIS, MOT, 3D, SEO-01.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	YES	NO	NO	NO	NO	NO	NO
Student	YES	NO	NO	NO	NO	NO	NO
Administrator	YES	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Applies to Home, About, Contact and their public presentation assets. No runtime CMS, design editor or SEO administration is specified (OQ-01). Protected page visuals inherit their parent page permissions.
3.2 Course catalog, details and course metadata
SRS: SRS §4.4, CRS-01–06, STU-04, ADM-03–05, SRC-01–04, API-07–13.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO (OQ-02)	NO	NO	NO	NO	NO	NO
Student	YES	NO	NO	NO	NO	NO	NO
Administrator	YES	YES	YES	CONDITIONAL — course exists and no enrollment records exist; deny when historical/cancelled records exist pending OQ-03	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Search and category filtering follow catalog access. Admin catalog search/filter is covered by authorized catalog-user operations API-09–10. Course thumbnail and instructor metadata follow course create/edit permissions; separate upload rules remain OQ-04.
3.3 Category reference data
SRS: CRS-05, SRC-02, SRS §13.2, Q-23.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO (OQ-02)	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — as part of authorized catalog/filter	NO	NO	NO	NO	NO	NO
Administrator	CONDITIONAL — as part of authorized catalog or course management	NO (OQ-05)	NO (OQ-05)	NO (OQ-05)	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Standalone category administration is not granted. Assigning an approved category to a course is part of course editing.
3.4 Student account registration
SRS: STU-01, AUTH-01, AUTH-10, API-01, SEC-19.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	CONDITIONAL — valid registration for a Student account only; no privileged role assignment	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO	NO
Administrator	NO	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Registration does not grant a role-selection interface. Demo account provisioning is separate (3.18).
3.5 Student profile and administrative student records
SRS: STU-03, ADM-08–10, AZ-04, API-05–06, API-23–27.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — own profile only	NO	CONDITIONAL — own profile and explicitly approved editable fields only; field list pending OQ-06	NO	NO	NO	NO
Administrator	YES	NO	CONDITIONAL — student records only; approved editable fields or deactivation only; field list pending OQ-06	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Admin view includes student search, not password representations or unrestricted progress records. No permanent student deletion. Reactivation denied pending OQ-07.
3.6 Administrator account and role assignments
SRS: AUTH-03, AUTH-10, SEC-07, SEC-19, Q-32.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO	NO
Administrator	NO	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


No runtime admin account creation, role grant/revoke, privilege escalation or role editing. Predefined account initialization belongs to setup, not a runtime role (OQ-08).
3.7 Authentication sessions
SRS: AUTH-02, AUTH-04, AUTH-09, API-02–04, SEC-20.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	CONDITIONAL — valid credentials for the corresponding student or admin login; account restrictions satisfied	NO	NO	NO	NO	NO
Student	NO	NO	NO	CONDITIONAL — logout of own authenticated access context only	NO	NO	NO
Administrator	NO	NO	NO	CONDITIONAL — logout of own authenticated access context only	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Create denotes login and delete denotes ending a session, not deleting an account. Session listing, editing, other-user termination and deactivation session behavior are not granted (OQ-09).
3.8 Student dashboard and My Courses
SRS: STU-06, ENR-05, AZ-02, API-16.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — own dashboard and own enrollment data only	NO	NO	NO	NO	NO	NO
Administrator	NO	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Admin dashboard is a different resource. No direct dashboard-data mutation.
3.9 Enrollment records
SRS: STU-05, STU-12, ENR-01–09, ADM-11, API-14–16, API-28.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — own enrollments only	CONDITIONAL — own enrollment in an existing course; authenticated Student; no payment or approval	CONDITIONAL — own current enrollment; unenrollment operation only; storage lifecycle pending OQ-10	NO (OQ-10)	NO	NO	NO
Administrator	YES	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Unenrollment is represented as a logical edit, not a decision to retain or physically delete records. Duplicate-active-enrollment prevention is an assumption (OQ-10). Admin-driven enrollment is excluded.
3.10 PDF learning materials
SRS: LRN-01–04, LRN-06–08, ADM-06, API-17–18, ENR-08–09.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO (OQ-11)	NO	NO	NO	NO	NO	NO
Administrator	CONDITIONAL — authorized course material management only	CONDITIONAL — valid PDF associated with an existing course; upload validation required	NO (OQ-12)	NO (OQ-12)	NO	NO (OQ-13)	NO
System	NO	NO	NO	NO	NO	NO	NO


Student material access is confirmed in principle, but the exact eligibility predicate is unapproved; fail closed until OQ-11 is resolved. Student download/export is also denied pending OQ-13. Admin PDF replacement is not implied by upload.
3.11 Text learning materials
SRS: LRN-02–03, LRN-05–07, ADM-07, API-17, API-19, AC-34.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO (OQ-11)	NO	NO	NO	NO	NO	NO
Administrator	CONDITIONAL — authorized course material management only	CONDITIONAL — valid text content associated with an existing course	CONDITIONAL — valid text content associated with an existing course	NO (OQ-12)	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Create/edit are derived from approved text content management and AC-34; removal is explicitly unresolved. Student access eligibility is the same as PDF materials.
3.12 Learning completion records
SRS: STU-08, PRG-01, PRG-03, PRG-07, API-20, AZ-04.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — own completion information as part of authorized learning progress	CONDITIONAL — own authorized learning association and approved completable unit only; OQ-11 and OQ-14 must be resolved	CONDITIONAL — mark own approved unit complete only; repeat requests must not inflate progress; reversal denied pending OQ-14	NO (OQ-14)	NO	NO	NO
Administrator	NO (OQ-15)	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Create/edit represent the same logical mark-complete operation regardless of eventual storage model. No manual administrator modification of student completion.
3.13 Calculated progress and Continue Learning
SRS: STU-09–10, PRG-02–05, API-21–22, ANL-03.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	CONDITIONAL — own progress and authorized learning destination only; calculation and selection rules pending OQ-14	NO	NO	NO	NO	NO	NO
Administrator	NO (OQ-15)	NO	NO	NO	NO	NO	NO
System	CONDITIONAL — read only relevant completion and learning-association data for an authorized progress calculation or Continue Learning request	CONDITIONAL — calculate own-user progress result after authorized completion or retrieval using approved rules	CONDITIONAL — recalculate authorized progress using approved rules; never accept client-supplied progress as authoritative	NO	NO	NO	NO


System create/edit refers to computed results, not a mandate to store a separate progress percentage. Until calculation and eligibility rules are approved, do not invent a result or destination.
3.14 Contact messages
SRS: PUB-05, CNT-01–07, ADM-12–13, API-30–32.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	CONDITIONAL — valid public contact submission	NO	NO	NO	NO	NO
Student	NO	CONDITIONAL — valid public contact submission	NO	NO	NO	NO	NO
Administrator	YES	CONDITIONAL — valid public contact submission, not administrative message creation	CONDITIONAL — mark existing message as read only	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


No sender inbox, message content edit, mark-unread, deletion or email reply. Contact fields pending OQ-16.
3.15 Administrative dashboard and overview statistics
SRS: ADM-01–02, ANL-01–05, API-29.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO	NO
Administrator	YES	NO	NO	NO	NO	NO	NO
System	CONDITIONAL — read only approved source data needed to produce authorized administrator statistics	CONDITIONAL — produce approved overview statistics for authorized admin retrieval	NO	NO	NO	NO	NO


Metric selection, data sources and enrollment fields pending OQ-17. No report builder, advanced analytics or export.
3.16 PDF download and other data exports
SRS: LRN-07, SRS §5.5, Q-21, §9.2.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO (OQ-13)	NO
Administrator	NO	NO	NO	NO	NO	NO (OQ-13)	NO
System	NO	NO	NO	NO	NO	NO	NO


Browser viewing and file downloading are distinct. Bulk data exports, reports and archive features are not specified (OQ-18); deny all roles.
3.17 Audit records
SRS: SRS §20, §20.2; audit logging not specified.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)
Student	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)
Administrator	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)
System	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)	NO (OQ-19)


No audit log permission or audit storage is approved by the SRS. Section 5 proposes a security baseline for approval; do not expose audit data or build an audit management UI by implication.
3.18 Demo provisioning, local setup and configuration
SRS: CTN-01–10, DEP-01–11, AUTH-03.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO	NO
Administrator	NO	NO	NO	NO	NO	NO	NO
System	NO	NO (OQ-08)	NO	NO	NO	NO	NO


Setup deliverables are confirmed, but no runtime provisioning actor or automated seed mechanism is specified. Authorized setup operator and provisioning mechanism require definition. No runtime configuration editor, backup/restore interface or direct database console is granted (OQ-20).
3.19 Explicitly excluded resources
SRS: SRS §9.2, §15–16, §25.2, §26.
Role	View	Create	Edit	Delete	Approve	Export	Archive
Guest	NO	NO	NO	NO	NO	NO	NO
Student	NO	NO	NO	NO	NO	NO	NO
Administrator	NO	NO	NO	NO	NO	NO	NO
System	NO	NO	NO	NO	NO	NO	NO


Applies individually to quizzes, assignments, examinations, grading, certificates, video/live learning, nested curriculum modules, payments, carts, checkout, subscriptions, billing, shipping, refunds, password recovery/change, email verification, MFA, social login, blogs, forums, ratings, reviews, wishlists, gamification, AI assistants/recommendations, outbound emails, advanced analytics, external integrations, public hosting, and maintenance. Every action for every actor is NO. No endpoints or runtime permissions should be introduced for these features.
4. Cross-role rules
1. Authentication and separation: protected requests require a verified actor of the correct role. Guests cannot access dashboards; students cannot execute admin operations; admins cannot execute student-only operations. Unknown roles are denied (AZ-01–03, EDGE-25, EDGE-98).
2. Ownership: resolve student identity from the authenticated context, not a supplied owner ID. Students may access only their own profile, enrollments and progress. Check target ownership on every read/write, including changed identifiers (AZ-04, SEC-12–13, EDGE-29).
3. Material protection: authorize the requested course/material relationship and the actor before returning metadata, text or file bytes. Enrollment-only access and revocation after unenrollment are proposed, not approved; deny student protected material access until the exact rule is confirmed (ENR-08–09, AZ-09, OQ-11).
4. Approval chain: enrollment is immediate, without payment or admin approval (ENR-02–03). No other runtime approval workflow is specified. All approve cells are NO. Project owner approval of requirements is not an application permission.
5. Role grants: no human runtime actor can grant or change roles. Public registration creates Student accounts only; administrator is predefined. Reject injected role attributes and do not allow profile updates to alter account role or credentials (SEC-19, EDGE-34).
6. Workspace boundary: the SRS specifies one institutional platform, not multi-tenancy or workspaces. No cross-workspace permission is granted. Tenant boundaries and tenant administrators are not defined; adding them requires scope approval (OQ-21). Admin platform-wide access is limited to explicitly authorized resources.
7. Deactivation: admins may deactivate students; restrictions must be enforced. Exact new-login and existing-session behavior is unresolved. Fail closed for protected requests where account eligibility is uncertain; this is a temporary security posture, not an approved lifecycle rule (OQ-07, OQ-09).
8. Deletion integrity: permit course deletion only when no enrollments exist; recheck at the point of mutation and prevent concurrent enrollment/deletion from creating invalid relationships. Deny if historical/cancelled records or dependent-record treatment make eligibility uncertain (ADM-05, DB-07, EDGE-59, OQ-03, OQ-22).
9. Data minimization: administrative student and enrollment access does not imply access to credential representations, private learning records or arbitrary database fields. Never return passwords, internal credentials or sensitive error details (INT-06, INT-09).
10. System actor: internal validation, persistence and calculations must remain bounded to the authorized operation. No autonomous enrollment, admin role grants, external notifications or background synchronization is approved. Do not accept a client-supplied System identity.
11. Server enforcement: check authorization before data retrieval or mutation, validate input, enforce approved field allowlists and resource relationships, and reject unauthorized direct requests. Failed requests must not modify unrelated records or leave partial data (AZ-10, DB-09–10, INT-01–08).
12. Export/archive: no general export or archive workflow is approved. The PDF download question is separate. Browser display of public content is not permission to access bulk data exports.
5. Actions requiring audit logging — proposed security baseline
OPEN QUESTION OQ-19: The SRS does not specify audit logging, retention, audit readers, or an audit store. The following is the Security Architect's proposed mandatory event set, subject to explicit approval before implementation. It is not represented as confirmed SRS scope. No enterprise monitoring service or audit UI is implied.
Event	Record when	Reason
Student registration	Success and rejected privilege assignment	Account creation and attempted escalation
Student/admin login and logout	Success/failure where applicable	Authentication accountability
Authorization denial	Protected request denied, including direct file and cross-owner access	Detect privilege violations
Student profile update	Successful change and rejected unauthorized update	Personal-data integrity
Admin student record access/search	Successful sensitive access	Administrative accountability
Admin student update/deactivation	Success or failure	Account changes
Course creation/edit/deletion	Success or failure, including blocked deletion	Content integrity
PDF upload and text material create/edit	Success or failure, including invalid upload	Content and file safety
Protected material access	Allowed or denied	Protected data accountability
Enrollment/unenrollment	Success or failure	Ownership and enrollment integrity
Learning completion	Successful change or failed/unauthorized attempt	Progress integrity
Contact submission	Success or failure	Submission traceability
Admin contact read/read-status change	Successful access or mutation; denied attempts	Inquiry confidentiality
Admin enrollment/statistics access	Successful access or denied attempt	Administrative data accountability
Unexpected role/role-change attempt	Rejection	Escalation detection
Persistent operation failure	Security-relevant failure or rollback	Integrity investigation
Predefined account initialization	If a provisioning mechanism is approved	Privileged account accountability


Proposed minimal fields: timestamp, verified actor identifier (or guest/system marker), role, operation, resource type and identifier where available, outcome, sanitized reason and correlation identifier. Never log passwords, credential representations, session secrets, raw PDF contents or full contact messages. Audit records must not be writable, editable or deletable by ordinary application actors. Audit access, storage, retention, tamper protection and behavior on logging failure remain open. Do not grant System audit writes until the baseline is approved; any approved grant must be append-only and restricted to authorized event recording.
6. Open questions and default decisions
ID	Unresolved decision	Default until approved	SRS reference
OQ-01	Is any runtime public content, branding, visual, SEO or asset editor intended?	NO management permissions.	§18, §22–24
OQ-02	May guests browse/search/filter catalog and view full details?	NO.	AS-01, Q-07
OQ-03	Do historical/cancelled enrollments block course deletion?	Deny deletion if such records exist or eligibility is uncertain.	Q-05, ADM-05
OQ-04	How are thumbnails supplied; who may upload or replace standalone assets?	NO separate asset operation.	Q-22
OQ-05	Are categories predefined or independently managed?	NO standalone create/edit/delete.	Q-23
OQ-06	Which student and admin-editable profile fields are allowed?	Deny unapproved fields; do not infer that name/email are editable merely because collected at registration.	Q-06, ADM-09, Q-25
OQ-07	Can deactivated students log in, can admins reactivate, and are records retained?	Deny reactivation and uncertain protected access; no permanent deletion.	§10.3, AS-07–08, Q-19
OQ-08	Who provisions demo/predefined accounts and credentials, and by what mechanism?	NO runtime provisioning or role grants.	Q-32, DEP-06–07
OQ-09	What are session lifetime, invalidation, deactivation behavior, login abuse controls, registration auto-login and password policy?	No additional session-management privileges; deny access when validity cannot be verified.	Q-16, Q-20, Q-29, §20.2
OQ-10	Duplicate enrollment handling, history retention, physical deletion and re-enrollment lifecycle?	No independent enrollment deletion; no unapproved lifecycle transitions.	ENR-07, DB-11, §13.6
OQ-11	Exact protected-material eligibility, enrollment requirement and post-unenrollment revocation?	Deny student material access until authorized eligibility can be verified.	ENR-08–09, AS-02, AS-16
OQ-12	May admins replace PDFs or remove individual PDF/text materials? What restrictions apply?	NO replacement/removal.	Q-34, §5.5
OQ-13	PDF viewing vs download, including admin download; maximum size and validation?	NO download/export; enforce approved validation before accepting uploads.	Q-08, Q-21
OQ-14	Learning-unit definition, formula, rounding, zero-unit value, reversal, retention, material changes and Continue Learning selection/completed-course behavior?	Deny unapproved completion mutations, reversal and unverified progress/destination results.	Q-01, Q-04, Q-14, Q-17–18, Q-28, Q-33
OQ-15	May admins view individual student completion/progress?	NO.	ADM-08–11, API-21, ANL-03
OQ-16	Mandatory contact fields and duplicate-submission policy?	Validate only approved field rules; no extra message management.	CNT-06, Q-24, EDGE-115
OQ-17	Exact dashboard metrics, source data and enrollment/student fields exposed to admins?	No unapproved metrics or fields.	Q-13, ANL-05
OQ-18	Are bulk exports, report generation, archives or restore operations required?	NO for all roles.	§9.2, §25
OQ-19	Approve audit event set, storage, retention, access, tamper controls and failure policy?	No audit feature or audit access assumed; baseline pending approval.	§20 (not specified)
OQ-20	Who handles local configuration, backup/restore and data retention?	No runtime privileges.	Q-16, §13.6, §26
OQ-21	Is multi-tenancy/workspace isolation ever required?	No cross-workspace access or tenant management.	§1, §3–4 (not specified)
OQ-22	What happens to materials and dependent records when an eligible course is deleted?	Deny deletion when safe dependent-record handling cannot be established.	Q-27, DB-06–10
OQ-23	Are email addresses unique, and what are exact search fields and matching/validation rules?	No new search fields or unapproved account identity rules; require approved rules before finalizing validation.	Q-25–26, Q-31, §17


These are authorization-related questions, not a replacement for the complete SRS open-question register. General design, device, performance, academic and content decisions remain in the SRS appendices.
7. Server-side acceptance checks
- Test every matrix cell with the relevant actor, including direct requests without UI navigation. Every NO must reject; every CONDITIONAL must be tested with both passing and failing conditions.
- Test unauthenticated dashboard access, student-to-admin access, admin-to-student-only access, unknown role, injected role and altered record identifiers.
- Test profile field allowlists, cross-student reads/writes, enrollment ownership and blocked unauthorized progress changes.
- Test protected PDF/text access directly, including post-unenrollment and deactivation behavior once approved.
- Test deletion with no enrollments, existing enrollments, historical records and concurrent enrollment; verify no orphan records or partial mutations.
- Test contact submission without login, admin read-status changes and rejected non-admin message reads.
- Test invalid PDF upload, repeated completion, failed persistence, logout and expired sessions.
- Test that no excluded feature or unapproved export/archive/role grant operation is exposed.
- If audit baseline is approved, verify event coverage, sensitive-data redaction, access restrictions and failure behavior.
Traceability: SRS AC-09–50, EDGE-23–74, EDGE-98, EDGE-119 and AZ-10. These checks are derived test guidance, not evidence that an implementation has passed.
8. Status and analyst disclosures
- SRS is a draft; this matrix is not final approval or proof of implemented security.
- The conservative denial of student material access until enrollment eligibility is approved is intentional. This blocks the full learning journey and must be resolved before functional acceptance.
- System is an analytical actor, not a third authenticated role. Logical session creation/deletion, enrollment editing and computed-progress creation/editing are mapping conventions, not database design choices.
- Audit logging is proposed at the user's request; it is absent from the approved SRS scope and requires approval.
- Course and text-material management grants do not imply unrestricted deletion, exports, category administration or role management.
- No technologies, authentication mechanisms, data schemas or deployment providers have been selected.
Project owner approval: ____________________
Security/requirements review: ____________________
Date: ____________________
# 5 December 2026 contact-slice decision

The owner approved public contact submission and administrator-only message
retrieval. The four fields and validation limits are specified in
`docs/business-rules.md`. Public submission can proceed independently;
administrator retrieval remains denied until real authentication and role
enforcement exist. Previously unresolved unrelated permissions remain closed
where the 5 December authorization conflicts with the SRS or approved scope.
