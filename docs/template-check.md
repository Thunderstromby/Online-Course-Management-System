NEXORA — Template Sourcing Report
Suggested filename: docs/template-sourcing.md
Project: Online Course Management System (OCMS)
Design concept: The Art of Learning
Research date: December 4, 2026
Budget constraint: Free templates and open-source resources only
Status: Recommendation pending approval
1. Executive recommendation
Generate an original NEXORA UI using Google Stitch, supported by selected open-source UI components rather than adapting a complete website template.

NEXORA has a highly specific visual identity that combines cinematic luxury, editorial typography, architectural minimalism and functional dark dashboards. It also requires 21 interconnected screens rather than a simple educational marketing website.

The most suitable approach is to use:
- Framer templates: Visual inspiration for the public website.
- shadcn/ui: Reusable components for authentication, student and administrator interfaces, if a compatible frontend stack is selected.
- Google Stitch: Original screen generation following the existing design blueprint.
- Custom 3D artwork: The signature Knowledge Sculpture.
This approach preserves the established creative direction while reducing unnecessary development work.
2. Template selection criteria
Candidates are evaluated against the supplied Master Design Blueprint and Section-Wise Sitemap.
Required visual identity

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


Cormorant Garamond
Editorial display headings
Manrope
Functional interface typography

Illustrative typography specimens.
The original requirements include cinematic educational artwork, Lucide outline icons, a 6/6 split homepage hero, one interactive 3D scene, dark portal shells and restrained functional motion. Pasted text (2).txt

Evaluation criterion	Weight
Visual identity and brand compatibility	25%
Layout and sitemap compatibility	25%
Source-code ownership and editability	20%
Cost and licensing	15%
Motion and 3D compatibility	10%
Responsive design and accessibility potential	5%
Total	100%

These weights are analyst-defined for NEXORA, not an external industry rating.
Required screen coverage
21
Required screens







Public website
5 screens


Authentication
3 screens


Student portal
4 screens


Administrator portal
9 screens


A template that only provides a homepage or a course landing page cannot serve as the complete application foundation. Pasted text.txt

3. Framer marketplace candidates
Candidate 01 — Editorial Practice








framer.com


Property	Details
Source	Framer Marketplace
Creator	Stegform
Price	Free
License	Limited — personal and commercial client websites permitted; template redistribution prohibited
Visual fit	Excellent
Sitemap fit	Partial
Editing	Framer canvas and remix

View Editorial Practice 
Free Website Template for Framer


Strengths:
- Refined editorial typography.
- Warm architectural surfaces.
- Fine borders and copper accents.
- Generous whitespace.
- Responsive layouts.
- Avoids generic SaaS gradients.
Required modifications: Replace the fonts with Cormorant Garamond and Manrope, introduce the exact NEXORA palette, replace architectural photography with educational sculptures, restructure all public sections and build the protected portals separately.

Recommendation: Generate an original UI. Use this template as an aesthetic reference.
Candidate 02 — Lintel Architects








framer.com


Property	Details
Source	Framer Marketplace
Creator	Dimas Bayu
Price	Free
License	Limited marketplace license
Visual fit	Excellent
Sitemap fit	Good for public pages
Editing	Framer canvas and remix

View Lintel Architects 
Free Website Template for Framer


Strengths:
- Warm paper-inspired palette.
- Elegant serif typography.
- Architectural compositions.
- Project listing and detail pages that resemble catalog and detail page structures.
- Parallax, hover effects and text reveals.
- Shared sticky navigation and footer.
Potential page mapping:
Template page	NEXORA equivalent
Home	PG-01 Home
Studio	PG-02 About
Projects	PG-03 Course Catalog
Project Details	PG-04 Course Details
Contact	PG-05 Contact

All five public pages have conceptual equivalents, although their actual sections and functionality would need reconstruction.

There is no ready-made student authentication, learning reader, course enrollment system or administrator portal.

Recommendation: Generate an original UI. This is the strongest public website layout reference among the shortlisted Framer candidates.
Candidate 03 — Studia One Academy








framer.com


Property	Details
Source	Framer Marketplace
Creator	Rosyana Studio
Price	Free
License	Limited marketplace license
Visual fit	Moderate
Sitemap fit	Limited
Editing	Framer canvas and remix

View Studia One Academy 
Free Website Template for Framer


Strengths:
- Education-focused content.
- Warm cream-based visual identity.
- Course presentation sections.
- Responsive design.
- Subtle scroll animations.
Weaknesses: Designed around a single course and waitlist, rather than a complete course management system. It also contains mentor, FAQ and signup sections that do not correspond to the NEXORA sitemap.

Recommendation: Generate an original UI. Reference its educational content hierarchy only.
Framer export and portability assessment
Framer's official documentation currently contains conflicting information. Its HTML-export help page states that standalone HTML export is unsupported, while its September 15, 2026 data-portability documentation says published HTML, CSS, JavaScript and assets can be downloaded and moved elsewhere. 
Framer+1


Neither establishes a verified workflow for exporting these templates as clean, maintainable React application source code.

For NEXORA, classify these candidates as:
Capability	Status
Visual editing inside Framer	Supported
Template remix	Supported
Manual component editing	Supported
Maintainable React source export	Not verified
Standalone HTML portability	Conflicting documentation
Complete backend integration	Requires additional development

Do not make Framer export a dependency of the project.
4. Free and open-source template candidates
Candidate 04 — Massively by HTML5 UP








hugo.curtiscode.dev


Property	Details
Source	HTML5 UP
Price	Free
License	Creative Commons Attribution 3.0
Visual fit	Moderate
Sitemap fit	Partial public website
Editable files	HTML, CSS, JavaScript
Self-hosting	Supported

View and download Massively · License

Commercial use and customization are permitted with attribution. 
HTML5 UP


Strengths:
- Bold editorial compositions.
- Large typography and cinematic imagery.
- Content-card layouts.
- Downloadable frontend source.
- No platform dependency.
Weaknesses: Its blog-like structure and centered introduction conflict with the prescribed NEXORA homepage. It does not provide authentication, operational dashboards, enrollment or learning interfaces.

Recommendation: Generate an original UI. The restructuring effort outweighs the benefits of adapting this template.
Candidate 05 — Open by Cruip








madewithreactjs.com


Property	Details
Source	Cruip / GitHub
Price	Free
License	GPL, with additional publisher-stated restrictions
Visual fit	Low to moderate
Sitemap fit	Partial public website
Editable files	React, Next.js, Tailwind CSS
Self-hosting	Supported

Live demo · Source code

Strengths:
- Editable source files.
- Reusable marketing sections.
- Dark visual treatments.
- Responsive components.
- Modern frontend architecture.
Weaknesses:
- Generic technology-product aesthetic.
- Purple and blue SaaS styling requires replacement.
- No complete learning or administration system.
- Homepage composition differs significantly from the blueprint.
Cruip identifies the license as GPL but also states restrictions on template redistribution and resale. Those terms require clarification before incorporating it into client-delivered source code. 
GitHub


Recommendation: Generate an original UI. Do not adopt this as the public website foundation.
Candidate 06 — Mosaic Lite by Cruip








producthunt.com


Property	Details
Source	Cruip / GitHub
Price	Free Lite version
License	GPL, with additional publisher-stated restrictions
Visual fit	Good structural fit
Sitemap fit	Good portal foundation
Editable files	React, Tailwind CSS, JavaScript
Self-hosting	Supported

Live demo · Source code

Strengths:
- Persistent dashboard sidebar.
- Responsive administrative workspace.
- Dark dashboard styling.
- Reusable statistics cards.
- Editable source code.
Potential application:
- PG-09 — Student Dashboard
- PG-13 — Administrator Dashboard
- Shared student and administrator portal navigation
- Statistics cards and management layouts
Required modifications: Remove revenue widgets, charts, unrelated navigation, commercial metrics and unsupported controls. Replace the default theme with charcoal, graphite and muted gold. Rebuild course management forms, material uploads and student learning screens.

The free repository provides React source, but its publisher-stated licensing restrictions require clarification before client source-code delivery. 
GitHub


Recommendation: Generate an original portal using simpler open-source components. Mosaic Lite remains a useful structural reference.
Candidate 07 — Official shadcn/ui Blocks
Recommended component foundation










Dashboard layout











Authentication layout











Portal navigation











Management tables


Property	Details
Source	Official shadcn/ui
Price	Free
License	MIT
Visual fit	Excellent customization potential
Sitemap fit	Excellent functional component fit
Editable files	React/TypeScript and styling source
Self-hosting	Supported
Platform dependency	None on a proprietary visual editor

Browse blocks · GitHub repository · MIT license

The official blocks provide editable authentication, dashboard and sidebar layouts. Their source can be installed into compatible projects and customized directly. 
shadcn/ui+1


Recommended blocks and components:
Block/component	NEXORA application
sidebar-07 or sidebar primitives	Shared portal shell
dashboard-01	Dashboard structural reference
login-02	Student split-screen login
login-01	Administrator login
Signup blocks	Student registration
Card	Course and statistics cards
Table	Management tables
Alert Dialog	Destructive confirmations
Dialog	Contact message details
Sheet	Mobile navigation drawer
Progress	Learning progress
Input	Search and form fields
Select	Course category filtering
Textarea	Contact and learning text
Skeleton	Loading states
Avatar	Student initials
Badge	Account and material status
Alert	Validation and operational feedback

Required customization:
- Apply exact NEXORA semantic color tokens.
- Replace default typography with Manrope and Cormorant Garamond where required.
- Enforce 248px sidebar width and 64px topbar height.
- Apply 8px control radius and 12px card radius.
- Remove unrelated charts, analytics and navigation.
- Use the prescribed Lucide icon treatment.
- Implement the exact sitemap section order.
Recommendation: Adapt these blocks and components within an original NEXORA UI, provided a compatible React-based frontend stack is approved.

This is the strongest candidate because it provides building blocks without imposing a competing brand identity.
Candidate 08 — Tailwind Plus free preview blocks








tailwindcss.com


Property	Details
Source	Tailwind Plus, formerly Tailwind UI
Price	Selected previews free; full library paid
License	Proprietary terms; not blanket MIT
Visual fit	Good customization potential
Sitemap fit	Good component-level fit
Editable files	Depends on the specific block
Self-hosting	Possible with appropriately licensed code

Browse application UI blocks

Tailwind Plus provides selected free previews alongside its commercial component library. 
Tailwind CSS+1


Strengths: Clean forms, responsive layouts, navigation structures and administrative components.

Weaknesses: Not every displayed component is free to acquire or reuse. A free preview should not be assumed to have an unrestricted production license.

Recommendation: Generate an original UI. Use official MIT-licensed shadcn/ui components instead of introducing uncertain commercial licensing dependencies.

No paid Tailwind Plus package is recommended.

5. Comparative evaluation
The following scores are qualitative analyst estimates based on published template information, visual direction, source availability and expected adaptation effort. They are not measured usability or performance results.
Suitability for NEXORA
Estimated fit out of 100Original UI + shadcn/ui

96/100




shadcn/ui Blocks

90/100




Mosaic Lite

74/100




Lintel Architects

72/100




Editorial Practice

69/100




Tailwind Plus previews

65/100




Massively

60/100




Studia One Academy

55/100




Cruip Open

51/100





Candidate	Source access	License suitability	Decision
Editorial Practice	Framer remix	Limited	Reference only
Lintel Architects	Framer remix	Limited	Reference only
Studia One	Framer remix	Limited	Reference only
Massively	HTML/CSS/JS	CC BY 3.0	Not selected
Cruip Open	React source	Clarification needed	Not selected
Mosaic Lite	React source	Clarification needed	Reference only
shadcn/ui	Editable source	MIT	Adapt components
Tailwind Plus	Selected block code	Block-specific	Not selected

6. Selected visual reference strategy










Public website — Lintel Architects

Reference architectural composition, generous whitespace, project-to-course listing structure and cinematic motion.













Visual refinement — Editorial Practice

Reference fine borders, warm neutral surfaces, restrained metallic accents and editorial typography.













Authentication — shadcn/ui

Adapt split-screen and centered authentication layouts, with original NEXORA artwork.













Student and administrator portals — shadcn/ui

Adapt navigation, cards, forms, tables, dialogs and operational feedback components.













Signature 3D — Original artwork

Create the Knowledge Sculpture independently. None of the shortlisted templates provides the exact approved scene.



These visual references are inspiration only, not production assets or permission to copy proprietary designs.
7. Page-by-page template allocation
All 21 screens remain original NEXORA compositions. The table identifies which reusable foundations should support their implementation.
ID	Screen	Selected foundation
PG-01	Home	Original UI + architectural references
PG-02	About Us	Original editorial UI
PG-03	Course Catalog	Original grid + search/select components
PG-04	Course Details	Original editorial composition
PG-05	Contact Us	Original layout + form components
PG-06	Student Login	Adapt login-02
PG-07	Student Registration	Adapt signup components
PG-08	Administrator Login	Adapt login-01
PG-09	Student Dashboard	Sidebar + cards + progress
PG-10	My Courses	Cards + progress + confirmation dialog
PG-11	Course Learning	Original reader + sidebar + progress
PG-12	Student Profile	Avatar + form components
PG-13	Admin Dashboard	Sidebar + statistics cards
PG-14	Course Management	Table + Alert Dialog
PG-15	Add Course	Reusable form components
PG-16	Edit Course	Shared course form
PG-17	Learning Material Management	Original document layout + inputs
PG-18	Student Management	Table + search + badges
PG-19	Edit Student	Form + Alert Dialog
PG-20	Enrollment Monitoring	Read-only table + statistic card
PG-21	Contact Messages	Table + Dialog

The allocation preserves the complete supplied sitemap without adding new routes or features. Pasted text.txt

8. Recommended UI architecture
Original design generation supported by reusable source-code components, not template-dependent development.
Original design responsibilities
The following elements must be designed specifically for NEXORA:
- Brand logo and geometric N monogram.
- Cinematic homepage hero.
- Interactive Knowledge Sculpture and static fallback.
- Educational sculpture imagery.
- Public course discovery experience.
- Course details and enrollment states.
- PDF and text learning reader.
- Role-specific portal navigation.
- Course and learning material management.
- NEXORA-specific operational states.
These elements define the product's identity and cannot be delegated to an unrelated template.
9. Google Stitch generation instructions
Use the following additional instructions alongside the existing Master Design Blueprint.
TEMPLATE AND DESIGN REFERENCE INSTRUCTIONS

Generate an original UI for NEXORA — The Art of Learning.

Do not clone, reproduce or import an entire existing website template.

Use the following reference directions:

Public website
- Lintel Architects: architectural composition, editorial spacing and restrained cinematic motion.
- Editorial Practice: sophisticated typography, warm paper-like surfaces, fine borders and metallic accents.
Use these references for visual principles only. Do not reproduce their layouts, logos, text or proprietary artwork.

Authentication
Use the structural principles of shadcn/ui split-screen and centered authentication blocks.

Student and administrator portals
Use shadcn/ui-compatible structural patterns for sidebars, cards, forms, tables, progress indicators, dialogs and mobile navigation.

Mandatory customization
- Warm Ivory: #F4EFE6
- Deep Charcoal: #191917
- Muted Gold: #BDA477
- Soft Sand: #DED5C6
- Graphite: #292927
- Antique Bronze: #8C7354
- Editorial headings: Cormorant Garamond
- Functional typography: Manrope
- Icons: Lucide outline
- Sidebar width: 248px
- Topbar height: 64px
- Control radius: 8px
- Card radius: 12px
- Feature panel radius: 20px
Follow all remaining semantic tokens, layouts, section sequences and motion specifications from the Master Design Blueprint.

Generate exactly the 21 screens defined in the sitemap.

Create an original Knowledge Sculpture featuring an open sculptural book, two orbital rings and one floating prism. If live 3D is unsupported, represent it with the specified cinematic poster and annotate the required behavior.

Do not add pricing, payments, testimonials, quizzes, assignments, certificates, video lessons, blogs, notifications, advanced analytics or additional pages.

The supplied NEXORA Master Design Blueprint takes precedence over all external template references.

The result must be an original, cohesive and implementation-ready NEXORA interface, with reusable components and no dependency on paid templates.




10. Cost and licensing assessment
Resource	Template acquisition cost
Framer visual references	$0
Official shadcn/ui Blocks	$0
Original UI design	No purchased template
Custom sculpture	No purchased asset assumed
Commercial UI templates	$0 — excluded
Total required template expenditure	$0

This budget covers template acquisition only. It does not guarantee that AI generation usage, artwork production, development, storage or production hosting will be free.

Any production images, fonts, 3D models and other assets must have independently verified usage rights.
11. Decisions, limitations and risks
Item	Finding
Complete matching template	None identified among reviewed candidates
Framer export	Official documentation conflicts; not relied upon
Cruip licensing	Redistribution terms require clarification
Final logo	Still needs production
Knowledge Sculpture	Custom asset required
Frontend framework	Not selected by this report
Template testing	Source not installed or browser-tested
Accessibility	Requires implementation-level verification
Business rules	Existing open questions remain unresolved
Delivery timeline	Two-day constraint remains a significant risk

The blueprint explicitly leaves several business requirements pending and identifies the production artwork, logo and interactive 3D scene as unfinished dependencies. Template selection does not resolve those requirements. Pasted text (2).txt


The sourcing decisions, evaluation weights, suitability scores and component selections in this report are analyst recommendations rather than previously approved client decisions. The template assessment is based on publicly available listings, documentation and repository information, not a completed installation or licensing audit.
12. Final sourcing decision
Original NEXORA UI
Selected design and sourcing approach
Google Stitch
Primary original UI generation

Lintel Architects + Editorial Practice
Public website visual references

shadcn/ui
Reusable functional components, subject to stack approval

Custom Knowledge Sculpture
Signature cinematic brand experience


Required template expenditure$0

Planned screen coverage21/21



Final recommendation: Do not adapt a complete Framer, HTML5 UP or Cruip template. Generate the original NEXORA design in Google Stitch, reference architectural websites for aesthetic refinement, and reuse MIT-licensed shadcn/ui components where technically appropriate.

This provides the best balance between brand originality, maintainable source code, development speed, scope compliance and zero template expenditure.