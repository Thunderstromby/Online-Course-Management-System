NEXORA — Scope & Quote
Online Course Management System (OCMS)
Document version: 1.0 — Draft for approval
Prepared by: AI Business Analyst
Date: 4 December 2026
Project type: University semester project and professional portfolio
Source: NEXORA — Product Discovery Notes (discovery.md, including the scope revision dated 4 December 2026)
Project attribute	Baseline
Delivery environment	Local development server only
Available development time	Two days; feasibility not guaranteed
Commercial budget	None stated beyond the confirmed no-commercial-budget constraint
Application language	English
Authenticated roles	Student and Administrator
Technology stack	Not selected
Approval status	Functional and creative scope confirmed through discovery, subject to outstanding business rules; commercial and delivery terms proposed only


1. Project Summary
NEXORA is an institution-focused online course management system intended to help students discover courses, enroll, access PDF and text learning materials, and track learning progress. Administrators manage courses, learning materials, student accounts, enrollments and contact messages from a protected administrative interface.

The project will combine a fully functional, data-persistent application with a premium cinematic visual identity, futuristic 3D elements and responsive layouts. It is intended for academic submission and portfolio demonstration, not as a commercial marketplace or enterprise learning management system.

Scope baseline: The 4 December 2026 revision removes quizzes, assignments and assessment-related functionality. All other approved requirements, including progress tracking and Continue Learning, remain in scope.
2. Objectives
- Deliver a working OCMS that meets the original academic requirements.
- Simplify course discovery, enrollment and access to educational materials.
- Centralize course, student, enrollment and contact-message administration.
- Enable students to monitor their learning progress and resume learning.
- Preserve application data across normal usage and restarts.
- Create a professional, portfolio-ready visual experience using the approved cinematic design direction.
- Balance functional completeness, accessibility, security and visual quality within the two-day development constraint.
3. Included Pages and Screens
The following inventory maps approved functionality to proposed pages or sections. Related screens may be combined; 21 separate routes are not a contractual requirement. Final navigation and grouping will be determined during information architecture.
Area	Included page or proposed section
Public website	Home — full-screen cinematic hero and immersive sections
Public website	About Us
Public website	Course Catalog — search and category filtering
Public website	Course Details
Public website	Contact Us — functional contact form
Authentication	Student Registration
Authentication	Student Login
Authentication	Administrator Login
Student portal	Student Dashboard
Student portal	My Courses
Student portal	Course Learning / Learning Materials
Student portal	Student Profile
Admin portal	Admin Dashboard Overview
Admin portal	Course Management
Admin portal	Add Course
Admin portal	Edit Course
Admin portal	Learning Material Management
Admin portal	Student Management
Admin portal	Edit Student
Admin portal	Enrollment Monitoring
Admin portal	Contact Messages


Anonymous access to the catalog and full course details remains subject to approval. Student and administrator areas must be protected according to role.
4. Included Functionality
4.1 Authentication and accounts
- Student self-registration using full name, email and password.
- Dedicated student and administrator login experiences, and logout.
- Predefined administrator account with no public administrator registration.
- Student profile viewing and editing; exact editable fields remain to be confirmed.
- Secure password handling, protected authenticated areas and role-based authorization.
- Enforcement of administrator-controlled student account deactivation.
4.2 Course discovery and management
- Course catalog, course search, category filtering and individual course details.
- Course records containing title, description, thumbnail, instructor name, category and duration.
- Attached PDF and text learning materials.
- Course creation, editing and eligible deletion by administrators only (see Section 7).
- Instructor names are course information, not independent instructor accounts.
4.3 Enrollment and student learning
- Instant course enrollment after student login without payment or separate approval.
- Student dashboard and access to enrolled courses.
- Protected access to PDF and text learning materials.
- Manual completion of learning content and automatically calculated progress.
- Continue Learning functionality.
- Course unenrollment.
Pending business rules: The unit of completion (attached material or lesson), progress calculation details, zero-material behavior, Continue Learning selection, access rules and progress retention after re-enrollment must be confirmed. No nested modules or assessment workflows are included.
4.4 Contact and data persistence
- Working contact form that stores submitted messages for administrator review.
- Persistent accounts, courses, materials, enrollments, progress and contact messages across normal usage and restarts.
- Input validation, PDF upload validation and access restrictions enforced on actual operations, not merely on visible controls.
4.5 Demonstration content
- Six to eight realistic sample courses across multiple categories.
- Sample PDF and text learning materials and completion tracking.
- Fictional instructor information, fictional student accounts and a predefined administrator account.
- Professional English-language interface and website content.
- No real student information in demonstration data.
Exact course topics, institution details, content ownership and asset sources remain to be finalized.
5. Design Scope
Design area	Included direction
Branding	NEXORA logo and cohesive visual identity
Visual style	Cinematic luxury combined with futuristic 3D
Color palette	Warm ivory, charcoal and muted gold
Typography	Elegant serif headings and modern sans-serif body text
Homepage	Full-screen hero, interactive centerpiece, editorial composition and immersive scrolling
Course catalog and details	Premium editorial layouts, cinematic thumbnails and subtle dimensional interactions
Dashboards	Premium dark appearance, restrained glass effects, gold accents, subtle depth and animated statistics
Responsive design	Desktop, laptop, tablet and mobile layouts
Accessibility	Accessible forms, keyboard navigation, readable contrast and reduced-motion support
Basic SEO	Page metadata; no promise of public indexing on a local server


Exact color values, fonts, logo geometry, taglines, spacing, component styles and detailed authentication/learning layouts are design decisions pending approval. The conventional blue-and-white theme is superseded by the approved palette.
6. 2D, Motion and 3D Scope
6.1 2D visual assets
- New NEXORA logo and visual identity.
- Cinematic, visually consistent course thumbnails.
- Editorial page compositions and cohesive interface styling.
- Glass-inspired dashboard treatments and supporting visual elements consistent with the brand.
6.2 Motion design
The following motion behaviors were approved during discovery:
Motion behavior	Intended use
Cinematic entrances	Homepage hero
Text reveals	Major headings and sections
Floating 3D objects	Hero and selected decorative sections
Cursor-responsive movement	Interactive hero
Smooth scrolling	Public pages
Scroll-triggered reveals	Home and About Us
Subtle parallax	Selected visual sections
Magnetic buttons	Primary public calls to action
Dimensional card tilt	Course cards
Page transitions	Navigation
Animated counters/statistics	Dashboards
Micro-interactions	Forms, buttons and controls
Loading states	Data-driven operations
Custom cinematic cursor	Selected public sections
Reduced-motion alternatives	Throughout the platform


6.3 3D experience
- Interactive cinematic homepage centerpiece combining educational objects and abstract sculptures.
- Reusable 3D objects and atmospheric depth across public pages.
- Glass, dark metal and warm metallic materials with cinematic lighting.
- Subtle dimensional course interactions and 3D accents in both dashboards.
- Optimized assets, adaptive effects for different device capabilities, suitable touch alternatives and reduced-motion support.
A separate complex real-time 3D environment on every page is not required. Exact motifs, assets, rendering techniques and motion implementation remain to be selected. Effects must not obstruct navigation, learning, reading or administrative work. Background music and interaction sounds are excluded.
7. Admin Scope
Administrative area	Included capabilities
Access	Protected dashboard and predefined administrator account
Overview	View platform statistics
Courses	Add, edit and permanently delete eligible courses
Learning materials	Direct PDF uploads and text learning material management
Students	View, search, edit and deactivate student accounts
Enrollments	Monitor student enrollments
Contact messages	View stored messages and mark them as read


Mandatory course deletion rule: Permanent deletion is allowed only when a course has no enrollments. Courses with enrollments must be protected against deletion. Whether historical or cancelled enrollments count remains unresolved; an active-only interpretation must not be assumed.

Exact dashboard metrics, enrollment monitoring fields, editable student fields and detailed deactivation/session behavior remain to be specified. Permanent student deletion, administrator-driven enrollment, message deletion, email replies and advanced reporting are not included.
8. Integrations
No external service integrations are required for the initial version.

The application will use a persistent data storage mechanism, to be selected during technical architecture, and internal storage of contact messages. Payment gateways, external LMS services, social authentication, email delivery, video hosting, shipping services and external analytics are excluded. No mandatory paid third-party service is included in this quote.
9. Testing Scope
The following is a proposed QA and acceptance checklist derived from confirmed requirements. It does not introduce new product features or formal certification obligations.
Test area	Verification
Authentication	Registration, separate logins, logout, profile editing, secure password handling and deactivation enforcement
Authorization	Student/admin privilege separation, protected dashboards, restricted operations and protected learning materials
Course operations	Course creation/editing, search, filters, details and conditional deletion
Learning materials	Valid PDF upload, invalid-file rejection, text materials and authorized access
Enrollment and learning	Instant enrollment, enrolled-course access, manual completion, calculated progress, Continue Learning and unenrollment under approved rules
Administration	Student management, enrollment monitoring, overview statistics and contact-message read status
Contact form	Input validation, successful submission and stored message visibility in admin area
Data persistence	Verify that relevant records survive normal usage and application restarts
Responsive UI	Practical checks for desktop, laptop, tablet and mobile layouts
Accessibility	Keyboard navigation, accessible forms, readable contrast and reduced-motion alternatives
Motion and performance	Non-obstructive interactions, optimized assets, device-adaptive effects and loading states
Basic SEO	Verify the approved metadata is present
Local delivery	Verify the application runs using the supplied setup instructions


Testing is planned, not completed. Exact browser/device coverage, PDF limits, performance thresholds, detailed security acceptance criteria and university evaluation requirements are pending. Formal penetration testing, load testing and accessibility certification are not committed deliverables.
10. Deployment Scope and Deliverables
10.1 Deployment
- Initial operation on a local development server only.
- Local application and persistent data setup using the selected architecture.
- Local setup and run instructions for academic demonstration.
- No domain purchase, public hosting, production cloud deployment or public indexing commitment.
10.2 Final handover
- Fully functional NEXORA application with public, student and administrator areas.
- Complete project source code and persistent application data.
- Six to eight demonstration courses, sample PDF/text learning materials and fictional student accounts.
- Predefined administrator account.
- Approved visual, 3D and motion experience with responsive layouts.
- Core access restrictions and input/file validation.
- Local setup/run instructions and project documentation.
Presentation slides, demonstration videos and formal certifications are not included as required deliverables. Ongoing maintenance after submission is excluded; limited pre-handover defect correction is proposed in Section 13.
11. Explicit Exclusions and Optional/Future Work
11.1 Excluded from the current scope and quote
- Quizzes, MCQs, quiz authoring, attempts, results, automatic scoring, assignments, examinations, assessment management, grading and certificates.
- Video learning materials, live classes and nested curriculum/module structures.
- Separate teacher, instructor, institution and super-administrator accounts.
- Public administrator registration, password recovery, change-password functionality, email verification, MFA and social authentication.
- Shopping carts, checkout, payments, shipping, order management, subscriptions and commercial billing.
- Blog, multilingual functionality, forums, ratings/reviews, gamification and wishlists.
- AI assistants, personalized recommendations, advanced analytics and reporting.
- Permanent student deletion, manual administrator enrollment, message deletion and administrator email replies.
- External integrations, mandatory email delivery and external video hosting.
- Public hosting, domain purchase, advanced SEO campaigns and public indexing guarantees.
- Background music, interaction sounds and a dedicated complex real-time 3D scene on every page.
- Ongoing post-submission maintenance and unapproved additional deliverables.
11.2 Optional/future work — not approved, priced or scheduled
Excluded capabilities may be considered for a later version only through a separate scope decision. Examples already identified in discovery include public deployment, advanced LMS functionality, additional integrations, advanced reporting and expanded account security. Assessment functionality is specifically removed from this version; it must not be reintroduced without explicit approval.

No optional feature is included in the two-day timeline or current quote. Competitor references (Coursera, Udemy and Moodle) provide inspiration only and do not imply feature parity.
12. Client Responsibilities
Proposed responsibilities — subject to project owner approval. The client/project owner is expected to:
- Confirm the learning-unit structure, progress rules and Continue Learning behavior before implementation of those workflows.
- Resolve the remaining enrollment-history, re-enrollment, public-access, profile, deactivation and upload rules.
- Provide or approve institution/contact details, course subjects, sample content, fictional data and appropriately licensed or original visual assets.
- Approve final branding, visual direction details, screen grouping and the proposed technical architecture.
- Confirm the submission date, university evaluation criteria, documentation format and acceptance expectations.
- Provide timely consolidated feedback, validate the demonstration and approve handover.
- Approve any proposed scope change or third-party expense before it is introduced.
The source does not establish who supplies final content or assets; these responsibilities are proposed rather than previously agreed obligations.
13. Revision Policy
Proposed policy — not a previously agreed contractual term.
- One consolidated design/scope review before implementation and one consolidated acceptance review before handover are proposed.
- Corrections where delivered work does not match the confirmed scope are treated as defects, not additional features; prioritize agreed-scope defect correction before handover.
- Material changes to approved requirements, additional pages, new features, new integrations or substantial creative rework require a documented change request.
- Each change request must identify its scope, schedule and cost impact (if any) and receive project owner approval before implementation.
- No ongoing support, unlimited revisions or post-submission maintenance is included.
The review count, feedback windows and any post-handover defect support period remain unconfirmed. No support duration or revision fee has been assumed.
14. Milestones
The following milestones are proposed to fit the available two-day development window. Phases may overlap, and completion is assessed against agreed requirements, not merely elapsed time.
Milestone	Planned output	Proposed acceptance checkpoint
M1 — Scope and rules	Final scope baseline, key business rules, screen grouping and architecture decision	Owner approves critical rules and implementation boundaries
M2 — Design foundation	Reusable UI, brand direction, responsive layouts and motion/3D approach	Design direction reviewed
M3 — Core implementation	Persistent data, authentication, course management, materials, enrollment, student/admin workflows and contact handling	Core end-to-end workflows demonstrated
M4 — Visual integration and QA	Approved motion/3D, responsive polish, accessibility and security checks, defect correction	Agreed acceptance checks reviewed
M5 — Local handover	Source code, demonstration content, setup instructions and project documentation	Local run and final delivery reviewed


15. Timeline
Available development time: two days, as stated in discovery. Exact start and submission dates have not been provided. The following is an indicative, compressed schedule, not a guaranteed delivery commitment.
Period	Planned activities	Milestones
Day 1 — First part	Resolve critical requirements; finalize lightweight information architecture, technical approach and reusable design system	M1, M2
Day 1 — Remaining part	Establish persistent data, authentication and foundational course/student/admin functionality	M3 (start)
Day 2 — First part	Complete remaining core workflows, demonstration content, responsive styling and motion/3D integration	M3, M4 (start)
Day 2 — Remaining part	Functional, security, accessibility and responsive checks; prioritize defect correction; prepare documentation and local handover	M4, M5


The functional and cinematic scope is ambitious for two days. The recommended approach is to prioritize working core functionality and reuse visual patterns and assets, without silently removing approved requirements. Any necessary scope reduction or deadline adjustment must be explicitly approved. Delayed decisions, missing assets or failed acceptance checks may require replanning.
16. Quote and Payment Placeholders
Commercial status: University semester project; no commercial budget. This section records placeholders for scope approval only. It is not an invoice, a payable quote or an agreement to charge fees.
Quote field	Value
Quote reference	[To be assigned]
Client / project owner	[Name to be confirmed]
Developer / service provider	[Name to be confirmed]
Currency	[Not applicable unless commercial terms are agreed]
Functional development	[Not quoted]
UI/UX and branding	[Not quoted]
2D, motion and 3D	[Not quoted]
Testing and local handover	[Not quoted]
Third-party expenses	No mandatory paid services or assets assumed; any exception requires approval
Total project fee	[Not agreed — no commercial budget]
Taxes / additional charges	[Not applicable unless agreed]
Quote validity	[Not agreed]


Payment schedule placeholders
Potential payment stage (only if later agreed)	Amount / percentage	Due date
Scope approval / kickoff	[N/A or TBD]	[TBD]
Core implementation review	[N/A or TBD]	[TBD]
Final delivery and acceptance	[N/A or TBD]	[TBD]


No payment percentages, currency, deposit, fees or payment obligations have been approved. These placeholders do not describe in-application payment functionality, which is explicitly excluded.
Outstanding Decisions and Approval
Priority	Decision required
Critical	Confirm what students mark complete: individual PDF/text learning units, simple lessons containing materials, or another approved structure. Flat learning units are the discovery recommendation, not an agreed design.
High	Define whether historical/cancelled enrollments block permanent course deletion.
High	Confirm submission date, university evaluation and documentation requirements.
Medium	Confirm progress calculation, zero-material behavior, Continue Learning selection, access restrictions and re-enrollment progress retention.
Medium	Confirm anonymous catalog/details access, editable profile/student fields, deactivation and credential/session rules, PDF size/validation limits and data retention/backup expectations.
Medium	Confirm admin overview metrics, enrollment fields and measurable quality/browser/device acceptance criteria.
Design/content	Approve branding details, assets/licensing, institution/contact information, sample courses and materials.
Delivery	Confirm architecture, proposed milestone schedule, revision policy, responsibilities and any applicable commercial terms.


Analyst disclosure: This document distinguishes confirmed discovery scope from proposed screen grouping, testing methods, responsibilities, revision terms and milestone scheduling. The principal unresolved functional issue is the learning-unit structure. The two-day window is a feasibility risk, and no delivery guarantee or commercial fee has been invented. No technical stack has been selected, and no implementation or testing completion is asserted.
Scope approval (pending)
Approval field	Confirmation
Project owner	[Name / approval]
Developer / project representative	[Name / approval]
Approval date	[DD/MM/YYYY]
Final business-rule decisions	[Reference to approved clarification / PRD]
Approved changes or exceptions	[None unless documented]


End of document