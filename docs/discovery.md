NEXORA — Product Discovery Notes
Document Status
Attribute	Details
Product	NEXORA — Online Course Management System (OCMS)
Project type	University semester project
Purpose	Academic submission and professional portfolio
Discovery status	Four interview rounds completed; final business-rule clarification pending
Available development time	Two days, as stated during discovery
Budget	No commercial budget
Initial environment	Local development server only
Primary language	English
Product quality	Fully functional application with persistent data and premium visual presentation
Technical architecture	Not selected


This document consolidates the original client brief and the subsequent approved discovery answers, including the December 4, 2026 scope reduction that removes quizzes and excludes assessments and assignments. Later answers supersede conflicting earlier requirements. Confirmed requirements, analyst proposals, assumptions, open questions and risks are separated. Competitor references do not imply feature parity. This document describes intended functionality, not an already implemented product.
Part A — Confirmed Requirements
1. Business
NEXORA is an institution-focused online course management platform that enables students to discover courses, enroll, access educational materials, track learning progress. Administrators manage courses, students, learning materials, enrollments and contact messages.
- Industry: Education and e-learning.
- Product scope: Basic course management system with additional approved polish; not a full enterprise LMS or commercial marketplace.
- Competitors and references: Coursera (course layout and navigation), Udemy (course browsing) and Moodle (learning management features).
- No commercial revenue model has been specified.
- No existing domain or hosting is available. Initial operation is local.
- No ongoing maintenance is required after submission; basic bug fixing and improvements may be included.
2. Business Goals
- Meet the original client's core requirements.
- Make course discovery, enrollment and learning material access easy.
- Centralize course, student and enrollment management.
- Provide students with visibility into learning progress.
- Deliver a fully functional university semester project with persistent data.
- Produce a professional portfolio-worthy experience with a cinematic, luxurious and futuristic identity.
- Balance complete core functionality with reusable visual polish within the two-day development constraint.
3. Target Customers and Audience
Audience	Intended use
Students within a specific institution	Discover courses, enroll, learn and track progress
Teachers and instructors	Educational stakeholders; represented through course instructor information rather than dedicated accounts
Educational institution	Intended organizational context; no institution account required
Administrators	Operate and manage the platform


Only Student and Administrator are confirmed authenticated roles. The specific institution name is not yet supplied.
4. Problems Being Solved
These problem statements are analyst interpretations of the approved objectives, not independently validated user research.
Problem addressed	Product capability
Difficulty finding relevant courses	Searchable course catalog with category filters
Limited course information	Individual course details
Complicated enrollment	Instant enrollment after login
Scattered learning resources	Centralized PDF and text materials
Limited visibility into learning	Progress tracking and Continue Learning
Manual course and student administration	Centralized administrative controls
Poor enrollment visibility	Enrollment monitoring and overview statistics
Unresolved contact inquiries	Stored contact messages accessible to administrators
Generic educational interface	Premium cinematic design with 3D and motion


5. Required Functionality
5.1 Public website
- PUB-01: Homepage with a full-screen cinematic hero and immersive scrolling sections.
- PUB-02: About Us page.
- PUB-03: Course catalog with course search and category filtering.
- PUB-04: Individual course details.
- PUB-05: Contact Us page with a working contact form that stores messages for administrators.
- PUB-06: Student registration and dedicated student login.
- PUB-07: Separate administrator login.
- PUB-08: No blog section.
Whether anonymous visitors can access the full course catalog and details is a proposed default, not explicitly confirmed.
5.2 Course information
Each course must support:
- Title.
- Description.
- Thumbnail.
- Instructor name.
- Category.
- Duration.
- PDF and text learning materials.
No video learning materials, modules or nested curriculum have been approved. The exact relationship between attached materials and lessons is still unresolved (see Section 20).
5.3 Student functionality
- STU-01: Register using full name, email and password.
- STU-02: Log in and log out.
- STU-03: View and edit personal profile.
- STU-04: Browse courses, search and filter by category, and view course details.
- STU-05: Instantly enroll in a course after login, without online payment or a separate approval workflow.
- STU-06: Access a personalized student dashboard and enrolled courses.
- STU-07: Access protected PDF and text learning materials.
- STU-08: Manually mark learning content complete; exact learning-unit structure pending.
- STU-09: View automatically calculated learning progress.
- STU-10: Continue Learning functionality.
- STU-12: Unenroll from courses.
5.4 Data persistence
The application must be fully functional and retain application data across normal usage and restarts. Relevant records include accounts, courses, materials, enrollments, progress and contact messages. The data storage mechanism has not been selected.
6. User Roles
Capability	Student	Administrator
Self-register	Yes	No
Dedicated login	Yes	Yes
Student dashboard and profile	Yes	No
Course enrollment and unenrollment	Yes	No student enrollment workflow specified for admin
Access learning materials	Yes, subject to access restrictions	Management
Record personal learning progress	Yes	No
Add, edit and delete eligible courses	No	Yes
Upload PDFs and manage course content	No	Yes
View, search, edit and deactivate students	No	Yes
Monitor enrollments	No	Yes
View platform statistics	No	Yes
View and mark contact messages as read	No	Yes


A visitor is a proposed unauthenticated access state, not a third authenticated role. Teacher, instructor, institution and super-administrator accounts are not in the approved scope.
7. Pages and Screens
The original client requested eight page groups: Home, About Us, Course Listing, Course Details, Student Registration and Login, Student Dashboard, Admin Dashboard and Contact Us. Separate administrator login is also confirmed.

The following is a proposed 21-screen/section inventory derived from approved functionality. It is not a requirement to implement 21 separate pages or routes.
Area	Proposed screen or section
Public / authentication	Home
Public / authentication	About Us
Public / authentication	Course Catalog
Public / authentication	Course Details
Public / authentication	Contact Us
Public / authentication	Student Login
Public / authentication	Student Registration
Public / authentication	Administrator Login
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


Final navigation, screen grouping and sitemap will be determined in the information architecture phase.
8. Integrations
No external integrations are required for the initial version. Payment gateways, shipping services, external LMSs, social authentication, email delivery, video hosting and external analytics are not part of the approved initial scope. The contact form stores messages within NEXORA rather than requiring email delivery.
9. Content Requirements
- New NEXORA logo and visual identity.
- Professional English-language website headings, descriptions and interface copy.
- Homepage and About Us copy; contact information (not yet supplied).
- Cinematic, visually consistent course thumbnails.
- Six to eight realistic sample courses across multiple categories.
- Fictional instructor information and fictional student accounts.
- Sample PDF and text learning materials, with completion tracking.
- Demonstration data only; no real student information.
- No blog content and no multilingual content requirement.
Actual course subjects, learning material copy, image sources, licensing, institution details and content ownership remain to be finalized. Sample lessons were approved in Round 4, but the precise learning structure is pending.
Proposed sample course catalog (not yet approved)
Course	Category
Introduction to Programming	Computer Science
Database Management Systems	Computer Science
Web Development Fundamentals	Development
UI/UX Design Principles	Design
Artificial Intelligence Fundamentals	Technology
Cybersecurity Essentials	Technology
Digital Marketing	Business
Business Communication	Professional Skills


10. E-commerce Requirements
E-commerce is explicitly excluded. No online payments or shipping are required. Shopping carts, checkout, order management, subscriptions and commercial billing are outside the approved scope. Course enrollment is an educational process, not a purchase workflow. No offline pricing policy has been defined.
11. Authentication Requirements
- AUTH-01: Student registration with full name, email and password.
- AUTH-02: Separate student and administrator login experiences.
- AUTH-03: Predefined administrator account; no public administrator registration.
- AUTH-04: Login and logout.
- AUTH-05: Editable student profile.
- AUTH-06: Role-based access and protected authenticated areas.
- AUTH-07: Secure password handling.
- AUTH-08: Administrator-controlled student account deactivation.
Password recovery, email verification, social login, change-password functionality and MFA are not approved for the current scope. Separate login experiences do not prescribe separate databases or authentication implementations. Credential policies and session behavior remain detailed design questions.
12. Administrator Requirements
ID	Requirement
ADM-01	Access protected administrator dashboard
ADM-02	View overview statistics
ADM-03	Add courses
ADM-04	Edit courses
ADM-05	Delete courses only when they have no enrollments
ADM-06	Upload PDF learning materials directly through the dashboard
ADM-07	Manage text learning materials as course content
ADM-08	View and search students
ADM-09	Edit student accounts
ADM-10	Deactivate student accounts
ADM-11	Monitor enrollments
ADM-12	View stored contact messages
ADM-13	Mark contact messages as read


Exact overview metrics and detailed enrollment monitoring fields remain unconfirmed. Permanent student deletion, manual enrollment by administrators, email replies, message deletion and advanced reporting are not approved.
Course deletion rule
- If a course has enrollments, permanent deletion is blocked.
- If a course has no enrollments, permanent deletion is allowed.
- Whether historical or cancelled enrollments count is still open. Do not silently assume that only active enrollments count.
Part B — Creative Requirements
13. 2D Visual Requirements
Attribute	Approved direction
Brand name	NEXORA
Visual atmosphere	Cinematic luxury combined with futuristic 3D
Color direction	Warm ivory, charcoal and muted gold
Heading typography	Elegant serif
Body typography	Modern sans-serif
Homepage	Full-screen cinematic hero and immersive scrolling
Course catalog and details	Premium editorial layouts, cinematic thumbnails and subtle dimensional interactions
Student and administrator dashboards	Premium dark appearance, restrained glass effects, subtle 3D accents and animated statistics
Responsive design	Desktop, laptop, tablet and mobile
Conventional blue-and-white theme	Rejected; superseded by the approved palette


Proposed design tokens (not yet approved)
Token	Proposed hex
Warm Ivory	#F4EFE6
Deep Charcoal	#191917
Muted Gold	#BDA477
Soft Sand	#DED5C6
Graphite	#292927
Antique Bronze	#8C7354


The exact shades require contrast validation. The proposed logo is a geometric N monogram with a NEXORA wordmark. Candidate taglines include “The art of learning” and “Knowledge beyond boundaries.” Exact fonts, logo geometry, taglines, spacing and component styles remain design proposals, not confirmed requirements.
Page-specific design direction
Area	Direction	Status
Homepage	Full-screen hero, interactive centerpiece, immersive scroll, editorial composition	Approved
Course catalog and details	Editorial layouts, premium thumbnails, subtle 3D interactions	Approved
Authentication	Split-screen forms with cinematic artwork	Proposed
Student and admin dashboards	Charcoal surfaces, glass effects, gold accents, animated stats and subtle depth	General direction approved; exact layout proposed
Learning environment	Distraction-free PDF/text reading and progress indicators	Layout proposed; core functions approved


14. Motion Requirements
The complete previously proposed motion direction was approved in Round 4.
ID	Motion behavior	Intended use
MOT-01	Cinematic entrances	Homepage hero
MOT-02	Text reveals	Major headings and sections
MOT-03	Floating 3D objects	Hero and selected decorative sections
MOT-04	Cursor-responsive movement	Interactive hero
MOT-05	Smooth scrolling	Public pages
MOT-06	Scroll-triggered reveals	Home and About Us
MOT-07	Subtle parallax	Selected visual sections
MOT-08	Magnetic buttons	Primary public-facing calls to action
MOT-09	Dimensional card tilt	Course cards
MOT-10	Page transitions	Navigation
MOT-11	Animated counters/statistics	Dashboards
MOT-12	Micro-interactions	Forms, buttons and controls
MOT-13	Loading states	Data-driven operations
MOT-14	Custom cinematic cursor	Selected public sections
MOT-15	Reduced-motion alternatives	Throughout the platform


Motion must not obstruct reading, navigation, form submission or administrative work. Touch devices and reduced-motion preferences must have suitable alternatives. No background music or sound effects.
15. 3D Requirements
- Immersive visual depth throughout the website, achieved through an interactive homepage hero, reusable 3D objects and atmospheric depth across public pages and dashboards.
- Primary subject: a cinematic combination of educational objects and abstract sculptures.
- Material language: glass, dark metal and warm metallic accents.
- Cinematic lighting and consistent visual identity.
- Subtle dimensional interactions in the course catalog and details.
- Subtle 3D accents in both dashboards.
- Adaptive effects for desktop, laptop, tablet and mobile; reduced-motion alternatives.
- No requirement for a separate complex real-time environment on every page.
Proposed visual motifs include sculptural open books, intertwined glass/metal rings, architectural stairs, prisms and abstract geometric objects. These are artistic suggestions only. Exact scene designs, assets, rendering methods and interaction techniques have not been selected. Reference imagery used in discovery is inspiration, not approved or licensed production content.
Part C — Quality Requirements
16. SEO Requirements
Basic SEO metadata is approved. Local development only is the approved deployment scope.

Proposed interpretation: descriptive page titles and meta descriptions, semantic heading hierarchy, meaningful image descriptions and clear page naming. Advanced SEO, keyword campaigns, public indexing and analytics are not required. Local-only hosting cannot demonstrate actual public search visibility.
17. Accessibility Requirements
- Accessible forms.
- Keyboard navigation.
- Readable color contrast.
- Reduced-motion support.
- Responsive layouts across the approved device types.
- Custom cursors and 3D interactions must not prevent standard navigation or essential functionality.
No specific WCAG conformance level or formal accessibility certification has been specified.
18. Performance Requirements
- Optimize visual assets.
- Adapt 3D effects to device capabilities.
- Provide smooth, non-obstructive animations and responsive layouts.
- Keep learning and administrative workflows usable without unnecessary visual interference.
- Balance visual fidelity with the two-day delivery constraint.
No measurable page-load time, response-time target, frame-rate target, file-size limit, browser matrix, device benchmark or concurrent-user requirement has been approved. These remain open quality details.
19. Security Requirements
ID	Requirement
SEC-01	Secure password handling
SEC-02	Role-based access control and separation of student/admin privileges
SEC-03	Protected dashboards and restricted administrative operations
SEC-04	Input validation
SEC-05	Protected learning materials
SEC-06	Validation of uploaded PDF files
SEC-07	No public administrator registration
SEC-08	Enforce student account deactivation
SEC-09	Enforce course deletion restrictions
SEC-10	Fictional demonstration student data only


Access restrictions must apply to actual operations, not merely to hidden interface controls. No specific authentication library, encryption scheme, session mechanism or storage architecture has been chosen. Detailed credential rules, session invalidation, backup and recovery, file limits and security test criteria remain to be specified.
20. Unknowns Requiring Clarification
ID	Open question	Priority (analyst assessment)
Q-01	How should attached materials be organized into completable learning units?	Critical
Q-04	What happens to progress after unenrollment and re-enrollment?	Medium
Q-05	Do historical or cancelled enrollments prevent permanent course deletion?	High
Q-06	Which student profile fields are editable?	Medium
Q-07	Can unauthenticated visitors access course listings and full course details?	Medium
Q-08	What are the allowed PDF upload size and validation limits?	Medium
Q-09	What is the institution name and contact information?	Low
Q-10	Which exact sample course subjects and materials should be used? Who supplies them?	Low
Q-11	Which exact logo, fonts, color values and 3D assets should be approved?	Design phase
Q-12	What measurable performance and browser/device acceptance criteria apply?	Medium
Q-13	Which statistics and enrollment fields should the admin dashboard show?	Medium
Q-14	How should Continue Learning select a material, and what should happen for a course with no materials?	Medium
Q-15	What are the exact submission date, university evaluation criteria and required documentation format?	High
Q-16	What credential/session rules and retention or backup expectations apply?	Medium


Immediate blocker: learning structure versus completion tracking
Round 4 selected a single course with a description and attached learning materials. It also approved manual lesson completion, automatic progress calculation and sample lessons. The following options reconcile those answers; none has been confirmed yet.

Option A — Flat learning units (recommended): A course contains individual PDF or text units. Each unit can be independently marked complete. There are no nested modules or separate lesson containers.

Option B — Simple lessons: A course contains named lessons. Each lesson can contain multiple PDF or text materials and can be marked complete.

Option C — Single course completion: All materials appear together and the student marks the whole course complete. This would simplify the previously approved progress behavior and needs explicit approval.

Option D — Custom structure: Defined by the project owner.

Proposed formula for Option A or B (not approved):
Progress (%) = (completed learning units / total learning units) * 100
Example: 2 completed units out of 5 gives 40% progress. Zero-unit behavior, rounding and re-enrollment behavior remain undefined. The recommendation is Option A because it preserves material access, manual completion and Continue Learning without a nested curriculum. Do not treat this recommendation as a final decision.
Part D — Working Assumptions
These are proposed defaults only. They must not be treated as confirmed client requirements until validated.
ID	Assumption
AS-01	Visitors can browse courses and course details without an account.
AS-02	Only students enrolled in a course can access its protected learning materials.
AS-03	Instructor names are course metadata rather than independent user accounts.
AS-04	A student cannot create duplicate active enrollments for the same course.
AS-07	Deactivated students cannot log in.
AS-08	Deactivation preserves existing student records.
AS-09	Contact messages include sender name, email, subject and message.
AS-10	Public pages primarily use warm ivory; dashboards primarily use charcoal.
AS-11	Fictional institution/contact details are used unless approved details are supplied.
AS-12	Overview statistics are calculated from actual persistent records rather than decorative numbers.
AS-13	Public hosting remains outside the immediate submission scope (consistent with the approved local-only deployment).


AS-03 and AS-13 follow directly from approved role and deployment boundaries; their presentation here records the practical interpretation rather than expanding scope.
Part E — Risks and Proposed Mitigations
Risk severity and mitigation are analyst assessments, not additional approved requirements.
ID	Risk	Severity	Proposed mitigation
R-01	Two-day deadline versus full functional and cinematic scope	Critical	Prioritize a working core and reuse visual patterns; track optional complexity separately
R-02	Learning structure remains unresolved	High	Confirm the completion unit before detailed specification
R-03	Excessive 3D complexity	High	Reuse coherent 3D assets and adapt complexity by device
R-04	Too many individually designed screens	High	Group related functionality and reuse components/design patterns
R-05	Heavy animations compromise usability or performance	High	Provide reduced-motion alternatives and non-obstructive interactions
R-06	Incomplete role or data protection	High	Validate access restrictions, input handling and uploaded files
R-07	Incomplete course content or unlicensed assets	Medium	Prepare 6–8 consistent demonstration courses and use appropriately licensed or original content
R-08	PDF upload and access complexity	Medium	Keep the learning material structure straightforward
R-09	Loss of student or enrollment history	High	Enforce course deletion and deactivation rules; clarify historical records
R-10	Scope creep from Coursera, Udemy or Moodle references	High	Freeze unapproved advanced LMS features
R-11	Local-only environment cannot demonstrate public SEO visibility	Medium	Prepare metadata without promising actual indexing
R-12	No commercial budget	Medium	Avoid mandatory paid services or assets
R-13	Unclear university evaluation and project acceptance criteria	High	Confirm university expectations and define testable acceptance criteria
R-14	Undefined performance targets	Medium	Establish practical quality checks for approved devices
R-15	No ongoing maintenance after submission	Medium	Provide clear setup instructions and document known limitations
R-16	Exact branding and asset choices not approved	Medium	Finalize visual design system before producing final assets


The two-day constraint is a significant feasibility risk, not a guarantee that all approved functionality and motion can be delivered within that time. Any scope reduction must be approved rather than silently applied.
Part F — Scope Boundaries
Confirmed in scope
- NEXORA public website, student portal and administrator portal.
- Persistent application data and fully working core functionality.
- Separate student/admin login, student registration, logout and editable profile.
- Predefined administrator account; no public admin registration.
- Course catalog, details, search and category filtering.
- Administrator-only course management, PDF uploads and text materials.
- Instant student enrollment and unenrollment.
- Protected materials, manual completion, automatic progress and Continue Learning (learning structure pending).
- Student management, enrollment monitoring and overview statistics.
- Contact form, stored messages and mark-as-read functionality.
- Six to eight realistic demonstration courses, fictional accounts and English content.
- Premium cinematic branding, warm ivory/charcoal/muted gold, interactive 3D, approved motion and adaptive responsive layouts.
- Basic SEO metadata, accessibility, optimized assets and core security controls.
- Local development, source code, setup instructions and project documentation.
Explicitly excluded or not approved for the current scope
- Payments, shipping, checkout, commercial subscriptions and shopping carts.
- Blog and multilingual functionality.
- External service integrations, mandatory email delivery, social login and public deployment.
- Separate teacher/instructor/institution/super-admin accounts.
- Live classes, video learning materials, quizzes (including MCQs, attempts, results and automatic scoring), assignments, examinations, assessment management, grading systems, certificates, forums, ratings/reviews and gamification.
- AI assistants, personalized recommendations, advanced analytics/reporting and wishlists.
- Public administrator registration, MFA, email verification and password recovery.
- Background music and interaction sounds.
- Ongoing post-submission maintenance.
Some items in this list were explicitly rejected; others were simply not approved. Their exclusion from the current scope does not prohibit future versions.
Part G — Final Deliverables
These are planned delivery items, not completed work.
- [ ] Fully functional NEXORA website.
- [ ] Complete project source code.
- [ ] Persistent application data.
- [ ] Six to eight realistic demonstration courses across multiple categories.
- [ ] Sample PDF/text learning materials.
- [ ] Fictional student accounts and predefined administrator account.
- [ ] Cinematic visual/3D assets and approved motion behavior.
- [ ] Responsive public pages and protected student/admin interfaces.
- [ ] Core access restrictions and input/file validation.
- [ ] Local setup and run instructions.
- [ ] Project documentation.
Presentation slides, demonstration videos and formal certifications were not selected as required deliverables.
Part H — Proposed Development Workflow
The following sequence is an analyst recommendation. Given the two-day deadline, phases should be lightweight and may overlap.
1. Product discovery — four interview rounds completed; final clarification pending.
2. Product Requirements Document (PRD) — define business rules and acceptance criteria.
3. Information architecture — sitemap, navigation and screen inventory.
4. UX/user flows — public, student and administrator journeys.
5. UI design system — branding, typography, colors and components.
6. 3D and motion direction — scene and asset planning, interactions and fallback behavior.
7. Technical architecture — select technologies and define application/data structure only after requirements validation.
8. Implementation planning — prioritize tasks against the two-day constraint.
9. Development — implement core functionality and visual experience.
10. Testing and quality assurance — functionality, access control, responsiveness, accessibility and performance.
11. Documentation and delivery — final academic submission and portfolio preparation.
Part I — Discovery Decision History
Round	Approved decisions
1 — Product vision	Basic client-specified OCMS with added polish; semester and portfolio purpose; institution-focused audience; persistent functionality; cinematic luxury and immersive 3D; two-day constraint
2 — Functionality	Student/admin roles; admin-only course management; course metadata; PDF/text materials; instant enrollment; student progress/profile; admin overview and management; search/filter; simple quizzes (superseded by scope reduction); separate logins; student deactivation; stored contact messages
3 — Creative direction	NEXORA name; cinematic luxury/futuristic 3D; warm ivory/charcoal/muted gold; serif headings/sans-serif body; educational/abstract sculptures; glass/dark metal/warm metallic accents; cinematic hero; reusable 3D; editorial catalog; dark dashboards; custom cursor on selected public sections; no sound; balanced delivery
4 — Final discovery	Attached course materials; direct PDF upload; one auto-scored MCQ quiz per course (superseded by scope reduction); manual completion and automatic progress; predefined admin; name/email/password registration; logout/editable profile; unenrollment; deletion only with no enrollments; messages marked read; 6–8 courses; full proposed motion; responsive/adaptive 3D; accessibility and security controls; local-only/basic SEO; fictional data; source/setup/docs
Scope revision — December 4, 2026	Remove quizzes, quiz authoring, scoring, attempts, results and assessment screens; exclude assignments, examinations, grading and certificates. Other approved functionality and creative direction remain unchanged.


The original blue-and-white theme was superseded by the project owner's new visual direction. No teacher account, commercial marketplace or advanced LMS scope was added. Round 1 uncertainty over course management ownership was resolved by Round 2: administrators only. Round 3 uncertainty over motion was resolved by Round 4: the complete proposed motion direction was approved.
Part J — Discovery Status and Handoff
Metric	Status
Discovery interviews	4 of 4 completed
Original requirement categories	20 of 20 analyzed
Authenticated roles	2
Original requested page groups	8
Proposed screen/section inventory	21
Planned sample courses	6–8
Available development time at discovery	2 days
Immediate clarification	Learning structure and completion unit
Technical architecture decisions	None
Implementation status	Not started in this discovery record


Analyst Disclosures
- Scope revision: only assessment-related functionality has been removed. Progress tracking, Continue Learning and other previously approved features remain in scope; their simplification is not assumed. Requirement identifiers retain their original values for traceability, with gaps for removed items.
- Problem statements, requirement identifiers, risk ratings and recommended priorities are analyst-derived.
- The exact palette, logo, taglines, fonts, sample course topics, page inventory, progress formula, learning-unit recommendation and detailed layout suggestions remain unapproved proposals.
- Several detailed rules remain open, including historical enrollments, re-enrollment behavior, public course access and quality benchmarks.
- The main functional blocker is the inconsistency between attached learning materials and lesson completion. Option A has been recommended but not selected by the project owner.
- The two-day deadline is the principal delivery risk. No feasibility guarantee has been made.
- No programming language, framework, database, API design, authentication mechanism, hosting provider, animation library, 3D engine or technical architecture has been chosen.