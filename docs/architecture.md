NEXORA — Technical Architecture
Attribute	Details
Project	NEXORA — Online Course Management System
Document	Technical Architecture Specification
Suggested path	docs/architecture.md
Version	1.0
Status	Proposed — Pending Human Approval
Project type	University semester project and professional portfolio
Development timeline	2 days
Technology budget	$0
Deployment	Local development server
Architecture approach	Modular monolith

1. Project evaluation
Before selecting any technology, the architecture must account for NEXORA's actual requirements rather than treating it as a commercial SaaS application or an enterprise learning management system.
1.1 Confirmed project requirements
Requirement	Architectural implication
21 designed screens	Reusable layouts and components
Two authenticated roles	Simple role-based authorization
Student registration and login	Secure password authentication and sessions
Predefined administrator	Controlled account initialization
Course management	Relational database with CRUD operations
PDF and text learning materials	Protected persistent file storage
Instant enrollment	Transactional database operations
Learning progress	Server-calculated progress
Continue Learning	Persistent learning completion records
Course search and filtering	Lightweight database search
Contact form	Internal message persistence
Administrator statistics	Database aggregation
Cinematic animations	Lightweight browser-side animation
Interactive 3D hero	Selective WebGL rendering
Responsive interfaces	Mobile-first styling
Local deployment	No mandatory cloud infrastructure
Two-day timeline	Minimal integration complexity
Zero budget	Open-source, locally operated technologies

The supplied SRS, discovery notes, permission matrix and data requirements support this relatively small, single-institution architecture. Pasted text (3).txt
Pasted text (5).txt

1.2 Architectural scope
Required
Public website

Student portal

Administrator portal

Authentication

Course management

PDF and text materials

Enrollment management

Progress tracking

Contact messages

Motion and 3D



Not required
Quizzes and MCQs

Assignments

Payment gateways

Shopping cart or COD checkout

Instructor accounts

Email delivery

Video streaming

Microservices

Multi-tenancy

Advanced analytics




1.3 Important architectural conclusions
NEXORA does not require distributed infrastructure, multiple independently deployed applications, cloud storage, paid authentication services or an enterprise database cluster.

The most important constraint is the two-day development timeline. Technology should reduce development effort while preserving the quality of the Stitch-generated interfaces.

Payment constraint interpretation: COD is the only permitted payment method under your general instruction. However, NEXORA's approved scope does not involve purchases at all. Therefore, neither COD checkout nor online payments will be implemented.
2. Technology stack evaluation
Four realistic implementation approaches were considered. All four can operate locally without paid hosting.
Evaluation	Laravel + Blade	Django + Templates	Next.js full-stack	React + Express
Development speed	Excellent	Excellent	Good	Moderate
Built-in authentication	Excellent	Excellent	Additional setup	Additional setup
Database integration	Built-in ORM	Built-in ORM	External ORM	External ORM
Authorization	Built-in policies	Built-in permissions	Additional implementation	Manual middleware
Stitch HTML reuse	Excellent	Excellent	Good	Good
3D and animation	Excellent	Excellent	Excellent	Excellent
File upload support	Built-in	Built-in	Additional setup	Additional middleware
SEO	Excellent	Excellent	Excellent	Requires planning
Integration complexity	Low	Low	Medium	Medium–high
Local operating cost	$0	$0	$0	$0

Laravel and Django both provide integrated authentication and relational database support. Next.js supports local self-hosting but requires additional decisions around authentication, persistence and authorization. 
Laravel+2

2.1 Selected architecture
RECOMMENDED STACK









Laravel
Application framework












PHP
Backend language












Blade + Tailwind CSS
Frontend












SQLite
Relational database












Three.js
Interactive 3D












Vite
Frontend build tooling




Software fees$0

Cloud services0

Applications1



Laravel is selected after evaluating the requirements, not as a predetermined framework.

The primary reasons are integrated authentication, database migrations, Eloquent ORM, validation, authorization policies, file storage, Blade templating and the ability to implement the exported Stitch designs without maintaining a separate frontend application.

Django is a strong alternative and would be equally reasonable if the developer is substantially more experienced with Python than PHP.
3. System architecture
NEXORA should use a server-rendered modular monolith with progressive frontend enhancement.

All business functionality belongs to a single application, internally separated into logical modules. JavaScript enhances interactions, while the backend remains responsible for security, persistence and business rules.
One application, one database, same-origin requests and local persistent storage.
Why not microservices or a separate SPA?
They would introduce additional API contracts, authentication integration, deployment configurations, network failure modes and duplicated validation. None of these costs are justified by the confirmed project scale.

A modular monolith also makes the project easier to explain during a university evaluation.

4. Detailed technical decisions
4.1 Frontend










Laravel Blade + Tailwind CSS + Vanilla JavaScript
Server-rendered frontend with reusable components

Decision factor	Analysis
What	Blade templates, Tailwind CSS, CSS variables, JavaScript ES modules
Why	Reuse Stitch-generated layouts without introducing a separate React application
Alternatives	React, Vue, Next.js, plain HTML/CSS
Trade-offs	Less SPA-style interactivity, but simpler forms, routing and authentication
Cost	$0
Complexity	Low
Risk	Stitch exports may require component extraction and styling cleanup

Implementation approach:
- Convert Stitch exports into reusable Blade components.
- Maintain centralized NEXORA design tokens.
- Create shared public, authentication, student and administrator layouts.
- Use JavaScript only where interactivity is required.
- Compile CSS and JavaScript through Vite.
- Bundle all fonts, icons, images and animations locally.
- Never use a runtime Tailwind CDN.
The Tailwind CSS framework itself is MIT-licensed. Paid Tailwind templates and component subscriptions are not required. 
GitHub

4.2 Backend










Laravel 13 + PHP 8.4
Unified application backend

Decision factor	Analysis
What	Laravel 13 with PHP 8.4
Why	Integrated routing, validation, authentication, ORM, authorization and filesystem support
Alternatives	Django, Express.js, FastAPI, NestJS
Trade-offs	Requires PHP runtime and Composer
Cost	$0
Complexity	Low–medium
Risk	Developer familiarity and local PHP configuration

Laravel 13 officially supports PHP 8.3–8.5, with security support scheduled until March 17, 2028. PHP 8.4 is the proposed runtime rather than an assumption that the newest PHP version is necessary. 
Laravel PHP 13.x


Backend responsibilities include authentication, validation, authorization, course management, enrollment, completion calculations, file access and contact-message persistence.

Business rules should be placed in focused service classes where they involve multiple records or transactions, not embedded inside Blade templates or duplicated across controllers.
4.3 Database










SQLite
Persistent embedded relational database

Database	Cost locally	Setup complexity	Suitability
SQLite	$0	Very low	Excellent
MySQL Community	$0	Medium	Good
PostgreSQL	$0	Medium	Good
MariaDB	$0	Medium	Good
Supabase	Conditional	Medium	Unnecessary
MongoDB Community	$0	Medium	Poorer fit for relational requirements

SQLite is selected because:
- The application is initially local.
- The confirmed demonstration catalog contains only six to eight courses.
- The database must persist across restarts.
- Relational constraints and transactions are required.
- A separate database server provides little immediate benefit.
- Laravel officially supports SQLite. 
  Laravel PHP 13.x
Storage location:
database/database.sqlite


Technical requirements: Enable foreign-key enforcement, use migrations, create relevant indexes, keep write transactions short, configure a bounded busy timeout and test concurrent mutations.

SQLite's primary limitation is concurrent writing. WAL mode can improve reader/writer concurrency, but it does not provide multiple simultaneous writers. 
SQLite


If NEXORA later becomes a production institutional platform with sustained concurrent writes, PostgreSQL or MySQL Community can be reconsidered. Neither is required for the academic version.
4.4 ORM
Selected: Laravel Eloquent ORM
Decision factor	Analysis
What	Eloquent models, relationships, query builder and migrations
Why	Official Laravel integration
Alternatives	Raw SQL, Doctrine ORM, Prisma
Trade-offs	ORM abstraction introduces some overhead
Cost	$0
Complexity	Low
Risk	N+1 queries and incorrect mass assignment

Use Eloquent relationships for users, courses, materials, enrollments and completion records. Use database constraints in addition to application-level validation.

Avoid unnecessary repository classes that simply duplicate Eloquent methods.
4.5 Authentication
Selected: Laravel native session-based authentication.

Do not use Clerk, Firebase Authentication, Auth0, Supabase Auth or another hosted authentication service.
Student login / Administrator login
Separate login interfaces

Server-side credential validation
Verify password, expected role and account eligibility

Laravel authentication guard
Regenerate session identifier

Student portal


Admin portal




Decision factor	Analysis
What	Laravel session guard, password hashing and protected cookies
Why	Same-origin application with only two authenticated roles
Alternatives	Laravel Fortify, JWT, external authentication
Trade-offs	Server-side session management
Cost	$0
Complexity	Low
Risk	Incorrect role validation or incomplete session invalidation

Use one users table and one authentication system with two dedicated login experiences.

Proposed implementation:
- Student registration always assigns the Student role on the server.
- Administrator account is created through a controlled setup command or database seeder.
- Passwords use Laravel's bcrypt hashing implementation.
- Login attempts are rate-limited.
- Session identifiers are regenerated after authentication.
- Logout invalidates the session.
- Account eligibility is checked on protected requests.
- Deactivation prevents subsequent protected access under the proposed lifecycle rule.
Use Laravel's file-backed session driver to avoid unnecessary database writes.

Laravel Fortify is a free first-party alternative, but the project does not require its wider authentication feature set, such as password recovery and email verification. 
GitHub

4.6 Authorization
Selected: Laravel Middleware + Policies + Gates
Decision factor	Analysis
What	Role middleware and resource-specific policies
Why	Two fixed roles with clear ownership restrictions
Alternatives	Spatie Laravel Permission, custom ACL, external authorization
Trade-offs	Policies must be implemented and tested for every resource
Cost	$0
Complexity	Low–medium
Risk	Missing ownership checks and IDOR vulnerabilities

Resource	Enforcement mechanism
Student dashboard	Student middleware
Admin dashboard	Administrator middleware
Student profile	User policy and field allowlist
Course management	Course policy
Course deletion	Course policy and transactional integrity checks
Learning materials	Material policy
Enrollments	Enrollment policy and ownership validation
Completion records	Enrollment ownership and course/unit validation
Contact messages	Administrator policy

No separate permissions package is necessary because dynamic role creation and permission editing are outside the approved scope.

The supplied permission matrix remains authoritative. Unresolved permissions default to denial.
4.7 API architecture
Selected: Same-origin HTTP endpoints with REST-style conventions.

Use Laravel web routes for server-rendered pages and authenticated operations. Return JSON only where asynchronous frontend updates are useful or where the SRS requires structured responses.

No separate API server, GraphQL layer or public developer API.
Decision factor	Analysis
Alternatives	REST-only backend, GraphQL, tRPC
Why selected	Minimal duplication and simple session authentication
Trade-offs	Frontend and backend are more closely integrated
Cost	$0
Complexity	Low
Risk	Inconsistent validation and error-response formats

Proposed endpoint examples:
Method	Endpoint	Purpose
GET	/courses	Course catalog
GET	/courses/{course}	Course details
POST	/register	Student registration
POST	/login	Student authentication
POST	/admin/login	Administrator authentication
POST	/logout	End session
POST	/student/courses/{course}/enroll	Enroll
POST	/student/courses/{course}/unenroll	Unenroll
GET	/materials/{material}/content	Authorized content access
POST	/student/materials/{material}/complete	Record completion, if flat units are approved
POST	/contact	Store contact message
POST	/admin/courses	Create course
PATCH	/admin/courses/{course}	Update course
DELETE	/admin/courses/{course}	Eligible course deletion
POST	/admin/courses/{course}/materials	Add learning material
PATCH	/admin/students/{student}/deactivate	Deactivate student
PATCH	/admin/messages/{message}/read	Mark message read

These are proposed route contracts, not a finalized API specification.

Use appropriate HTTP responses: 200, 201, 401, 403, 404, 409, 422, 429 and 500. Server-rendered forms may use redirects and validation messages.
4.8 Storage
Selected: Laravel local filesystem.
Private storage
storage/app/private/materials/
Protected course PDFs. Accessible only through authorized backend routes.


Public media storage
storage/app/public/thumbnails/
Course thumbnails, subject to approved catalog visibility.


Static design assets
public/assets/
Logo, fonts, artwork, sculpture poster and optimized 3D model.


Decision factor	Analysis
Why	Local deployment, no external storage dependency
Alternatives	AWS S3, Cloudinary, Supabase Storage, Cloudflare R2
Trade-offs	Files depend on the host's disk and backup procedures
Cost	$0 additional service cost
Complexity	Low
Risk	Missing files, unauthorized access and disk exhaustion

Laravel's native filesystem abstraction supports local storage directly. 
Laravel PHP 13.x


Protected PDFs must never be placed in the publicly accessible directory or exposed through an unrestricted storage symlink.

Proposed upload limits, requiring approval:
File type	Maximum size
PDF learning material	10 MB
Uploaded course thumbnail, if approved	2 MB
Optimized displayed thumbnail	150 KB target
3D model	2 MB target
Hero fallback poster	250 KB target

Validate actual file content, MIME type, size and structure. Generate random storage names and prevent executable content. MIME validation alone cannot establish that a PDF is harmless.

For failed uploads or database writes, remove staged files or reconcile orphaned files without returning false success.
4.9 Search
Selected: SQLite search through Eloquent.
Decision factor	Analysis
What	Parameterized text matching and category filters
Why	Small course catalog and simple student search
Alternatives	Algolia, Meilisearch, Typesense, Elasticsearch, SQLite FTS5
Trade-offs	No advanced relevance ranking or typo tolerance
Cost	$0
Complexity	Low
Risk	Slow substring searches if the database grows significantly

Proposed search fields:
Search	Fields
Course search	Title, description, instructor name
Course filter	Category
Administrator student search	Full name, email

Use GET query parameters for search and filters. Implement server-side pagination for growing administrator tables, subject to final UI behavior.

No external search engine is justified.
4.10 Payments
Selected: None.
Payment capability	Status
Online payment gateway	Excluded
COD checkout	Not applicable
Stripe	Not used
PayPal	Not used
JazzCash	Not used
Easypaisa	Not used
Payment database tables	Not required
Transaction fees	$0

NEXORA provides instant enrollment without payment or administrator approval.

There is no unavoidable payment-processing cost because no financial transaction exists.
4.11 Email
Selected: Internal contact-message storage.
Decision factor	Analysis
What	Contact messages stored in SQLite
Why	Administrators read messages through their dashboard
Alternatives	SMTP, Resend, Brevo, Mailgun
Trade-offs	No outbound notifications
Cost	$0
Complexity	Very low
Risk	Administrators must manually check contact messages

No transactional email, business email domain, verification messages or password-reset delivery will be configured.

The contact form is fully functional without SMTP.
4.12 Administrator interface
Selected: Custom Blade administrator portal using the Stitch designs.
Decision factor	Analysis
Alternatives	Filament, Laravel Nova, Backpack, AdminLTE
Why selected	Preserve the existing NEXORA visual identity
Trade-offs	Management screens must be connected manually
Cost	$0
Complexity	Medium
Risk	Generated UI may contain decorative controls that do not map to approved operations

Do not install an administrator dashboard template that replaces the designs.

The nine administrator screens share one layout, reusable tables, forms, statistics cards and dialogs.

Dashboard statistics must be calculated from actual persistent records, not hardcoded demonstration numbers.

5. Visual and animation architecture
5.1 2D animation
Selected: CSS animations + browser Web Animations API + Intersection Observer.
Decision factor	Analysis
Alternatives	GSAP, Motion, Anime.js
Why selected	Approved effects do not require a large animation framework
Trade-offs	Complex timelines require more manual coordination
Cost	$0
Complexity	Low
Risk	Animation conflicts if effects are not centralized

Effect	Implementation
Heading reveals	CSS transform and opacity
Section reveals	Intersection Observer
Staggered entrances	CSS animation delays
Card tilt	Pointer events and CSS perspective
Magnetic buttons	CSS transforms and requestAnimationFrame
Animated statistics	requestAnimationFrame
Progress bars	CSS transitions
Decorative cursor	Pointer events
Parallax	Bounded transform updates
Loading states	CSS spinner and skeleton
Modal transitions	CSS opacity and transform

This avoids installing several animation libraries that solve overlapping problems.
5.2 3D rendering










Three.js
Native JavaScript WebGL renderer

Decision factor	Analysis
What	Three.js with GLTFLoader and an optimized GLB scene
Why	Supports the interactive sculpture without requiring React or hosted 3D services
Alternatives	Babylon.js, React Three Fiber, Spline
Trade-offs	Requires local scene assets and rendering optimization
Cost	$0 software fees
Complexity	Medium–high
Risk	GPU performance, model quality and two-day asset creation timeline

Three.js is MIT-licensed and can render entirely on the user's device. 
GitHub


Use Blender as the optional free local modeling and asset-optimization tool.
Knowledge Sculpture rendering strategy






















18














Visual direction references, not finalized or licensed production assets.Desktop
Interactive WebGL scene with pointer-responsive movement.
Mobile / tablet
Optimized static sculpture render by default.


3D performance budgets inherited from the design blueprint:
Maximum live scenes1
Homepage only

Hero model target2 MB


Maximum pixel ratio1.5×


Rendering fallback threshold30 FPS



Fallback order:
Full interactive 3D scene

Simplified materials and resolution

Static cinematic sculpture poster

Branded CSS placeholder

The design blueprint specifies a single live scene and adaptive fallbacks; these budgets are proposed targets, not measured performance results. Pasted text (6).txt

5.3 Motion and page transitions
Selected: CSS transitions and progressive View Transition API enhancement.

Use native page navigation with optional cross-document view transitions on supported browsers.
Motion	Target duration
Public page transition	300 ms
Portal page transition	150 ms
Hero entrance	1200 ms
Heading reveal	600 ms
Card hover	250 ms
Button interaction	150 ms
Modal entrance	250 ms
Progress animation	300 ms
Animated counters	800 ms

Unsupported browsers use standard navigation without artificial delays.

Do not introduce scroll hijacking or a heavy smooth-scroll library. Native smooth anchor scrolling is sufficient for the existing design.
5.4 NEXORA animated footer signature
The latest requested design revisions extend the animated NEXORA signature beyond the homepage to the public website, reduce its typography size and replace its earlier muted-gold treatment with a silver/chromium appearance.

Implement this as one reusable Blade component.
components/public/brand-marquee.blade.php



Illustrative chromium typography treatment, not a final rendered component.Technical approach:
- CSS gradient clipped to the wordmark for a polished chromium effect.
- CSS transform animation for the seamless horizontal marquee.
- Shared implementation across the five public pages.
- Placement directly below the existing footer.
- Proposed typography: approximately 80px desktop and 40px mobile.
- Slow 35-second animation loop.
- Pause control and static reduced-motion alternative.
- No WebGL, video background or external animation service.
The precise reduced typography size is an architectural implementation proposal because the latest refinement did not establish exact dimensions. Confirm against the final Stitch export.
5.5 Design system integration
The architecture must preserve the latest revised design instead of reverting to the original dark dashboard specification.

Ivory
#F4EFE6


Cream
#FFFCF7


Charcoal
#191917


Gold
#BDA477


Sand
#DED5C6


Bronze
#8C7354


Graphite
#292927


Chrome
#C0C0C0



Design area	Implementation
Public website	Preserve approved Stitch appearance
Student portal	Ivory workspace, cream cards, charcoal sidebar
Admin portal	Ivory workspace, cream tables, charcoal sidebar
Administrator login	Centered light-theme form
Heading font	Cormorant Garamond
Functional font	Manrope
Icons	Lucide outline icons
Brand marquee	Silver/chromium typography
Design tokens	Centralized CSS variables

The light portal theme and light administrator login supersede the original dark workspace design. Pasted text (8).txt


6. Infrastructure architecture
6.1 Caching
Selected: Laravel file cache and browser asset caching.
Decision factor	Analysis
Alternatives	Redis, Memcached, CDN caching
Why selected	Minimal traffic and one local application instance
Trade-offs	Not suitable for distributed application caching
Cost	$0
Complexity	Low
Risk	Stale cached data

Cache compiled assets and static resources. Use versioned filenames for CSS and JavaScript.

Do not initially cache student progress, authorization decisions, enrollment eligibility or administrator statistics. These must reflect authoritative data.

Redis is unnecessary.
6.2 Background jobs
Selected: No dedicated background worker.
Operation	Execution
Registration	Synchronous
Login	Synchronous
Course creation	Synchronous
Enrollment	Synchronous transactional operation
PDF upload	Synchronous
Progress calculation	On demand
Contact submission	Synchronous
Dashboard statistics	On demand
Demo data initialization	Artisan command
Backup	Manual local command

Laravel's synchronous queue driver may be retained as configuration, but no queue worker or additional service is required.
Decision factor	Analysis
Alternatives	Redis Queue, Laravel Horizon, RabbitMQ
Trade-offs	Long-running operations would block requests
Cost	$0
Complexity	Very low
Risk	Oversized file uploads or expensive processing

Bounded file sizes and simple operations make this appropriate.
6.3 Hosting
Selected: Existing local computer using Laravel's development server.

The discovery notes, scope document and SRS explicitly limit the current deployment to a local environment.
http://127.0.0.1:8000


Hosting option	Decision	Reason
Local computer	Selected	Matches approved deployment
Vercel	Not selected	Different deployment model; persistent local SQLite and PHP architecture do not fit
Netlify	Not selected	Static/serverless deployment does not fit this monolith
Render	Not selected	Hosted runtime and persistence constraints are unnecessary
Railway	Not selected	Usage-based hosted infrastructure is unnecessary
Supabase	Not selected	Introduces remote service dependencies
Paid VPS	Prohibited	Violates zero-budget requirement

No cloud hosting free tier is being relied upon. Consequently, there is no cloud cold start, monthly compute quota, external database connection cap or hosted storage allowance to exhaust.

The local development server must not be exposed directly to the public internet.

If public production deployment is requested later, it requires a separate architecture evaluation. This document does not claim that an always-online, publicly hosted PHP application with persistent storage is guaranteed to remain free indefinitely.
6.4 CI/CD
Selected: Git + local automated quality checks.

GitHub Free may be used optionally for remote source-code version control, but remote CI/CD is not a required runtime dependency.
Capability	Technology
Version control	Git
Remote repository	GitHub Free, optional
Backend tests	PHPUnit
PHP formatting	Laravel Pint
Frontend build	Vite
Continuous integration	Local scripts
Continuous deployment	Not required
Database migrations	Laravel Artisan

Local verification pipeline:
1

Install locked dependencies


2

Run PHP formatting checks


3

Execute database migrations in test environment


4

Run automated feature tests


5

Build production frontend assets


6

Perform manual acceptance checks


7

Deliver local application


GitHub Actions is deliberately not mandatory. Its private-repository compute and storage allowances can change, and exceeding applicable included usage can introduce charges. 
GitHub Docs


Running CI checks locally eliminates that billing risk.

7. Security architecture
7.1 Security controls
Threat	Required protection
SQL injection	Eloquent and parameterized queries
Cross-site scripting	Blade escaping and safe text rendering
CSRF	Laravel CSRF protection
Password theft	One-way password hashing
Brute-force login	Rate limiting
Session fixation	Session regeneration
Privilege escalation	Server-assigned roles and policies
IDOR	Resource ownership checks
Unauthorized PDF access	Private filesystem and authorized routes
Malicious uploads	MIME, content, structure and size validation
Mass assignment	Explicit field allowlists
Duplicate enrollment	Proposed database uniqueness constraint
Duplicate completion	Unique completion association
Invalid course deletion	Transaction and foreign-key restriction
Secret exposure	Environment configuration and Git exclusions
Error leakage	Safe error messages and private logs

7.2 Authorization enforcement sequence
Incoming HTTP request


Validate authentication


Verify account eligibility


Verify required role


Verify resource ownership or permission


Validate submitted input


Execute authorized operation


Return permitted response

Any failed authorization check terminates the request. It must not reach the protected operation.
7.3 Protected PDF access
When a student requests a learning material, the backend must verify their identity, account eligibility, approved enrollment-access rule and the material's relationship to the requested course before returning file content.

The actual student material-access predicate remains pending approval in the supplied permission matrix. Until resolved, access must fail closed. Pasted text (4).txt


Additional controls include Cache-Control: private, no-store on protected file responses, correct content type, X-Content-Type-Options: nosniff and no exposure of filesystem paths.

A PDF displayed in a browser necessarily reaches that browser. The application cannot guarantee that an authorized student will never save or reproduce it. If strict DRM is expected, that would be a new requirement.
7.4 Secure configuration
Proposed local configuration:
APP_NAME=NEXORA
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
DB_FOREIGN_KEYS=true

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=local


Generate the application key locally. Do not commit .env, real credentials, session files, application logs or the live database to the repository.

Use HTTP-only session cookies and SameSite restrictions. Secure cookies must be enabled for any future HTTPS deployment; the loopback HTTP environment requires different cookie settings.

8. SEO architecture
Selected: Native Blade server-rendered metadata.
Requirement	Implementation
Page title	Unique Blade metadata
Meta description	Page-specific description
Semantic HTML	Header, main, section, navigation and footer
Heading structure	Logical H1–H4 hierarchy
Image accessibility	Appropriate alternative text
Course metadata	Dynamic server-rendered values
Protected pages	Noindex metadata
Public indexing	Not applicable to localhost

Decision factor	Analysis
Alternatives	SEO packages, headless CMS
Why selected	Basic metadata does not justify a dependency
Cost	$0
Complexity	Very low
Risk	Incorrect metadata or accidentally indexable protected content after future deployment

No paid SEO service or external analytics platform is required.

A local application cannot be publicly indexed through ordinary search-engine crawling.
9. Accessibility architecture
Selected: Semantic HTML, native browser controls and accessibility testing.

The proposed design target remains WCAG 2.2 AA, not formal certification.
Area	Implementation
Text contrast	Minimum 4.5:1 for normal text
Large text contrast	Minimum 3:1
Keyboard navigation	All essential actions
Focus indicators	Visible 2px outline
Touch targets	44×44px design target
Form labels	Persistent labels
Errors	Associated field messages
Dialogs	Native dialog where suitable, focus management
Status changes	Accessible live regions
Progress	Semantic progress indicators and numeric values
Reduced motion	CSS media query and JavaScript handling
Continuous animation	Pause/play effects control
3D content	Decorative and hidden from assistive technology
Responsive layout	Down to 320px
Text zoom	200% support

Free testing tools: axe-core, browser developer tools, Lighthouse and manual keyboard testing.

No accessibility subscription is needed.

PDF accessibility also depends on the quality and structure of the uploaded learning documents.
10. Performance architecture
The frontend should prioritize content and functional controls before visual effects.
Loading priority
1. HTML and essential styles




2. Text, navigation and forms




3. Required course data




4. Images and local fonts




5. Decorative motion




6. Interactive 3D




Relative implementation priority, not measured loading percentages.
Proposed performance targets
Metric	Target
Largest Contentful Paint	≤2.5 seconds
Interaction to Next Paint	≤200 ms
Cumulative Layout Shift	≤0.1
Core JavaScript, excluding 3D/PDF renderer	≤100 KB compressed
Hero poster	≤250 KB
Course thumbnail	≤150 KB
Interactive GLB asset	≤2 MB
Concurrent live WebGL canvases	1
3D fallback threshold	30 FPS

These are engineering targets requiring approval and measurement, not existing SRS guarantees.
Optimization decisions
- Compile production assets using Vite.
- Use WebP or optimized equivalent formats for imagery.
- Bundle local WOFF2 fonts and use font-display: swap.
- Eager-load the essential hero poster; lazy-load below-fold imagery.
- Dynamically import Three.js only on the homepage.
- Disable expensive 3D effects on unsupported devices.
- Pause animation when offscreen or the browser tab is hidden.
- Use eager loading for relevant database relationships.
- Avoid N+1 queries.
- Index frequently queried relational fields.
- Never load an entire PDF library on unrelated pages.
- Avoid external CDN and third-party tracking requests.
11. Monitoring and logging
Selected: Laravel local logging + browser developer tools.
Decision factor	Analysis
Alternatives	Sentry, Datadog, New Relic, Grafana stack
Why selected	Local academic project without uptime monitoring requirements
Trade-offs	No remote error alerts or distributed tracing
Cost	$0
Complexity	Low
Risk	Logs must be reviewed manually

Use application logs for unexpected exceptions, failed persistence, authorization failures, invalid uploads and operational errors where appropriate.

Suggested location:
storage/logs/


Do not log passwords, session identifiers, complete PDF content or sensitive contact-message contents.

A dedicated persistent business audit trail remains a proposed requirement rather than an approved feature. Do not create an audit dashboard or expose audit data without approval.

12. Frontend and utility library selection
The architecture deliberately limits dependencies to those that solve an actual problem.
Category	Selected technology	Cost	Status
Frontend templating	Blade	$0	Required
CSS framework	Tailwind CSS	$0	Required
Build tool	Vite	$0	Required
JavaScript	Native ES modules	$0	Required
Icons	Lucide	$0	Required
2D animation	CSS and Web Animations API	$0	Required
Scroll reveals	Intersection Observer	$0	Required
3D rendering	Three.js	$0	Required for interactive hero
3D models	Blender / GLB	$0	Asset creation
Forms	Native HTML and Laravel validation	$0	Required
Dialogs	Native HTML dialog	$0	Required where applicable
Dropdowns	Native select	$0	Required
Charts	Native CSS/SVG	$0	Only if existing design requires
PDF viewing	Native browser PDF viewer	$0	Subject to access-method approval
Custom PDF renderer	PDF.js	$0	Conditional fallback
Font assets	Cormorant Garamond, Manrope	$0	Required
Image processing	PHP GD	$0	If thumbnail upload is approved
Testing	PHPUnit	$0	Required
Formatting	Laravel Pint	$0	Recommended
Accessibility testing	axe-core / Lighthouse	$0	Recommended
Maps	None	$0	Not required
Rich-text editor	None; plain text	$0	Proposed
State management	None; local component state	$0	Not required

PDF.js is an Apache-2.0-licensed browser-based PDF renderer and can be bundled locally if the native browser viewer is insufficient. 
GitHub

Libraries deliberately avoided
Library/service	Reason
Redux	No complex global client state
React Hook Form	No React application
Axios	Native fetch is sufficient
TanStack Query	No separate SPA data layer
Chart.js / Recharts	Existing statistics require simple counters
GSAP	Native animation techniques cover the planned effects
Lenis	Native smooth scrolling is sufficient
React Three Fiber	Three.js can operate directly
shadcn/ui	React dependency is unnecessary
Bootstrap	Could conflict with the existing visual system
Filament	Existing custom administrator interface
Docker	Additional setup is unnecessary for the initial local environment
Redis	No distributed caching or job workload

Avoiding a library is not a judgment that the library is inferior. It means its additional complexity is not justified for NEXORA.

13. Proposed database architecture
The following is a physical-design candidate derived from the logical data requirements. It is not the final database schema because several business rules remain unresolved.
Table	Purpose
users	Student and administrator accounts
courses	Course metadata
categories	Predefined course classifications, if approved
learning_materials	PDF and text material records
enrollments	Student-course associations
completions	Individual completion records
contact_messages	Contact submissions and read status

No tables for quizzes, assignments, grades, payments, orders, subscriptions or instructor accounts.
13.1 Proposed entity relationship model
Proposed flat learning-unit model. Category representation, enrollment lifecycle, completion target and metadata remain subject to approval.13.2 Data integrity
Proposed database safeguards:
- Unique normalized email for user accounts.
- Only Student and Administrator roles.
- Valid course references for learning materials.
- Valid student/course references for enrollments.
- At most one active enrollment per student/course pair.
- Unique completion per authorized enrollment/material pair.
- Foreign-key restriction on courses with enrollment records.
- Transactional enrollment and deletion operations.
- No orphaned completion records.
- No client-supplied authoritative progress percentage.
Enforce the completion's course relationship through server validation and suitable database constraints.

SQLite does not provide the same row-locking behavior as server-based databases. Concurrent enrollment and deletion must be tested using actual SQLite transactions, foreign keys and bounded conflict handling rather than assuming MySQL-style row locks work.
13.3 Progress calculation
Recommended business-rule candidate: each PDF or text material is one completable learning unit.
\[
\text{Progress}=
\frac{\text{Completed units}}{\text{Total units}}
\times100
\]

Learning progress demonstration
Interactive example of the proposed calculationTotal learning materials

8



Completed materials

3




Calculated progress

3 of 8 materials completed
38%


The calculation should be derived from persisted completion records instead of storing an independently editable percentage.

The example uses a proposed zero-material value of 0% and whole-number rounding. Those rules require approval.

14. Project folder structure
Use Laravel's standard directory conventions rather than creating an elaborate custom architecture.
nexora/
│
├── app/
│   ├── Console/
│   │   └── Commands/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Public/
│   │   │   ├── Auth/
│   │   │   ├── Student/
│   │   │   └── Admin/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Providers/
│   └── Services/
│       ├── EnrollmentService.php
│       ├── ProgressService.php
│       ├── LearningMaterialService.php
│       ├── CourseService.php
│       └── DashboardService.php
│
├── bootstrap/
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
│
├── public/
│   ├── assets/
│   │   ├── fonts/
│   │   ├── images/
│   │   ├── models/
│   │   └── brand/
│   └── index.php
│
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   ├── tokens.css
│   │   ├── components.css
│   │   └── motion.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── components/
│   │   ├── motion/
│   │   │   ├── reveals.js
│   │   │   ├── magnetic.js
│   │   │   ├── counters.js
│   │   │   ├── tilt.js
│   │   │   └── cursor.js
│   │   ├── three/
│   │   │   └── knowledge-sculpture.js
│   │   └── learning/
│   │
│   └── views/
│       ├── layouts/
│       │   ├── public.blade.php
│       │   ├── auth.blade.php
│       │   ├── student.blade.php
│       │   └── admin.blade.php
│       ├── components/
│       │   ├── public/
│       │   ├── portal/
│       │   └── ui/
│       ├── public/
│       ├── auth/
│       ├── student/
│       └── admin/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
│   ├── app/
│   │   ├── private/
│   │   │   └── materials/
│   │   └── public/
│   │       └── thumbnails/
│   ├── framework/
│   └── logs/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── docs/
│   ├── discovery.md
│   ├── scope.md
│   ├── agreement.md
│   ├── srs.md
│   ├── role-permission-matrix.md
│   ├── data-requirements.md
│   ├── design-system.md
│   ├── sitemap.md
│   ├── design.md
│   ├── design-changes.md
│   ├── template-check.md
│   └── architecture.md
│
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
├── artisan
└── README.md


Commit both dependency lockfiles to ensure reproducible installation.

15. Page and route architecture
Maintain the existing 21-screen sitemap. Do not generate new product pages.
ID	Page	Proposed URL
PG-01	Home	/
PG-02	About Us	/about
PG-03	Course Catalog	/courses
PG-04	Course Details	/courses/{course}
PG-05	Contact Us	/contact
PG-06	Student Login	/login
PG-07	Student Registration	/register
PG-08	Admin Login	/admin/login
PG-09	Student Dashboard	/student/dashboard
PG-10	My Courses	/student/courses
PG-11	Course Learning	/student/courses/{course}/learn
PG-12	Student Profile	/student/profile
PG-13	Admin Dashboard	/admin/dashboard
PG-14	Course Management	/admin/courses
PG-15	Add Course	/admin/courses/create
PG-16	Edit Course	/admin/courses/{course}/edit
PG-17	Material Management	/admin/courses/{course}/materials
PG-18	Student Management	/admin/students
PG-19	Edit Student	/admin/students/{student}/edit
PG-20	Enrollment Monitoring	/admin/enrollments
PG-21	Contact Messages	/admin/messages

Guest access to course catalog and details remains an open authorization decision.

Use modal overlays for confirmations and message details rather than introducing additional screens.
16. Reusable component architecture
Component group	Components
Public	Navbar, footer, marquee, hero, section heading, course preview
Authentication	Auth header, artwork panel, credential form
Portal	Sidebar, topbar, welcome panel, statistics card
Forms	Input, textarea, select, file input, error summary
Data	Table, pagination, status badge, empty state
Feedback	Dialog, loading indicator, alert, restricted state
Learning	Material navigation, PDF reader, text reader, progress bar
Visual	Sculpture canvas, sculpture poster, reveal wrapper

All pages should reuse components rather than independently duplicating their HTML and CSS.

For example, Add Course and Edit Course should share the same underlying course form component while using different actions and initial data.

17. Zero-cost verification
17.1 Complete operating-cost estimate
MANDATORY MONTHLY SERVICE COST$0.00
For the approved local deployment using existing hardware.
Frontend hosting

$0

Backend hosting

$0

Database

$0

Authentication

$0

File storage

$0

Search

$0

Email API

$0

Payment processing

$0

CDN

$0

Monitoring

$0

CI/CD

$0

Animation and 3D engines

$0


Annual mandatory service cost

$0


This means zero additional mandatory software licensing and hosted-service fees. Existing hardware, electricity and any internet connection required to download dependencies are not inherently free.
17.2 Licensing and usage restrictions
Technology	Licensing model	Metered runtime
Laravel	MIT	No
PHP	PHP License	No
SQLite	Public domain	No
Tailwind CSS	MIT	No
Vite	MIT	No
Three.js	MIT	No
Lucide	ISC	No
Blender	GPL	No
PDF.js	Apache-2.0	No
PHPUnit	BSD-3-Clause	No
Cormorant Garamond	SIL Open Font License	No
Manrope	SIL Open Font License	No

Preserve applicable license notices and separately verify the licensing of every third-party image, course document and 3D asset.

Open-source software licensing does not automatically grant permission to use every asset created with that software.
17.3 Capacity verification
The supplied data requirements establish six to eight demonstration courses but do not establish student counts, concurrency, maximum file sizes or traffic targets. Pasted text (5).txt


Therefore, the following is a proposed academic demonstration capacity model, not a confirmed traffic forecast.
Local capacity estimator
Adjust the assumptions to estimate demonstration data volume.Courses
8



Student accounts
50



PDFs per course
5



Average PDF size
3 MB




PDF storage120 MB

Possible enrollment pairs400

Possible PDF completion pairs2,000

Cloud storage charges$0


Excludes text materials, historical enrollment periods, development dependencies, application files and backups. Association counts assume one retained enrollment per student/course pair.
17.4 Infrastructure limits
Resource	Limitation	Assessment
Compute	Existing computer's CPU and memory	Verify on demonstration machine
Database size	SQLite and available disk limits	Appropriate for proposed demo volume
Storage	Available local disk	No provider quota
Bandwidth	Local computer/network	No hosted bandwidth cap
HTTP requests	Local server capacity	No provider request cap
Database connections	Local resources and SQLite locking	No hosted connection quota
Concurrent writes	SQLite single-writer behavior	Test overlapping mutations
Cold starts	No cloud sleep policy	Local server must remain running
Monitoring	Local disk and log retention	No paid ingestion allowance
CI execution	Local machine	No paid CI/CD minutes

Conclusion: The recommended architecture satisfies the zero-service-cost constraint without relying on speculative cloud free-tier allowances. Capacity suitability is reasonable for the academic demonstration, but cannot be guaranteed for unspecified production traffic without benchmarking.

18. Local development and deployment
18.1 Required development tools
Tool	Proposed version
PHP	8.4
Laravel	13.x
Composer	2.x
Node.js	24 LTS
SQLite	Compatible maintained version
Tailwind CSS	4.x
Vite	Laravel-compatible version
Git	Maintained stable version
Browser	Current Chrome, Edge or Firefox

Pin exact package versions through dependency lockfiles after compatibility verification.

For Windows, the existing PHP environment or freely installed PHP and Composer can be used. XAMPP, Docker and a separate MySQL installation are not mandatory.
18.2 Proposed installation workflow
Once the repository is implemented:
composer install

npm ci

php artisan key:generate

php artisan migrate --seed

npm run build

php artisan serve --host=127.0.0.1


Before running these commands, create .env from .env.example and initialize the SQLite database file according to the README.

Open:
http://127.0.0.1:8000


During frontend development, npm run dev may be used. For the final demonstration, prefer the compiled frontend build to avoid requiring a second development process.
18.3 Backup strategy
Back up the SQLite database and private/public uploaded content together.

For a simple local handover, stop the application before copying database and media files, or use SQLite's supported backup mechanism. Do not copy only a live WAL-mode database file while ignoring uncheckpointed state.

No paid backup service is required.

19. Testing architecture
19.1 Automated testing
Use Laravel feature tests with PHPUnit and a separate testing database.
Test area	Essential coverage
Authentication	Valid/invalid login, registration and logout
Role separation	Student cannot access admin operations
Ownership	Student cannot access another student's private records
Deactivation	Restricted login and protected access
Courses	Create, update and eligible deletion
Enrollment	Valid, duplicate and concurrent requests
Course deletion	Reject when enrollment records exist
PDF upload	Reject invalid and oversized files
PDF authorization	Direct unauthorized file requests denied
Progress	Completion is idempotent; cross-course completion denied
Contact	Validation, persistence and mark-read
Statistics	Correct database-derived values
Persistence	Data retained across normal restarts

Use temporary storage during tests so automated operations do not modify real demonstration files.
19.2 Manual frontend testing
Implementation acceptance checklist

0/12 checked


[ ] Verify all 21 screens against the latest Stitch designs
[ ] Confirm light student and admin workspaces
[ ] Verify reduced-size chromium NEXORA public footer strip
[ ] Test desktop and mobile navigation
[ ] Test forms and validation feedback
[ ] Test loading, empty, error and restricted states
[ ] Verify keyboard access and dialog focus
[ ] Verify reduced-motion behavior and animation pause control
[ ] Test 3D fallback on unsupported devices
[ ] Test protected PDF access
[ ] Check browser console and failed asset requests
[ ] Run final demonstration from compiled local assets
 Copy checklist
No tests have been executed at this architecture stage.

20. Development timeline and implementation priority
The two-day schedule is ambitious for 21 designed screens, persistent functionality, comprehensive authorization, responsive styling and interactive 3D.

The architecture reduces setup effort, but does not eliminate implementation and testing work.
Proposed two-day implementation plan
Illustrative working-hour allocation; not a delivery guarantee.Day 1

8 working hours
1h

2h

3h

2h



Environment and database

1h

Authentication and authorization

2h

Course, material and admin logic

3h

Enrollment, progress and contact

2h

Day 2

8 working hours
3h

2h

2h

1h



Stitch component integration

3h

Motion and 3D integration

2h

Functional and security testing

2h

Local handover and documentation

1h


Priority classification
Priority	Deliverable
P0	Database, authentication, authorization and persistence
P0	Course management, learning materials and enrollment
P0	Completion, progress and Continue Learning
P0	Admin management and contact messages
P1	All existing Stitch page compositions
P1	Responsive layouts and reusable design system
P1	Homepage interactive 3D and fallback assets
P1	Public brand marquee
P2	Decorative cursor, magnetic effects and parallax refinement
P2	Additional visual and performance polish

Priority determines implementation order, not permission to silently remove approved functionality.

21. Architectural risks
Risk	Severity	Mitigation
Two-day timeline	High	Reuse Stitch markup and shared components; build core workflows first
Unresolved completion structure	High	Obtain approval before final schema implementation
Enrollment history and deletion rules	High	Preserve records conservatively and block uncertain deletion
Missing final 3D model	High	Use optimized procedural geometry or original model and poster
Generated UI contains unsupported features	Medium	Audit every control against SRS
Unknown Stitch export format	Medium	Inspect export before committing to conversion effort
SQLite concurrent writes	Medium	Short transactions, constraints and concurrency tests
PDF mobile compatibility	Medium	Approved browser viewer or locally bundled PDF.js
Unauthorized resource access	High	Server-side policies and feature tests
Local environment configuration	Medium	Reproducible README and locked dependencies
Storage loss	Medium	Coordinated database and media backups
Unlicensed artwork	Medium	Original or properly licensed assets
Unspecified performance requirements	Medium	Approve budgets and benchmark actual hardware

The largest architectural risk is not infrastructure cost. It is the combination of unresolved business rules, custom visual assets and a compressed development schedule.
22. Proposed business-rule decisions requiring approval
These decisions would simplify implementation, but they are not automatically approved by selecting Laravel or SQLite.
Open requirement	Recommended candidate
Learning structure	Flat PDF/text learning units
Progress formula	Completed units divided by total units
Empty course progress	0%, with no Continue Learning destination
Continue Learning	First incomplete material in sequence
Completed course	Allow access to completed learning content
Duplicate enrollment	Prevent duplicate active enrollment
Unenrollment	Retain record and revoke future material access
Re-enrollment	Reactivate association and retain completion history
Course deletion	Block if any historical or active enrollment exists
Anonymous browsing	Allow public catalog and course details
Learning access	Active enrolled students and authorized administrators
Student profile	Full name and email only
Administrator identifier	Email and password
Deactivation	Block login and existing protected sessions
Contact form	Name, email, subject and message
PDF size limit	10 MB
PDF viewing	Embedded authorized viewer
Thumbnail supply	Validated local image upload
Category management	Predefined categories; no standalone category CRUD
Text materials	Plain text with safe rendering
Audit logging	Security-relevant local operational logs; no audit UI

Until approval, the permission matrix's deny-by-default behavior must remain in effect for unresolved operations.

APPROVED ARCHITECTURE CANDIDATE
NEXORA Stack v1.0
Local-first modular monolith
Pending approval


Architecture

Server-rendered modular monolith


Frontend

Blade + Tailwind CSS


Backend

Laravel 13


Language

PHP 8.4 + JavaScript


Database

SQLite


ORM

Eloquent


Authentication

Laravel native sessions


Authorization

Middleware + Policies + Gates


API

Same-origin REST-style HTTP


Storage

Local filesystem


Search

Database queries


Payments

None


Email

None — stored contact messages


Admin

Custom Stitch-based Blade interface


2D animation

CSS + Web Animations API


3D

Three.js + GLB


Motion

Native browser APIs


Icons

Lucide


Fonts

Cormorant Garamond + Manrope


Build tool

Vite


Caching

File cache + browser cache


Background jobs

No dedicated worker


Hosting

Localhost


Version control

Git


CI/CD

Local verification pipeline


Testing

PHPUnit + manual QA


Monitoring

Laravel local logs


External paid services

None



Monthly fees$0

External runtime APIs0

ComplexityLow–medium



Final architectural assessment
Laravel with Blade and SQLite provides the best overall balance for the currently documented NEXORA requirements, assuming comparable developer familiarity with the evaluated frameworks.

It delivers an integrated backend, persistent database, secure authentication, custom Stitch-based frontend, protected file management and browser-side cinematic effects without introducing mandatory paid infrastructure or unnecessary distributed systems.

Architectural disclosures: I selected Laravel, SQLite, PHP 8.4, native browser animations, Three.js, local CI and the proposed capacity and performance budgets without prior technology approval. The actual Stitch source exports, hardware capacity, dependency compatibility and final 3D assets have not been independently tested. The business-rule decisions in Section 22 remain proposals, and the two-day completion schedule is not guaranteed.

## Architecture Approval Record

### Subsequent business-rule record — 5 December 2026

The owner approved the business decisions and implementation sequence in the
5 December 2026 authorization. The technology architecture remains locked.
The independent contact slice is approved; conflicting material and UI scope
decisions are recorded and isolated in `docs/business-rules.md`. The complete
candidate schema and unrelated business operations are not thereby approved
without the requested SRS consistency review.

- **Project:** NEXORA — Online Course Management System
- **Architecture version:** 1.0
- **Approval date:** December 4, 2026
- **Approved by:** Project Owner
- **Technology architecture status:** APPROVED
- **Business-rule status:** PENDING SEPARATE APPROVAL
- **Mandatory recurring service cost:** $0
- **Deployment:** Local environment

### Approval statement

The project owner has approved the proposed NEXORA technology architecture. All subsequent technical design, database planning, implementation and testing must follow the approved architecture.

No technology substitution or additional mandatory dependency may be introduced without explicit approval.

Architecture approval does not constitute approval of unresolved business rules, additional features, proposed performance targets or unverified capacity assumptions.

All outstanding business-rule proposals require separate human approval.

### Final status

TECHNOLOGY ARCHITECTURE: APPROVED AND LOCKED

BUSINESS RULES: OWNER DECISIONS RECORDED; CONFLICTING SCOPE ISOLATED

IMPLEMENTATION: CONTACT SUBMISSION IN PROGRESS; OTHER FEATURES GATED
