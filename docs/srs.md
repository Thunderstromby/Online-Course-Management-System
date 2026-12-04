NEXORA — Software Requirements Specification (SRS)
Document Control
Attribute	Details
Project name	NEXORA
Full name	Online Course Management System (OCMS)
Document	Software Requirements Specification
Suggested filename	srs.md
Version	1.0
Date	December 4, 2026
Status	Draft — Pending Requirements Validation
Project type	University Semester Project
Secondary purpose	Professional Portfolio
Development duration	2 days
Commercial budget	None
Deployment environment	Local development server
Primary language	English
Technical architecture	Not selected
Technology stack	Not selected

Reference Documents
- discovery.md — Product Discovery Notes
- scope.md — Project Scope & Quote, referenced in the client agreement
- agreement.md — Client Agreement
This specification follows the supplied discovery notes and client agreement, including the latest scope reduction removing quizzes, assignments and assessment-related functionality. The supplied agreement remains a draft, and a distinct Scope & Quote document was not present among the attachments. Pasted text.txt
Pasted text (3).txt

Requirement Classification
Classification	Meaning
Confirmed	Supported by approved discovery requirements
Derived	Technical requirement necessary to support confirmed functionality
Assumption	Proposed behavior requiring approval
Open	Unresolved requirement or business rule
Excluded	Outside the current project scope

The word shall indicates a mandatory requirement within the confirmed or derived scope. Assumptions and open questions are not considered approved requirements.

1. Project Overview
1.1 Introduction
NEXORA is an institution-focused Online Course Management System designed to simplify course discovery, student enrollment, learning material access, progress tracking and administrative management.

The application shall provide a fully functional educational experience combined with a premium cinematic, luxurious and futuristic visual identity.

NEXORA is a basic course management platform, not a commercial course marketplace or an enterprise-level Learning Management System.
1.2 System Components
NEXORA
Online Course Management System
Public Website
Discovery, contact and registration

Student Portal
Enrollment, learning and progress

Admin Portal
Management and monitoring


Persistent Application Data
Accounts, courses, materials, enrollments, progress and messages

This represents the conceptual system structure, not a selected technical architecture.
1.3 Project Constraints
ID	Constraint
CON-01	Available development time is two days.
CON-02	No commercial development budget is available.
CON-03	Initial deployment shall be local only.
CON-04	Only two authenticated user roles are included.
CON-05	No mandatory external service integrations.
CON-06	Demonstration data shall be fictional.
CON-07	Visual effects shall not compromise core functionality.
CON-08	Technologies shall be selected in the architecture phase.
CON-09	Unapproved functionality shall not be introduced.


2. Objectives
ID	Objective
OBJ-01	Simplify course discovery through browsing, searching and filtering.
OBJ-02	Enable students to enroll in courses without payment or manual approval.
OBJ-03	Provide centralized access to PDF and text learning materials.
OBJ-04	Allow students to monitor their learning progress.
OBJ-05	Centralize course, student and enrollment management.
OBJ-06	Provide administrators with basic operational statistics.
OBJ-07	Store and manage contact inquiries.
OBJ-08	Deliver a responsive, accessible and secure application.
OBJ-09	Maintain persistent application data.
OBJ-10	Establish a premium cinematic visual identity.
OBJ-11	Deliver a functional academic project suitable for a professional portfolio.


3. Target Users
Target user	Purpose
Students	Discover courses, enroll, access materials and track progress.
Administrators	Manage platform content, students, enrollments and messages.
Teachers and instructors	Educational stakeholders represented through instructor information.
Educational institution	Organizational context for the platform.
Website visitors	Access public information and registration opportunities, subject to confirmed access rules.

Teachers and institutions shall not have separate authenticated accounts.

The specific educational institution has not yet been identified.

4. User Roles
4.1 Visitor
An unauthenticated access state rather than a registered user role.

Visitors can access public informational pages, student registration and login interfaces.

Anonymous access to the complete course catalog and course details remains an assumption.
4.2 Student
A registered user who can manage personal learning activities, enroll in courses, access protected materials and maintain a personal profile.
4.3 Administrator
A predefined privileged user responsible for managing courses, learning materials, students, enrollments and contact messages.
4.4 Role Permission Matrix
Permission	Visitor	Student	Admin
Access public pages	✓	✓	✓
Browse course catalog	Pending	✓	✓
View course details	Pending	✓	✓
Register student account	✓	—	—
Access student dashboard	—	✓	—
Access admin dashboard	—	—	✓
Edit own student profile	—	✓	—
Enroll in courses	—	✓	—
Unenroll from courses	—	✓	—
Access protected learning content	—	Restricted	Management
Record personal progress	—	✓	—
Create courses	—	—	✓
Edit courses	—	—	✓
Delete eligible courses	—	—	✓
Upload learning materials	—	—	✓
Manage students	—	—	✓
Monitor platform enrollments	—	—	✓
View administrative statistics	—	—	✓
View contact messages	—	—	✓
Mark contact messages as read	—	—	✓

No teacher, instructor, institution or super-administrator role shall be implemented. Pasted text.txt


5. Functional Requirements
5.1 Public Website
ID	Requirement
PUB-01	The system shall provide a homepage with a full-screen cinematic hero and immersive scrolling sections.
PUB-02	The system shall provide an About Us page.
PUB-03	The system shall provide a searchable course catalog with category filtering.
PUB-04	The system shall provide individual course details.
PUB-05	The system shall provide a functional contact form that stores submitted messages.
PUB-06	The system shall provide student registration and a dedicated student login.
PUB-07	The system shall provide a separate administrator login.
PUB-08	The system shall not include a blog section.

5.2 Course Information
Every course shall support the following information:
ID	Attribute
CRS-01	Course title
CRS-02	Course description
CRS-03	Course thumbnail
CRS-04	Instructor name
CRS-05	Course category
CRS-06	Course duration
CRS-07	Associated PDF learning materials
CRS-08	Associated text learning materials

The system shall not require instructor accounts, video lessons or nested curriculum structures.

The mandatory field rules, duration format and maximum field lengths remain open.
5.3 Student Management and Learning
ID	Requirement
STU-01	Students shall register using full name, email address and password.
STU-02	Students shall be able to log in and log out.
STU-03	Students shall be able to view and edit their personal profiles.
STU-04	Students shall be able to browse, search and filter courses and view course details.
STU-05	Authenticated students shall be able to enroll instantly without payment or administrator approval.
STU-06	Students shall have a personalized dashboard containing their enrolled courses.
STU-07	Students shall be able to access authorized PDF and text learning materials.
STU-08	Students shall be able to manually mark learning content as complete.
STU-09	The system shall automatically calculate learning progress.
STU-10	The system shall provide Continue Learning functionality.
STU-12	Students shall be able to unenroll from courses.

The original requirement identifier STU-11 remains unused to preserve traceability following the removal of quizzes.
5.4 Enrollment Requirements
ID	Requirement	Status
ENR-01	Enrollment requires student authentication.	Confirmed
ENR-02	Enrollment occurs without payment.	Confirmed
ENR-03	Enrollment does not require administrator approval.	Confirmed
ENR-04	Enrollment records shall persist.	Confirmed
ENR-05	Students can view their enrolled courses.	Confirmed
ENR-06	Students can unenroll.	Confirmed
ENR-07	Duplicate active enrollments shall be prevented.	Assumption
ENR-08	Protected course content shall be restricted to enrolled students and authorized administrators.	Assumption
ENR-09	Unenrollment shall revoke student access to the course's protected materials.	Assumption

5.5 Learning Material Requirements
ID	Requirement
LRN-01	The system shall support PDF learning materials.
LRN-02	The system shall support text learning materials.
LRN-03	Learning materials shall be associated with their respective courses.
LRN-04	Administrators shall upload PDFs directly through the admin dashboard.
LRN-05	Administrators shall manage text learning content.
LRN-06	Learning content shall be protected against unauthorized access.
LRN-07	Students shall be able to access authorized learning materials.
LRN-08	The system shall validate uploaded PDF files.

The choice between browser-based PDF viewing and authorized file downloading has not been finalized.
5.6 Learning Progress Requirements
ID	Requirement	Status
PRG-01	Students can manually mark learning content complete.	Confirmed
PRG-02	Progress is calculated automatically.	Confirmed
PRG-03	Progress persists across normal application usage and restarts.	Confirmed
PRG-04	Students can view their learning progress.	Confirmed
PRG-05	Students can use Continue Learning.	Confirmed
PRG-06	Individual PDF or text materials serve as completable learning units.	Assumption
PRG-07	Repeated completion requests do not increase progress incorrectly.	Derived

Proposed Learning Structure — Pending Approval
Course
Title, description, instructor, category and duration
Material 01
PDF✓ Complete


Material 02
Text✓ Complete


Material 03
PDFIncomplete



Recommended flat learning structure without nested modules.
Proposed calculation:
\[
\text{Progress}=\frac{\text{Completed learning units}}{\text{Total learning units}}\times100
\]

Example: Course progress

40%



2 of 5 learning units completed.
This formula and flat material structure are recommendations, not approved business rules.

Progress retention, zero-material behavior, rounding, material updates and Continue Learning selection require confirmation. Pasted text.txt

5.7 Contact Form
ID	Requirement	Status
CNT-01	Provide a functional contact form.	Confirmed
CNT-02	Validate submitted information.	Confirmed
CNT-03	Persist submitted contact messages.	Confirmed
CNT-04	Allow administrators to view messages.	Confirmed
CNT-05	Allow administrators to mark messages as read.	Confirmed
CNT-06	Collect sender name, email, subject and message.	Assumption
CNT-07	Display successful or failed submission feedback.	Derived

No automated email delivery, email replies or message deletion is included.
5.8 Content Requirements
ID	Requirement
CTN-01	Provide six to eight realistic demonstration courses.
CTN-02	Include courses across multiple categories.
CTN-03	Provide sample PDF and text learning materials.
CTN-04	Provide fictional student accounts.
CTN-05	Provide fictional instructor information.
CTN-06	Provide a predefined administrator account.
CTN-07	Use professional English-language interface content.
CTN-08	Provide a NEXORA logo and visual identity.
CTN-09	Provide visually consistent cinematic course thumbnails.
CTN-10	Do not use real student information in demonstration data.


6. Non-Functional Requirements
ID	Category	Requirement
NFR-01	Usability	Navigation and essential workflows shall be understandable and consistent.
NFR-02	Responsiveness	The application shall support desktop, laptop, tablet and mobile layouts.
NFR-03	Accessibility	Forms, navigation and interactive controls shall be accessible.
NFR-04	Security	Accounts, administrative operations and protected content shall be secured.
NFR-05	Persistence	Application data shall survive normal application restarts.
NFR-06	Reliability	Failed operations shall not be presented as successful.
NFR-07	Data integrity	Operations shall preserve valid relationships between application records.
NFR-08	Performance	Visual assets and interactive effects shall be optimized.
NFR-09	Visual consistency	All interfaces shall follow the approved NEXORA visual direction.
NFR-10	Motion accessibility	Reduced-motion alternatives shall be supported.
NFR-11	Maintainability	Complete source code and setup documentation shall be delivered.
NFR-12	Error handling	Invalid inputs and failed operations shall receive understandable feedback.
NFR-13	Localization	The application shall use English.
NFR-14	Privacy	Demonstration student information shall be fictional.
NFR-15	Adaptability	Complex visual effects shall adapt to device capabilities.

Reliability, data integrity and error-handling details are derived requirements supporting the approved functional scope.

Quantitative performance targets, availability guarantees, browser compatibility matrices and formal accessibility conformance levels have not been agreed.

7. User Journeys
These journeys are derived from approved functionality. Exact navigation, screen grouping and interaction designs will be defined during information architecture and UX design.
7.1 Course Discovery Journey
Anonymous course browsing is pending approval.
7.2 Student Registration and Enrollment
No checkout, payment or administrator approval is required.
7.3 Student Learning Journey

7.4 Additional User Journeys
Journey	Sequence
Continue Learning	Login → Dashboard → Continue Learning → Authorized course content
Unenrollment	Login → Enrolled course → Unenroll → Update enrollment records
Profile management	Login → Profile → Edit permitted information → Validate → Save
Contact submission	Contact page → Complete form → Validate → Store message → Show confirmation
Admin course creation	Admin login → Course management → Add course → Validate → Save course → Manage materials
Admin course editing	Admin login → Course management → Select course → Edit → Validate → Save
Student management	Admin login → Student management → Search/select student → Edit or deactivate → Save
Enrollment monitoring	Admin login → Enrollment monitoring → View enrollment records
Contact management	Admin login → Contact messages → Open message → Mark as read

7.5 Administrator Course Deletion Journey
Whether historical or cancelled enrollments count remains unresolved.

8. Pages
The following 21-screen inventory is a proposed grouping of approved functionality. It does not require 21 individually implemented routes.
8.1 Public and Authentication Pages
ID	Page	Purpose
PG-01	Home	Introduce NEXORA and provide course discovery entry points.
PG-02	About Us	Present platform and institutional information.
PG-03	Course Catalog	Display searchable and filterable courses.
PG-04	Course Details	Present individual course information and enrollment access.
PG-05	Contact Us	Provide contact information and submission form.
PG-06	Student Login	Authenticate students.
PG-07	Student Registration	Create student accounts.
PG-08	Administrator Login	Authenticate administrators separately.

8.2 Student Portal
ID	Page or section	Purpose
PG-09	Student Dashboard	Present personal learning overview.
PG-10	My Courses	Display enrolled courses.
PG-11	Course Learning	Access materials, completion controls and progress.
PG-12	Student Profile	View and edit permitted personal information.

8.3 Administrator Portal
ID	Page or section	Purpose
PG-13	Admin Dashboard	Display overview statistics.
PG-14	Course Management	View and manage courses.
PG-15	Add Course	Create courses.
PG-16	Edit Course	Modify course information.
PG-17	Learning Material Management	Upload PDFs and manage text content.
PG-18	Student Management	View and search student accounts.
PG-19	Edit Student	Modify permitted student information or deactivate an account.
PG-20	Enrollment Monitoring	View enrollment records.
PG-21	Contact Messages	Read stored messages and update read status.

Final URLs, sitemap, navigation hierarchy and page grouping shall be determined later. Pasted text.txt


9. Features
9.1 Included Feature Inventory
Feature group	Included functionality
Public website	Home, About, Contact, course catalog and course details
Authentication	Student registration, separate logins and logout
Student profile	View and edit personal information
Course discovery	Search and category filtering
Enrollment	Instant enrollment and unenrollment
Learning	PDF and text materials
Progress	Manual completion and automatic progress
Learning continuity	Continue Learning
Course administration	Add, edit and conditionally delete courses
Material administration	PDF upload and text content management
Student administration	View, search, edit and deactivate
Enrollment administration	Enrollment monitoring
Dashboard statistics	Basic operational overview
Contact management	Store, view and mark messages as read
Branding	Premium cinematic visual identity
Motion	Approved animation and interaction effects
3D experience	Interactive hero and reusable dimensional elements
Quality	Responsiveness, accessibility, security and optimization
Delivery	Source code, documentation and local setup

9.2 Explicitly Excluded Features
Assessments

Quizzes, MCQs, assignments, examinations, automatic scoring, grading and certificates.



Advanced learning

Video learning materials, live classes and nested curriculum modules.



Commercial functionality

Payments, shopping carts, checkout, subscriptions, billing and shipping.



Additional roles

Teacher, instructor, institution and super-administrator accounts.



Advanced authentication

Password recovery, password changing, email verification, MFA and social login.



Community functionality

Blogs, forums, ratings, reviews, wishlists and gamification.



Artificial intelligence

AI assistants and personalized recommendations.



Advanced administration

Permanent student deletion, administrator-driven enrollment, contact message deletion and email replies.



External services

External integrations, email delivery and advanced analytics.



Infrastructure

Public hosting, domain registration and ongoing maintenance.



Additional creative scope

Background music, sound effects and complex standalone 3D environments for every page.



Any addition to this excluded scope requires explicit approval.

10. Admin Requirements
ID	Requirement
ADM-01	Administrators shall access a protected dashboard.
ADM-02	Administrators shall view platform overview statistics.
ADM-03	Administrators shall create courses.
ADM-04	Administrators shall edit courses.
ADM-05	Administrators shall delete courses only when no enrollments exist.
ADM-06	Administrators shall upload PDF materials directly through the dashboard.
ADM-07	Administrators shall manage text learning materials.
ADM-08	Administrators shall view and search students.
ADM-09	Administrators shall edit permitted student information.
ADM-10	Administrators shall deactivate student accounts.
ADM-11	Administrators shall monitor enrollments.
ADM-12	Administrators shall view stored contact messages.
ADM-13	Administrators shall mark contact messages as read.

10.1 Administrator Dashboard Statistics
The following metrics are proposed, not finalized:
Proposed metric	Intended meaning
Total courses	Number of stored courses
Total students	Number of student accounts
Total enrollments	Number of enrollment records, subject to agreed status rules
Active students	Number of non-deactivated student accounts
Unread messages	Number of contact messages not marked as read

Statistics are proposed to be calculated from actual persistent data rather than decorative or hardcoded numbers.

The final metric selection and enrollment table fields remain open.
10.2 Course Deletion Rules
Condition	Required behavior
Course has enrollments	Block permanent deletion.
Course has no enrollments	Allow permanent deletion.
Course has historical or cancelled enrollments	Pending clarification.
Course does not exist	Handle the operation without changing unrelated data.
Unauthorized deletion request	Reject the request.

10.3 Student Deactivation Rules
Deactivation is an approved requirement. The following implementation-level behavior remains subject to validation.
Behavior	Status
Administrator can deactivate a student account	Confirmed
Deactivation restrictions must be enforced	Confirmed
Deactivated students cannot initiate new logins	Assumption
Existing student records are preserved	Assumption
Existing sessions are invalidated	Open
Administrators can reactivate deactivated accounts	Open

Permanent student deletion is excluded.

11. Authentication
ID	Requirement
AUTH-01	Student registration shall collect full name, email and password.
AUTH-02	Students and administrators shall have separate login experiences.
AUTH-03	The system shall provide a predefined administrator account.
AUTH-04	Authenticated users shall be able to log out.
AUTH-05	Students shall have editable profiles.
AUTH-06	Authenticated areas shall require appropriate access privileges.
AUTH-07	Passwords shall be handled securely.
AUTH-08	Student account deactivation shall be enforced.
AUTH-09	Invalid authentication attempts shall not grant access.
AUTH-10	Public administrator registration shall not be available.

11.1 Registration Validation
The following are derived or proposed validation rules.
Field	Validation
Full name	Required; reject empty or whitespace-only values.
Email	Required; validate email format.
Email uniqueness	Proposed unique account identifier; confirmation required.
Password	Required; securely handled. Minimum length and complexity remain open.

11.2 Authentication Open Questions
The password policy, session lifetime, authentication persistence, administrator credential initialization, duplicate-email behavior, active session handling and post-registration login behavior have not been finalized.

No authentication library, token format, session mechanism or credential storage technology has been selected.

12. Authorization
Authorization determines which data and operations an authenticated user is permitted to access.
ID	Requirement
AZ-01	The system shall separate student and administrator privileges.
AZ-02	Unauthenticated users shall not access protected dashboards.
AZ-03	Students shall not execute administrator operations.
AZ-04	Students shall not access another student's private profile or progress records.
AZ-05	Course management shall be restricted to administrators.
AZ-06	Student management shall be restricted to administrators.
AZ-07	Enrollment monitoring across the platform shall be restricted to administrators.
AZ-08	Contact message management shall be restricted to administrators.
AZ-09	Learning materials shall be protected from unauthorized access.
AZ-10	Authorization shall be enforced on actual system operations, not only through hidden interface controls.
AZ-11	Account deactivation restrictions shall be enforced.

The proposed material-access rule is that a student must be enrolled in the corresponding course. This remains an assumption requiring confirmation.

13. Database Requirements
13.1 General Requirements
The system shall maintain persistent storage for accounts, courses, learning materials, enrollments, completion records and contact messages.

This section defines conceptual data requirements only. It does not select a database engine, relational or non-relational storage model, table structure or physical implementation.
13.2 Conceptual Data Entities
Entity	Purpose
User Account	Store authentication and user identity information.
Course	Store course metadata.
Category	Represent course classifications.
Learning Material	Represent associated PDF and text content.
Enrollment	Represent the association between a student and a course.
Learning Progress	Store completion information.
Contact Message	Store submitted inquiries and their read status.

Category may ultimately be an independent entity or a course attribute. A separate physical table is not mandatory.
13.3 Conceptual Data Model
Conceptual relationships only. Dashed connections depend on the approved completion-unit structure.
13.4 Logical Data Dictionary
The following fields are derived or proposed logical attributes. They are not finalized database columns.
Entity	Logical attributes
User Account	Unique identifier, full name, email, protected credential representation, role, account status
Course	Unique identifier, title, description, thumbnail reference, instructor name, category, duration
Category	Category identifier or value, category name
Learning Material	Unique identifier, course association, material type, PDF reference or text content
Enrollment	Unique identifier, student association, course association
Learning Progress	Student association, course or enrollment association, learning-unit association, completion information
Contact Message	Unique identifier, message content, read status; proposed sender name, email and subject

Creation dates, update timestamps, material titles, ordering, enrollment dates and historical status fields are proposed technical attributes requiring detailed design.
13.5 Data Integrity Requirements
ID	Requirement
DB-01	Application records shall persist across restarts.
DB-02	Individual records shall be uniquely identifiable.
DB-03	Learning materials shall reference valid courses.
DB-04	Enrollments shall reference valid students and courses.
DB-05	Progress records shall reference valid learning associations.
DB-06	Invalid data relationships shall be prevented.
DB-07	Course deletion restrictions shall be enforced.
DB-08	Passwords shall not be stored as readable plaintext.
DB-09	Unauthorized operations shall not modify persistent data.
DB-10	Failed operations shall not leave inconsistent partial records.
DB-11	Duplicate active enrollment prevention is proposed.
DB-12	Student deactivation shall be supported without requiring permanent deletion.

13.6 Database Open Questions
- Whether historical enrollments are retained.
- Whether progress survives unenrollment and re-enrollment.
- How completion units are represented.
- How progress is affected by material updates and deletions.
- Whether email addresses must be unique.
- Whether categories are predefined or managed as course attributes.
- PDF and thumbnail storage mechanisms.
- Data retention, backup and recovery expectations.
- Dependent-record handling when an eligible course is deleted.

14. API Requirements
14.1 General Requirements
This section specifies logical system operations that must be supported. It does not mandate REST, GraphQL, HTTP endpoints, microservices or any particular frontend/backend architecture.

If an API-based architecture is selected, these capabilities shall be exposed through appropriately protected interfaces.
14.2 Authentication Operations
ID	Operation	Access
API-01	Register student	Unauthenticated
API-02	Authenticate student	Unauthenticated
API-03	Authenticate administrator	Unauthenticated
API-04	Logout	Authenticated
API-05	Retrieve own student profile	Student
API-06	Update own student profile	Student

14.3 Course Operations
ID	Operation	Access
API-07	Retrieve course catalog	Student; public access pending
API-08	Retrieve course details	Student; public access pending
API-09	Search courses	Authorized catalog users
API-10	Filter courses by category	Authorized catalog users
API-11	Create course	Admin
API-12	Update course	Admin
API-13	Delete eligible course	Admin

14.4 Enrollment and Learning Operations
ID	Operation	Access
API-14	Enroll in course	Student
API-15	Unenroll from course	Student
API-16	Retrieve own enrollments	Student
API-17	Retrieve authorized learning materials	Authorized student/admin
API-18	Upload PDF material	Admin
API-19	Manage text learning content	Admin
API-20	Record learning completion	Student
API-21	Retrieve calculated progress	Student
API-22	Retrieve Continue Learning destination	Student

14.5 Administration and Contact Operations
ID	Operation	Access
API-23	Retrieve student records	Admin
API-24	Search students	Admin
API-25	Retrieve individual student record	Admin
API-26	Update student information	Admin
API-27	Deactivate student account	Admin
API-28	Retrieve enrollment records	Admin
API-29	Retrieve overview statistics	Admin
API-30	Submit contact message	Public
API-31	Retrieve contact messages	Admin
API-32	Mark contact message as read	Admin

14.6 Interface Behavior
ID	Derived requirement
INT-01	Validate all incoming operation data.
INT-02	Verify required authentication and permissions.
INT-03	Provide a distinguishable success or failure result.
INT-04	Handle missing or nonexistent records safely.
INT-05	Return understandable validation information.
INT-06	Prevent unauthorized disclosure of sensitive information.
INT-07	Handle unexpected internal failures without corrupting data.
INT-08	Prevent duplicate completion records from inflating progress.
INT-09	Do not expose passwords, internal credentials or sensitive error details.

14.7 Proposed Error Categories
Error category	Meaning
Invalid input	Required information is missing or invalid.
Unauthenticated	Authentication is required or invalid.
Unauthorized	User lacks the required permissions.
Not found	Requested record does not exist.
Business-rule conflict	Operation violates a rule, such as prohibited course deletion.
Upload failure	File validation or storage operation failed.
Connectivity failure	The application cannot communicate with the required operation.
Internal failure	An unexpected application error occurred.

Exact API paths, request formats, response schemas, status codes and authentication mechanisms will be defined during technical architecture.

15. Payment Requirements
Status: Not applicable to the application.

NEXORA shall provide enrollment without requiring online payment.
Requirement	Status
Payment gateway	Excluded
Shopping cart	Excluded
Checkout	Excluded
Payment verification	Excluded
Transaction history	Excluded
Subscriptions	Excluded
Commercial billing	Excluded
Refund processing	Excluded
Shipping	Excluded

No payment-related pages, integrations or data entities are required.

Project development payment milestones are separate from application functionality. No commercial project fee has been agreed.

16. Email Requirements
Email addresses shall be supported as account information and, subject to confirmation, contact form information.

No outbound email system is required.
Capability	Status
Student registration email field	Included
Email format validation	Derived
Contact sender email field	Assumption
Registration confirmation email	Excluded
Email verification	Excluded
Password reset email	Excluded
Enrollment confirmation email	Excluded
Automated notifications	Not approved
Administrator email replies	Excluded
External email delivery service	Excluded

Contact inquiries shall be stored within NEXORA and accessed through the administrator dashboard.

17. Search Requirements
17.1 Course Search
ID	Requirement
SRC-01	Students shall be able to search the course catalog.
SRC-02	Students shall be able to filter courses by category.
SRC-03	Search and filter results shall present matching courses.
SRC-04	Search operations shall handle cases where no matching courses exist.

17.2 Student Search
ID	Requirement
SRC-05	Administrators shall be able to search student records.
SRC-06	Student search shall be restricted to authorized administrators.
SRC-07	Student search shall handle no-result conditions.

17.3 Proposed Search Behavior
Setting	Proposed behavior
Course searchable field	Course title
Additional course fields	Description and instructor name, pending approval
Student searchable fields	Full name and email
Matching	Case-insensitive partial matching
Empty search query	Display available unfiltered records
Search and category combination	Apply both conditions
Clearing filters	Restore the available catalog
No matching results	Display an informative empty state

These matching rules are proposed defaults. The exact search algorithm, sorting behavior and pagination requirements are not approved.

AI-powered search, personalized recommendations and advanced search infrastructure are excluded.

18. SEO Requirements
Basic SEO metadata is included.
ID	Requirement	Status
SEO-01	Support basic page metadata.	Confirmed
SEO-02	Provide descriptive page titles.	Proposed
SEO-03	Provide meaningful meta descriptions for public pages.	Proposed
SEO-04	Use a logical heading hierarchy.	Proposed
SEO-05	Provide meaningful descriptions for relevant images.	Proposed
SEO-06	Use understandable page naming.	Proposed

Advanced SEO campaigns, keyword research services, public indexing guarantees, search-engine integrations and public ranking measurements are excluded.

Because NEXORA is locally deployed, actual public search visibility cannot be demonstrated.

19. Accessibility Requirements
ID	Requirement
ACC-01	Forms shall be accessible and understandable.
ACC-02	Essential navigation shall support keyboard interaction.
ACC-03	Text shall maintain readable color contrast.
ACC-04	Reduced-motion alternatives shall be available.
ACC-05	Layouts shall adapt to supported device types.
ACC-06	Custom cursor effects shall not prevent ordinary navigation.
ACC-07	3D content shall not block essential functionality.

19.1 Derived Accessibility Checks
Interface element	Expected behavior
Form inputs	Understandable labels and validation feedback
Buttons	Clear purpose and keyboard operation
Links	Recognizable and navigable
Keyboard focus	Visible focus indication
Decorative 3D elements	Do not obstruct interactive controls
Animations	Respect reduced-motion alternatives
Touch interactions	Essential actions do not depend on hover
Images	Relevant descriptive text where appropriate
Progress indicators	Meaning conveyed through more than color alone
Error messages	Understandable without relying solely on color

No specific WCAG conformance level or formal accessibility certification has been agreed.

20. Security Requirements
ID	Requirement
SEC-01	Passwords shall be handled securely.
SEC-02	Role-based access controls shall separate user privileges.
SEC-03	Administrative dashboards and operations shall be protected.
SEC-04	User inputs shall be validated.
SEC-05	Learning materials shall be protected.
SEC-06	Uploaded PDF files shall be validated.
SEC-07	Public administrator registration shall be prohibited.
SEC-08	Student account deactivation shall be enforced.
SEC-09	Course deletion restrictions shall be enforced.
SEC-10	Demonstration student data shall be fictional.

20.1 Derived Security Controls
ID	Requirement
SEC-11	Passwords shall use a secure, non-reversible storage representation.
SEC-12	Private student records shall not be accessible to other students.
SEC-13	Unauthorized direct requests shall be rejected.
SEC-14	Submitted text shall be handled safely to prevent unintended executable content.
SEC-15	Data operations shall protect against injection-related vulnerabilities.
SEC-16	Error responses shall not reveal sensitive credentials or unnecessary internal details.
SEC-17	File validation shall not rely solely on the filename extension.
SEC-18	Uploaded files shall not be treated as executable application content.
SEC-19	User-supplied values shall not permit unauthorized role changes.
SEC-20	Logout shall end the applicable authenticated access context.

The exact safeguards shall depend on the selected architecture.
20.2 Security Decisions Pending
Area	Pending decision
Password policy	Length and complexity requirements
Credential protection	Specific secure storage mechanism
Session management	Expiry, persistence and invalidation
Login abuse	Attempt limits and abuse protection
Account deactivation	Existing session behavior
File security	Maximum size and detailed validation rules
Configuration	Secret and credential management
Recovery	Backup and restoration expectations

No formal security certification, production security monitoring or enterprise security infrastructure is included.

21. Performance Requirements
ID	Requirement
PERF-01	Visual assets shall be optimized.
PERF-02	3D effects shall adapt to device capabilities.
PERF-03	Animations shall remain smooth and non-obstructive.
PERF-04	Learning workflows shall remain usable during visual interactions.
PERF-05	Administrative workflows shall prioritize operational usability.
PERF-06	Responsive layouts shall remain usable across supported device types.
PERF-07	Data-driven operations shall provide appropriate loading feedback.

21.1 Performance Targets
No quantitative performance targets have been approved.
Metric	Target
Initial page load time	TBD
Course catalog response time	TBD
Authentication response time	TBD
Search response time	TBD
Maximum PDF size	TBD
Maximum thumbnail size	TBD
Animation frame rate	TBD
Concurrent users	TBD
Minimum supported device capability	TBD
Supported browser versions	TBD

Performance optimization techniques and asset budgets shall be defined later.

The application shall not require complex 3D environments on every page.

22. 2D Visual Requirements
22.1 Brand Identity
Attribute	Approved direction
Brand name	NEXORA
Personality	Premium, intellectual and sophisticated
Visual atmosphere	Cinematic luxury and futuristic design
Primary color direction	Warm ivory
Dark color direction	Charcoal
Accent color direction	Muted gold
Heading typography	Elegant serif
Body typography	Modern sans-serif
Course imagery	Cinematic and editorial
Dashboard style	Premium dark interface
Visual depth	Restrained glass effects and dimensional accents

The conventional blue-and-white educational theme has been rejected.
22.2 Proposed Color Palette

Warm Ivory
#F4EFE6




Deep Charcoal
#191917




Muted Gold
#BDA477




Soft Sand
#DED5C6




Graphite
#292927




Antique Bronze
#8C7354




Discovery-stage proposed design tokens. Exact values remain subject to design approval and contrast validation.
22.3 Visual Requirements
ID	Requirement
VIS-01	Create a consistent NEXORA logo and visual identity.
VIS-02	Use the approved warm ivory, charcoal and muted gold direction.
VIS-03	Use elegant serif headings and modern sans-serif body typography.
VIS-04	Provide a full-screen cinematic homepage hero.
VIS-05	Use immersive homepage sections and editorial composition.
VIS-06	Use premium editorial course catalog and detail layouts.
VIS-07	Provide visually consistent cinematic course thumbnails.
VIS-08	Use premium dark styling in student and administrator dashboards.
VIS-09	Include restrained glass effects and dimensional accents.
VIS-10	Maintain consistent visual patterns across the application.
VIS-11	Adapt interfaces to desktop, laptop, tablet and mobile devices.
VIS-12	Maintain readable contrast and operational clarity.

22.4 Page-Specific Visual Direction
Area	Visual direction	Status
Homepage	Cinematic, immersive, interactive centerpiece	Confirmed
Course catalog	Premium editorial layouts and dimensional cards	Confirmed
Course details	Cinematic imagery and clear course information	Confirmed
Authentication	Split-screen layout with cinematic artwork	Proposed
Student dashboard	Dark surfaces, progress indicators and subtle depth	General direction confirmed
Admin dashboard	Dark surfaces, animated statistics and restrained glass effects	General direction confirmed
Learning environment	Distraction-free PDF and text reading	Proposed

Final logo geometry, font families, component styles, spacing values, taglines and exact layouts will be established during the design phase. Pasted text.txt


23. Motion Requirements
The complete motion direction approved during discovery remains within scope.
ID	Motion requirement	Intended use
MOT-01	Cinematic entrance animations	Homepage hero
MOT-02	Text reveal animations	Major headings and sections
MOT-03	Floating 3D objects	Hero and selected decorative sections
MOT-04	Cursor-responsive movement	Interactive hero
MOT-05	Smooth scrolling	Public pages
MOT-06	Scroll-triggered reveals	Home and About Us
MOT-07	Subtle parallax	Selected sections
MOT-08	Magnetic button interactions	Primary public calls to action
MOT-09	Dimensional card tilt	Course cards
MOT-10	Page transitions	Navigation
MOT-11	Animated statistics and counters	Dashboards
MOT-12	Micro-interactions	Forms, buttons and controls
MOT-13	Loading animations and states	Data-driven operations
MOT-14	Custom cinematic cursor	Selected public sections
MOT-15	Reduced-motion alternatives	Entire application

23.1 Motion Behavior Rules
ID	Requirement
MBR-01	Motion shall not obstruct essential interactions.
MBR-02	Animations shall not prevent reading or form submission.
MBR-03	Administrative operations shall remain usable during animations.
MBR-04	Touch devices shall receive appropriate alternatives to cursor-dependent effects.
MBR-05	Reduced-motion preferences shall be respected.
MBR-06	Loading animations shall represent actual operation states rather than false completion.
MBR-07	Background music and interaction sound effects shall not be included.

Animation durations, easing curves, trigger thresholds and implementation techniques are not yet selected.

24. 3D Requirements
24.1 Creative Direction
NEXORA shall combine educational objects and abstract sculptures to create an immersive, premium visual experience.

The approved material language includes glass, dark metal and warm metallic accents, supported by cinematic lighting.










Educational sculptures
Proposed sculptural book motif.










Abstract geometry
Proposed glass and metallic forms.










Architectural forms
Proposed spatial composition.










Material language
Glass, dark metal and warm metallic accents.

These images are visual references only, not approved production assets or evidence of asset licensing.
24.2 Functional 3D Requirements
ID	Requirement
3D-01	Provide an interactive 3D homepage centerpiece.
3D-02	Provide reusable 3D objects across appropriate sections.
3D-03	Maintain atmospheric visual depth across public pages.
3D-04	Include educational and abstract visual subjects.
3D-05	Use glass, dark metal and warm metallic material direction.
3D-06	Maintain cinematic lighting and visual consistency.
3D-07	Include subtle dimensional interactions in course layouts.
3D-08	Include restrained 3D accents in dashboards.
3D-09	Adapt effects to desktop, laptop, tablet and mobile devices.
3D-10	Support reduced-motion alternatives.
3D-11	Ensure visual effects do not block core functionality.

24.3 Proposed Fallback Behavior
Condition	Proposed alternative
Device cannot support the intended 3D effect	Simplified dimensional visual
Reduced-motion preference enabled	Static or minimally animated visual
Touch-only device	Non-cursor-dependent interaction
3D asset fails to load	Static visual placeholder
Device performance is insufficient	Reduced scene complexity

Exact 3D models, asset formats, rendering methods, scene composition and interaction techniques shall be determined later.

No 3D engine or rendering technology has been selected.

25. Analytics
NEXORA shall support basic administrator overview statistics.

It shall not require external analytics services or advanced analytical reporting.
ID	Requirement
ANL-01	Provide basic overview statistics to administrators.
ANL-02	Allow administrators to monitor enrollments.
ANL-03	Display individual learning progress to students.
ANL-04	Restrict administrative statistics to authorized administrators.
ANL-05	Use persistent application records as the proposed source of statistics.

25.1 Proposed Metrics
Metric	Data source
Total courses	Course records
Total students	Student account records
Active students	Student account status
Total enrollments	Enrollment records
Unread contact messages	Contact message read status
Individual learning progress	Completion records

The exact administrative metric selection remains unconfirmed.
25.2 Excluded Analytics
External visitor tracking, marketing analytics, behavioral profiling, revenue analytics, advanced reporting, predictive analytics and heatmaps are outside the current scope.

26. Deployment Requirements
26.1 Deployment Environment
Attribute	Requirement
Environment	Local development server
Public hosting	Not included
Domain registration	Not included
Commercial infrastructure budget	None
External service dependencies	None required by approved scope
Persistent data	Required
Local demonstration	Required
Production deployment	Excluded

26.2 Deployment Requirements
ID	Requirement
DEP-01	The application shall run in a local development environment.
DEP-02	Persistent storage shall be configured for local operation.
DEP-03	Complete application source code shall be delivered.
DEP-04	Local setup and run instructions shall be provided.
DEP-05	Demonstration course data shall be provided.
DEP-06	Fictional student accounts shall be available for demonstration.
DEP-07	A predefined administrator account shall be available.
DEP-08	Sample PDF and text materials shall be available.
DEP-09	Project documentation shall be delivered.
DEP-10	Required visual and motion assets shall be included or documented.
DEP-11	Required local configuration shall be documented.
DEP-12	Known limitations and approved exceptions shall be documented before handover.

26.3 Delivery Inventory
Delivery readiness checklist

0/14 completed


[ ] Fully functional NEXORA application
[ ] Complete source code
[ ] Persistent data storage setup
[ ] Six to eight demonstration courses
[ ] Sample PDF and text learning materials
[ ] Fictional student accounts
[ ] Predefined administrator account
[ ] NEXORA branding and visual assets
[ ] Approved 3D and motion experience
[ ] Responsive student and admin interfaces
[ ] Core security and validation controls
[ ] Local setup and run instructions
[ ] Project documentation
[ ] Agreed testing and defect review
 Copy checklist
These are planned deliverables, not a statement that implementation has been completed.

No cloud provider, hosting service, operating system, runtime environment or deployment technology has been selected.

27. Acceptance Criteria
The following acceptance criteria translate approved requirements into proposed testable outcomes. They shall be reviewed before implementation and used during quality assurance.
27.1 Public Website Acceptance
ID	Test scenario	Expected result
AC-01	Open homepage	Homepage displays the approved visual experience and navigation.
AC-02	Open About Us	About Us content is displayed.
AC-03	Open course catalog as an authorized user	Available courses are displayed.
AC-04	Search for an existing course	Matching courses are displayed according to approved search rules.
AC-05	Apply a category filter	Courses from the selected category are displayed.
AC-06	Open course details	Correct course information is displayed.
AC-07	Submit valid contact information	Message is stored and submission success is indicated.
AC-08	Submit invalid contact information	Validation feedback is displayed and invalid data is not stored.

27.2 Authentication Acceptance
ID	Test scenario	Expected result
AC-09	Register with valid student information	A student account is created successfully.
AC-10	Submit incomplete registration information	Invalid registration is prevented.
AC-11	Login with valid student credentials	Student receives authorized portal access.
AC-12	Login with invalid credentials	Authentication is rejected.
AC-13	Login with valid administrator credentials	Administrator receives protected admin access.
AC-14	Logout	Applicable authenticated access ends.
AC-15	Access a protected page without authentication	Access is denied or redirected appropriately.
AC-16	Attempt public administrator registration	No public administrator registration operation is available.

27.3 Student Acceptance
ID	Test scenario	Expected result
AC-17	Enroll in an available course while authenticated	Enrollment is created without payment or admin approval.
AC-18	Open student dashboard	Student's own enrolled courses are displayed.
AC-19	Access authorized PDF material	Correct PDF content is accessible.
AC-20	Access authorized text material	Correct text content is displayed.
AC-21	Mark an approved learning unit complete	Completion is recorded.
AC-22	Complete additional learning content	Progress updates according to the approved calculation rule.
AC-23	Use Continue Learning	The correct destination is opened according to the agreed selection rule.
AC-24	Unenroll from a course	Enrollment is updated according to the approved lifecycle rule.
AC-25	Update permitted profile information	Valid changes are saved.
AC-26	Attempt to view another student's private records	Access is denied.

AC-21 through AC-24 require confirmation of the learning and enrollment business rules.
27.4 Administrator Acceptance
ID	Test scenario	Expected result
AC-27	Open administrator dashboard	Approved overview statistics are displayed.
AC-28	Create a valid course	Course is saved and becomes available in the catalog.
AC-29	Edit an existing course	Updated information is persisted.
AC-30	Delete a course without enrollments	Eligible course is deleted.
AC-31	Delete a course with enrollments	Deletion is blocked.
AC-32	Upload a valid PDF	Material is associated with the correct course.
AC-33	Upload an invalid PDF	Upload is rejected.
AC-34	Manage text material	Valid content changes are persisted.
AC-35	View student management	Student records are displayed.
AC-36	Search for a student	Matching student records are displayed.
AC-37	Edit permitted student information	Valid changes are saved.
AC-38	Deactivate a student	Account status changes and approved restrictions apply.
AC-39	View enrollments	Enrollment records are displayed.
AC-40	Open contact messages	Stored messages are displayed.
AC-41	Mark a message as read	Message read status is updated and persisted.

27.5 Data and Security Acceptance
ID	Test scenario	Expected result
AC-42	Restart local application	Persisted records remain available.
AC-43	Attempt admin operations as a student	Operation is rejected.
AC-44	Attempt protected material access without authorization	Access is denied.
AC-45	Inspect stored password representation	Passwords are not stored as readable plaintext.
AC-46	Submit malicious or invalid input	Input is handled safely without unauthorized changes.
AC-47	Request a nonexistent record	Application handles the condition without crashing.
AC-48	Repeat an existing completion request	Progress does not increase incorrectly.
AC-49	Inspect demonstration records	Student information is fictional.
AC-50	Simulate failure during a persistent operation	No inconsistent partial records remain.

27.6 Visual and Accessibility Acceptance
ID	Test scenario	Expected result
AC-51	Review branding	Approved NEXORA visual direction is present.
AC-52	Open homepage	Cinematic hero and interactive centerpiece are available.
AC-53	Review catalog and details	Premium editorial course layouts are present.
AC-54	Review dashboards	Approved dark visual direction is applied.
AC-55	Test approved motion inventory	MOT-01 through MOT-15 are demonstrated or appropriately adapted.
AC-56	Enable reduced motion	Suitable alternative behavior is provided.
AC-57	Navigate with keyboard	Essential navigation and operations remain accessible.
AC-58	Test mobile and tablet layouts	Core functionality remains accessible and usable.
AC-59	Review text and controls	Readable contrast is maintained.
AC-60	Test touch interactions	Essential operations do not depend on a mouse cursor.
AC-61	Trigger data-loading operations	Appropriate loading feedback is displayed.
AC-62	Simulate unavailable 3D effects	Core functionality remains usable.

27.7 Deployment Acceptance
ID	Test scenario	Expected result
AC-63	Follow provided local setup instructions	Application can be configured and started locally.
AC-64	Review source-code delivery	Complete project source code is available.
AC-65	Review sample data	Six to eight realistic courses are available.
AC-66	Review learning content	Sample PDFs and text materials are available.
AC-67	Test demonstration accounts	Student and administrator workflows can be demonstrated.
AC-68	Review project documentation	Setup, usage and known limitations are documented.
AC-69	Review scope boundaries	Excluded functionality has not been introduced without approval.

27.8 Acceptance Completion Conditions
Final acceptance requires review of the confirmed scope, successful execution of agreed critical workflows, validation of role restrictions, persistent data operation, responsive layouts and delivery documentation.

Any incomplete requirement, unresolved defect or approved exception must be documented.

Formal acceptance criteria dependent on open business rules or quantitative performance targets cannot be finalized until those decisions are approved.

28. Edge Cases and Error Handling
The following edge cases shall be considered before development and included in the QA plan.

These behaviors are derived technical requirements or proposed handling rules. Where a business decision is unresolved, it is explicitly identified.
28.1 Empty States
ID	Scenario	Expected behavior
EDGE-01	No courses available	Display an informative empty catalog state.
EDGE-02	Search returns no results	Display a no-results message and allow search modification.
EDGE-03	Selected category contains no courses	Display an empty category result.
EDGE-04	Student has no enrolled courses	Display an empty My Courses state with access to course discovery.
EDGE-05	Course has no learning materials	Display a material-unavailable message.
EDGE-06	Student has no recorded progress	Display an appropriate initial progress state.
EDGE-07	No student accounts exist	Display an empty student management state.
EDGE-08	No enrollments exist	Display an empty enrollment monitoring state.
EDGE-09	No contact messages exist	Display an empty messages state.
EDGE-10	No unread messages exist	Display an appropriate read-status overview.
EDGE-11	No records exist for a dashboard statistic	Display zero for applicable count-based metrics.

Proposed Empty State Examples
Your learning journey starts here

You haven't enrolled in any courses yet.
Explore courses



No courses found

Try a different search or category.
Clear filters



No messages yet

Submitted contact inquiries will appear here.


Materials unavailable

This course does not currently contain learning materials.



These are proposed interface examples, not finalized UI designs.
28.2 Invalid Input
ID	Scenario	Expected behavior
EDGE-12	Required field is empty	Prevent submission and identify the field.
EDGE-13	Field contains only whitespace	Treat the value as empty where applicable.
EDGE-14	Invalid email format	Display email validation feedback.
EDGE-15	Duplicate registration email	Apply the approved uniqueness rule; proposed behavior is rejection.
EDGE-16	Password violates credential policy	Reject registration and explain applicable requirements.
EDGE-17	Course information is incomplete	Prevent invalid course creation or updates.
EDGE-18	Invalid course duration	Reject values that violate the approved duration format.
EDGE-19	Unsupported category value	Reject or handle according to the category model.
EDGE-20	Excessively long input	Apply defined field-length restrictions.
EDGE-21	Unexpected special characters	Handle safely without breaking the interface or data.
EDGE-22	Malicious input	Prevent execution or unauthorized data modification.

Exact field lengths, credential rules and course validation constraints remain to be finalized.
28.3 Authentication and Authorization
ID	Scenario	Expected behavior
EDGE-23	Incorrect login credentials	Reject authentication with understandable feedback.
EDGE-24	Student attempts administrator login	Do not grant administrator access.
EDGE-25	Administrator attempts an unsupported student-only operation	Reject unauthorized operation.
EDGE-26	Unauthenticated user opens protected dashboard	Deny access or redirect to the appropriate login.
EDGE-27	Student manually accesses admin URL	Deny access.
EDGE-28	Student requests another student's data	Deny access.
EDGE-29	User changes a record identifier to access restricted content	Verify authorization before returning data.
EDGE-30	Deactivated student attempts login	Proposed behavior: reject login.
EDGE-31	Student is deactivated while logged in	Apply approved session invalidation behavior; pending.
EDGE-32	Session expires during an operation	Deny further protected operations and require authentication.
EDGE-33	User logs out and revisits a protected page	Do not restore unauthorized access.
EDGE-34	Registration request contains an administrator role	Reject unauthorized privilege assignment.

28.4 Enrollment Edge Cases
ID	Scenario	Expected behavior
EDGE-35	Unauthenticated visitor attempts enrollment	Require student authentication.
EDGE-36	Student enrolls in the same course twice	Proposed behavior: prevent duplicate active enrollments.
EDGE-37	Student attempts enrollment in a nonexistent course	Reject the operation.
EDGE-38	Course is deleted while enrollment is being attempted	Prevent creation of an invalid enrollment relationship.
EDGE-39	Student unenrolls from a course not currently enrolled in	Handle safely without modifying unrelated records.
EDGE-40	Student unenrolls while viewing learning content	Apply agreed post-unenrollment access restrictions.
EDGE-41	Student re-enrolls in a previously enrolled course	Apply approved enrollment and progress retention rules.
EDGE-42	Enrollment request is submitted repeatedly	Proposed behavior: avoid duplicate active enrollment records.
EDGE-43	Enrollment storage fails	Display failure and do not indicate successful enrollment.

28.5 Learning Progress Edge Cases
ID	Scenario	Expected behavior
EDGE-44	Course contains no completable units	Avoid division by zero; displayed progress value requires approval.
EDGE-45	Student marks the same unit complete repeatedly	Do not increase completion incorrectly.
EDGE-46	All learning units are completed	Display full completion under the approved formula.
EDGE-47	New material is added after a student completes a course	Recalculate or preserve progress according to an approved rule.
EDGE-48	Existing material is edited or removed	Apply the approved completion-record lifecycle rule.
EDGE-49	Student accesses Continue Learning without enrolled courses	Display an appropriate empty state.
EDGE-50	Continue Learning destination no longer exists	Handle safely and avoid opening invalid content.
EDGE-51	Continue Learning is used on a completed course	Behavior remains open.
EDGE-52	Progress update fails	Do not display an unconfirmed completion state as saved.
EDGE-53	Stored progress is inconsistent or outside its valid range	Do not present invalid values as valid progress.
EDGE-54	Student re-enrolls after previously completing a course	Apply the approved progress retention rule.

28.6 Course Management Edge Cases
ID	Scenario	Expected behavior
EDGE-55	Administrator edits a nonexistent course	Display a record-not-found state.
EDGE-56	Administrator deletes a course with enrollments	Block deletion.
EDGE-57	Administrator deletes a course without enrollments	Allow deletion while maintaining data integrity.
EDGE-58	Course has historical or cancelled enrollments	Apply pending historical-enrollment deletion rule.
EDGE-59	Another enrollment is created during course deletion	Prevent an invalid relationship or prohibited deletion.
EDGE-60	Course deletion fails	Preserve valid existing records and report failure.
EDGE-61	Course thumbnail is missing	Display a suitable placeholder rather than a broken layout.
EDGE-62	Course description is unusually long	Maintain a readable, responsive layout.
EDGE-63	Two courses have the same title	Apply the approved title uniqueness rule, if any.

28.7 PDF Upload and Material Edge Cases
ID	Scenario	Expected behavior
EDGE-64	Non-PDF file uploaded	Reject the file.
EDGE-65	Non-PDF file renamed with a PDF extension	Reject invalid content.
EDGE-66	Corrupted PDF uploaded	Reject if detected by the agreed validation rules.
EDGE-67	PDF exceeds maximum permitted size	Reject according to the approved size limit.
EDGE-68	Empty file uploaded	Reject the upload.
EDGE-69	File storage fails	Display upload failure and avoid creating unusable references.
EDGE-70	Upload is interrupted	Do not present an incomplete upload as successful.
EDGE-71	Stored file is unavailable	Display a material-unavailable state.
EDGE-72	Unauthorized user requests a protected PDF directly	Deny access.
EDGE-73	PDF cannot be displayed by the selected viewing method	Provide understandable feedback; alternative access method remains pending.
EDGE-74	Text material contains unsafe content	Handle safely without unintended code execution.

28.8 Failed API or Application Operations
These cases apply to logical operation failures, regardless of whether a separate API architecture is selected.
ID	Scenario	Expected behavior
EDGE-75	Course retrieval fails	Display an error state, not a misleading empty catalog.
EDGE-76	Student dashboard data fails to load	Display a loading-failure state.
EDGE-77	Administrator statistics fail to load	Indicate unavailable data instead of fabricated values.
EDGE-78	Profile update fails	Do not claim changes were saved.
EDGE-79	Contact submission fails	Display failure and allow another attempt.
EDGE-80	Course creation fails	Do not display a false success state.
EDGE-81	Operation takes unusually long	Display appropriate loading feedback.
EDGE-82	Operation returns an unexpected result	Handle the response safely without crashing.
EDGE-83	Multiple submissions occur	Protect data integrity and avoid unintended duplicates.
EDGE-84	Authentication expires during an operation	Apply approved authentication recovery behavior.
EDGE-85	Data storage becomes unavailable	Report failure without corrupting existing data.

28.9 Connectivity Edge Cases
NEXORA is locally hosted. Internet connectivity and connectivity to the local application server are separate concerns.
ID	Scenario	Expected behavior
EDGE-86	Internet connection is unavailable but local server is reachable	Proposed behavior: locally available core functionality remains usable.
EDGE-87	Local server is unreachable	Display an understandable connectivity error where possible.
EDGE-88	Connection is lost during form submission	Do not display unconfirmed success.
EDGE-89	Connection is lost during enrollment	Verify actual enrollment state when access is restored.
EDGE-90	Connection is lost during PDF upload	Report failure and handle incomplete data safely.
EDGE-91	Connection is restored	Allow operations to be retried or the interface refreshed.
EDGE-92	Connection is lost during progress update	Reconcile displayed completion with persisted completion.

Offline synchronization, background queues, offline application caching and automatic synchronization services are not approved features.
28.10 Unexpected Data
ID	Scenario	Expected behavior
EDGE-93	Course thumbnail reference is missing	Display a suitable placeholder.
EDGE-94	Optional information is null	Handle without displaying broken or undefined values.
EDGE-95	Course category is unexpected	Handle safely according to the approved category rules.
EDGE-96	Enrollment references a missing course	Prevent or safely handle inconsistent data.
EDGE-97	Progress references a missing learning unit	Apply the agreed recovery and lifecycle rule.
EDGE-98	Unexpected account role is received	Deny protected access.
EDGE-99	Dashboard count is invalid	Do not present it as a valid statistic.
EDGE-100	Unexpected material type is received	Display an unsupported-material state.
EDGE-101	Contact message contains unexpected formatting	Display content safely.
EDGE-102	Data retrieval returns incomplete information	Display available valid information or an appropriate error state.

28.11 Responsive, Motion and 3D Edge Cases
ID	Scenario	Expected behavior
EDGE-103	Device has a narrow viewport	Maintain access to essential content and controls.
EDGE-104	Device orientation changes	Adapt layout without blocking core functionality.
EDGE-105	Touch device has no hover capability	Provide touch-compatible interactions.
EDGE-106	Reduced-motion preference is enabled	Suppress or simplify appropriate animation effects.
EDGE-107	3D content fails to load	Preserve page usability with an appropriate fallback.
EDGE-108	Device performance is insufficient for complex visual effects	Reduce visual complexity.
EDGE-109	Custom cursor cannot operate	Preserve normal cursor behavior.
EDGE-110	Animation is interrupted by navigation	Prevent blocked or unusable interfaces.
EDGE-111	Text content exceeds expected layout space	Maintain readable content without overlap.
EDGE-112	User navigates entirely by keyboard	Preserve access to essential interactive elements.

28.12 Contact Message Edge Cases
ID	Scenario	Expected behavior
EDGE-113	Empty contact message	Prevent invalid submission.
EDGE-114	Invalid sender email	Display validation feedback if the email field is approved.
EDGE-115	Repeated submission	Apply duplicate-submission safeguards defined during detailed design.
EDGE-116	Administrator opens a nonexistent message	Display an appropriate missing-record state.
EDGE-117	Already-read message is marked read again	Maintain the read state without error.
EDGE-118	Read-status update fails	Report failure without falsely updating persisted status.
EDGE-119	Unauthorized user requests contact messages	Deny access.

28.13 Standard Interface State Requirements
Every relevant data-driven interface should distinguish between the following states.
Loading




Operation is in progress.

Success

Your changes have been saved.
Operation completed successfully.

Empty

No records available yet.
Request succeeded but returned no records.

Error

Unable to load information.
Operation failed.

Disconnected

Unable to connect to the application.
Connection is unavailable.

Restricted

You do not have access to this content.
Authentication or permission is missing.



An empty result shall not be used to conceal a failed operation. Success feedback shall only be displayed when the operation is confirmed successful.

Appendix A — Working Assumptions
The following assumptions shall not be treated as approved requirements until validated.
ID	Assumption
AS-01	Visitors can browse courses and full course details without authentication.
AS-02	Students must be enrolled in a course to access its protected materials.
AS-03	Instructor names are course metadata rather than separate accounts.
AS-04	Duplicate active enrollments are prohibited.
AS-07	Deactivated students cannot log in.
AS-08	Student deactivation preserves existing records.
AS-09	Contact forms collect name, email, subject and message.
AS-10	Public pages primarily use warm ivory and dashboards primarily use charcoal.
AS-11	Fictional institution and contact information may be used if real details are unavailable.
AS-12	Dashboard statistics are calculated from actual persistent records.
AS-13	Public hosting remains outside the initial delivery.
AS-14	Individual PDF and text materials serve as flat learning units.
AS-15	Progress equals completed learning units divided by total learning units.
AS-16	Unenrollment revokes access to the associated protected learning content.
AS-17	Student email addresses are unique account identifiers.
AS-18	Course and student search use case-insensitive partial matching.
AS-19	Simplified or static visuals provide fallback behavior for unavailable 3D effects.
AS-20	Core locally hosted functionality does not depend on an active internet connection.

AS-01 through AS-13 originate from the discovery assumptions, retaining gaps in their identifiers. AS-14 through AS-20 are additional analyst proposals for detailed requirements validation.

AS-03 and AS-13 follow directly from confirmed role and deployment boundaries.

Appendix B — Open Questions
B.1 Business and Functional Decisions
ID	Open question	Priority
Q-01	What constitutes a completable learning unit?	Critical
Q-04	Is progress retained after unenrollment and re-enrollment?	High
Q-05	Do historical or cancelled enrollments prevent course deletion?	High
Q-06	Which student profile fields are editable?	Medium
Q-07	Can unauthenticated visitors access the catalog and full course details?	Medium
Q-08	What are the maximum PDF upload size and validation restrictions?	Medium
Q-09	What institution name and contact information should be used?	Low
Q-10	Which demonstration courses and materials should be included?	Medium
Q-11	Which exact logo, fonts, colors and visual assets should be approved?	Design phase
Q-12	What measurable performance and browser compatibility targets apply?	Medium
Q-13	Which statistics and enrollment fields should administrators see?	Medium
Q-14	How should Continue Learning select its destination?	High
Q-15	What are the exact submission deadline and university evaluation requirements?	High
Q-16	What password, session, retention and backup rules apply?	High

B.2 Additional Technical Clarifications
ID	Open question	Priority
Q-17	What progress value should be shown for courses with no learning units?	Medium
Q-18	How should progress change when materials are added, edited or removed?	High
Q-19	Can a deactivated student account be reactivated?	Medium
Q-20	Should deactivation immediately invalidate existing sessions?	High
Q-21	Should PDFs be displayed, downloaded or support both?	Medium
Q-22	How are course thumbnails supplied or uploaded?	Medium
Q-23	Are categories predefined or editable as part of course management?	Medium
Q-24	Which contact form fields are mandatory?	Medium
Q-25	What are the exact course and profile field validation limits?	Medium
Q-26	Which course and student fields are searchable?	Medium
Q-27	What happens to associated materials when an eligible course is deleted?	High
Q-28	What should Continue Learning do after full course completion?	Medium
Q-29	Should registration automatically authenticate the student?	Low
Q-30	Which approved device sizes and browsers constitute the final testing matrix?	Medium
Q-31	Is email uniqueness mandatory and how should duplicate email addresses be handled?	High
Q-32	How should predefined administrator credentials be initialized and delivered?	High
Q-33	Is completion reversible after a student marks a unit complete?	Medium
Q-34	Can administrators remove individual learning materials, and under what restrictions?	High

Priorities are analyst assessments rather than approved client commitments.

Appendix C — Critical Business Decision
The most important unresolved requirement concerns learning material organization.

The approved scope requires attached PDF and text materials, manual learning completion, automatic progress calculation and Continue Learning. However, the exact relationship between a learning material and a completable lesson remains undefined.
Learning structure decision
Select a proposed structure for explicit approval.
Option A — Flat learning materials (recommended)

Each PDF or text material is independently completable. No separate lesson containers or nested modules.


Option B — Simple lessons

Each course contains named lessons, with one or more PDF or text materials per lesson.


Option C — Whole-course completion

Students access all materials together and mark the entire course complete. This simplifies the existing progress scope and requires explicit approval.



Preserves the approved progress functionality while minimizing structural complexity.
Approve Option A
Until this decision is confirmed, the detailed progress data model, completion operations and Continue Learning algorithm cannot be finalized.

Appendix D — Project Risks
ID	Risk	Severity	Proposed mitigation
RSK-01	Two-day development constraint	Critical	Prioritize working core functionality and reusable visual patterns.
RSK-02	Unresolved learning-unit structure	High	Confirm completion behavior before detailed implementation.
RSK-03	Excessive 3D complexity	High	Reuse visual assets and adapt effects by device.
RSK-04	Excessive screen-design workload	High	Group related functionality and reuse design components.
RSK-05	Heavy animations reduce usability	High	Provide simplified and reduced-motion alternatives.
RSK-06	Incomplete authorization	High	Validate protected operations and data ownership.
RSK-07	PDF upload or retrieval failures	High	Define file validation, storage and access behavior early.
RSK-08	Enrollment or progress data loss	High	Resolve lifecycle rules and enforce data integrity.
RSK-09	Scope creep	High	Maintain approved exclusions and change approval.
RSK-10	Missing or unlicensed assets	Medium	Use appropriately licensed or original content.
RSK-11	Undefined performance benchmarks	Medium	Establish practical measurable QA targets.
RSK-12	No commercial budget	Medium	Avoid mandatory paid services and assets.
RSK-13	Unclear academic acceptance requirements	High	Confirm submission and evaluation expectations.
RSK-14	Inadequate local setup documentation	Medium	Test setup instructions before handover.

Risk assessment distribution
Critical



1

High



9

Medium



4

Analyst-assessed risks, not measured implementation results.
The two-day development window is a significant feasibility constraint. It is not a guarantee that the entire functional and cinematic scope can be implemented and tested within that period.

Appendix E — Requirements Traceability Matrix
Business objective	Requirement groups	Acceptance criteria
Course discovery	PUB, CRS, SRC	AC-01–AC-06
Student authentication	STU, AUTH	AC-09–AC-16
Enrollment management	ENR, STU	AC-17, AC-18, AC-24
Learning material access	LRN, AZ	AC-19, AC-20, AC-44
Learning progress	PRG, STU	AC-21–AC-23, AC-48
Student profile management	STU, AUTH	AC-25, AC-26
Course administration	ADM, CRS	AC-28–AC-34
Student administration	ADM	AC-35–AC-38
Enrollment monitoring	ADM, ANL	AC-39
Administrative statistics	ADM, ANL	AC-27
Contact management	CNT, ADM	AC-07, AC-08, AC-40, AC-41
Data persistence	DB, NFR	AC-42, AC-50
Security	SEC, AZ	AC-43–AC-49
Visual identity	VIS	AC-51–AC-54
Motion and 3D	MOT, 3D	AC-52, AC-55, AC-56, AC-62
Accessibility	ACC, NFR	AC-56–AC-60
Local delivery	DEP, CTN	AC-63–AC-69
Basic SEO	SEO	Metadata review; detailed test criteria pending
Performance	PERF	Qualitative usability checks; quantitative targets pending


Appendix F — Requirements Coverage Summary
SRS sections28
All requested categories covered

Authenticated roles2
Student and Administrator

Proposed screens21
Not necessarily separate routes

Acceptance scenarios69
Proposed QA validation criteria

Edge cases119
Planned before implementation

Motion requirements15
Approved discovery inventory

Demonstration courses6–8
Across multiple categories

Technology decisions0
Reserved for architecture phase



Appendix G — SRS Approval
Approval item	Status
Project objectives	Defined
Functional scope	Documented
Excluded features	Documented
User roles	Confirmed
Visual direction	Confirmed
Detailed visual design	Pending
Learning-unit structure	Pending
Progress calculation rules	Pending
Enrollment lifecycle rules	Pending
Logical data requirements	Drafted
Logical interface requirements	Drafted
Security requirements	Documented
Quantitative performance targets	Pending
Acceptance criteria	Drafted
Edge-case handling	Drafted
Technical architecture	Not selected
Final SRS approval	Pending

Project Owner: __________________________

Technical Business Analyst: __________________________

Approval Date: __________________________

Approved Exceptions: __________________________

Appendix H — Analyst Disclosures and Next Phase
Decisions and Limitations
- This specification is based on the supplied discovery documents and draft client agreement. A separate finalized scope.md was not available in the supplied attachments.
- Quizzes, MCQs, assignments, examinations, assessments, grading and certificates have been explicitly excluded.
- Learning progress and Continue Learning remain included because their removal was not approved.
- Requirement identifiers, conceptual data entities, logical API operations, acceptance tests and edge-case handling have been expanded as analyst-derived specifications supporting the approved scope.
- The flat learning structure, progress formula, additional data attributes, search behavior, dashboard metrics and fallback details are proposals rather than finalized decisions.
- The 21-screen inventory is a proposed organizational structure, not a mandatory route count.
- The visual references and proposed color values are not finalized or licensed production assets.
- The primary functional blocker is the unresolved learning-unit structure.
- The primary delivery risk is the two-day development constraint.
- No programming language, framework, database engine, API architecture, authentication library, animation library, 3D engine or hosting provider has been selected.
Recommended Next Project Documents
1. Product Discovery
   discovery.md — Documented
2. Scope & Quote
   scope.md — Previously drafted
3. Client Agreement
   agreement.md — Drafted
4. Software Requirements Specification
   srs.md — Current document, pending validation
5. Information Architecture
   information-architecture.md — Next recommended document
6. User Experience and User Flows
   ux-flows.md
7. UI Design System
   design-system.md
8. 3D and Motion Specification
   3d-motion.md
9. Technical Architecture
   architecture.md — Technology selection takes place here
10. Database and Interface Design
    database.md and api.md
11. Implementation Planning
    implementation-plan.md
12. Testing and Quality Assurance
    qa-plan.md
13. Deployment and Handover
    deployment.md and README.md


Project: NEXORA — Online Course Management System

Document: Software Requirements Specification

Version: 1.0

Status: Draft — Pending Requirements Validation

End of Software Requirements Specification