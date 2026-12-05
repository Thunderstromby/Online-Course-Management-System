NEXORA — Master Design Blueprint
Suggested filename: docs/design-blueprint.md
Version: 1.0
Project: Online Course Management System
Design concept: The Art of Learning
Design target: Google Stitch
Status: Prescriptive design handoff, pending final approval

This blueprint establishes the exact visual identity, reusable component patterns, responsive behavior, page compositions and motion language that Stitch must follow when generating NEXORA's interfaces.

It consolidates the supplied Creative Direction, Design System and Section-Wise Sitemap into one design specification covering all 21 screens, without introducing additional pages or business functionality.
Total screens21

Visual themes2

Live 3D scenes1

Additional pages0



1. Creative identity
1.1 Core concept — The Art of Learning
NEXORA must feel like a prestigious contemporary digital academy, combining the intellectual atmosphere of an architectural library with the sophistication of a modern digital art gallery.

It must not resemble a conventional learning management system, commercial course marketplace or generic SaaS dashboard.






















14














Visual references establish the atmosphere, not layouts or production assets to copy.
1.2 Brand personality
Attribute	Design expression
Intellectual	Expressive serif headings and educational symbolism
Premium	Restrained metallic accents and precise compositions
Cinematic	Directional lighting, dimensional artwork and controlled motion
Futuristic	Glass sculptures and responsive 3D geometry
Calm	Warm neutrals, whitespace and quiet learning surfaces
Trustworthy	Clear controls and predictable navigation
Architectural	Strong grids, fine rules and geometric forms
Professional	Structured administration screens

Primary direction: Cinematic luxury.

Supporting directions: Editorial, architectural minimalism, futuristic and immersive.

Brand archetypes: The Sage and The Creator.
1.3 Experience hierarchy
PUBLIC EXPERIENCEKnowledge worth discovering.
Warm, expressive, editorial and immersive.
Explore Courses



STUDENT EXPERIENCEYour learning journey.
Focused, motivating and comfortable.
Course progress

64%





ADMINISTRATOR EXPERIENCEPlatform overview
Courses
—


Students
—


Enrollments
—





Illustrative theme hierarchy. Progress and dashboard values are not actual application data.
The public website creates desire to learn. The student portal supports learning. The administrator portal supports management.

Visual complexity must decrease as the user moves from discovery into functional workflows.

2. Color blueprint
2.1 Final brand palette

Warm Ivory

#F4EFE6
Primary brand / public background


Deep Charcoal

#191917
Secondary brand / authority and focus


Muted Gold

#BDA477
Signature accent / achievement


Soft Sand

#DED5C6
Secondary light surfaces


Graphite

#292927
Dark cards and panels


Antique Bronze

#8C7354
Decorative metallic details


2.2 Why this palette fits NEXORA
Warm ivory references paper, books, stone and academic environments. It creates an intellectual atmosphere without the clinical appearance of pure white.

Charcoal communicates focus, institutional credibility and sophistication. It provides a comfortable foundation for learning and operational interfaces.

Muted gold represents knowledge, achievement and craftsmanship rather than wealth or commercial exclusivity.

Sand, graphite and bronze introduce architectural material depth without requiring excessive gradients or decorative colors.

This preserves the established NEXORA creative identity rather than introducing a new brand direction.
2.3 Alternative palettes considered
Oxford Heritage

#142B32

#496B60

#D8C8A8

#F1EDE3

#232B29

Rejected: Strong academic credibility, but too traditional for NEXORA’s futuristic sculptural identity.

Terracotta Atelier

#A85E43

#D6AE89

#F5E9DC

#382D29

#766E62

Rejected: Warm and creative, but more suitable for a design studio than an institution-focused learning system.

Obsidian Monochrome

#111111

#252525

#575757

#B7B7B7

#F5F5F5

Rejected: Elegant and futuristic, but too cold and visually impersonal for approachable education.


These alternatives are creative comparisons, not previously approved brand proposals.
2.4 Complete semantic color tokens
Token	Light theme	Dark theme
Background	#F4EFE6	#191917
Surface	#FFFCF7	#292927
Alternate surface	#DED5C6	#222220
Primary text	#191917	#F4EFE6
Muted text	#625C52	#BDB8AE
Decorative border	#DED5C6	#3C3C37
Control border	#857C6D	#85857D
Primary button	#191917	#BDA477
Primary button text	#F4EFE6	#191917
Primary hover	#363630	#D1B98C
Accent text / focus	#70552F	#BDA477
Success	#286348	#80C7A5
Warning	#785009	#E7B965
Error	#A52F35	#FF9B9B
Information	#345C86	#9EC3EA
Disabled surface	#E7E0D5	#363633
Disabled text	#625C52	#BDB8AE

The semantic values from the supplied design system take precedence over the earlier conceptual color swatches.
2.5 Color distribution
Public website65%

25%

10%


Ivory · Charcoal · Accent colors
Student and administrator portals70%

20%

10%


Charcoal · Graphite · Accent colors
These proportions are visual targets, not strict pixel-area requirements.
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.

3. Typography blueprint
3.1 Final font pairing
DISPLAY TYPEFACE
FUNCTIONAL TYPEFACE

Illustrative type specimen; fallback fonts may appear in this preview.Cormorant Garamond supplies the editorial, literary and intellectual personality. Use it for public storytelling and large expressive headlines.

Manrope supplies modernity, precision and functional readability. Use it for navigation, body text, forms, tables, statistics, learning content and dashboards.

This pairing balances academic heritage with contemporary technology.
3.2 Public typography scale
Style	Desktop	Mobile	Weight	Line height
Hero	96px	52px	500	1.00
H1	64px	40px	600	1.08
H2	48px	32px	600	1.12
H3	32px	26px	600	1.20
H4	24px	20px	600	1.30
Lead	18px	17px	400	1.60
Body	16px	16px	400	1.60
Small	14px	14px	400	1.50
Eyebrow	12px	12px	600	1.50
Button	14px	14px	600	1.40

H1–H4 and hero headings use Cormorant Garamond on public pages. All other styles use Manrope.
3.3 Portal typography
Style	Desktop	Mobile	Weight
H1	32px	28px	700
H2	24px	22px	700
H3	20px	18px	600
H4	18px	16px	600
Body	16px	16px	400
Table	14px	14px	400
Statistic	32px	32px	700
Label	14px	14px	600

All portal typography uses Manrope. Statistics use tabular numerals.
3.4 Typography rules
Use tight tracking for editorial headlines, uppercase eyebrows with .08em tracking, and normal tracking for functional text. Reader content must maintain a comfortable 65–75-character line length.

Bundle locally licensed font files. Use Georgia and system-ui as fallbacks. Do not require a runtime font CDN.

4. Iconography
4.1 Final icon direction
Selected library: Lucide Icons.

This is a new concrete design selection that implements the previously established rounded-outline icon direction.

Lucide suits NEXORA because its consistent geometric strokes feel precise and modern without introducing the visual noise of multicolored or illustrative icon sets.
Dashboard


Courses


Learning


Students


Materials


Progress


Messages


Profile


Search


Filter


Upload


Logout




4.2 Icon specifications
Property	Value
Style	Rounded outline
Stroke width	1.75px
Standard size	20px
Small size	16px
Decorative size	32–48px
Active dark navigation	Muted gold
Inactive navigation	Theme muted text
Destructive icons	Semantic error
Touch target	Minimum 44×44px

Use text labels alongside important actions. Do not mix solid, duotone, emoji and outline icon families.

5. Imagery and visual assets
5.1 Final imagery direction
Use cinematic sculptural renders, architectural imagery and abstract educational objects.

Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.










Knowledge sculpture
Signature brand artwork.










Architectural imagery
Editorial storytelling.










Course artwork
Subject-specific educational symbolism.










Material imagery
Consistent futuristic material language.

5.2 Image treatment
Property	Mandatory direction
Lighting	Warm directional key light
Shadows	Deep and soft-edged
Saturation	Low to moderate
Materials	Glass, stone, bronze, brushed dark metal
Camera angle	Front three-quarter perspective
Composition	Isolated subject, deliberate negative space
Thumbnail ratio	16:9
Editorial image ratio	4:5
Homepage sculpture ratio	4:3 desktop, 1:1 mobile
Embedded text	Prohibited
Color grading	Warm neutral
Image borders	1px decorative border where applicable

5.3 Reusable asset inventory
Asset ID	Visual asset	Usage
AS-01	Interactive Knowledge Sculpture	Homepage hero
AS-02	Static Knowledge Sculpture poster	Hero fallback
AS-03	Architectural educational sculpture	Home introduction, About purpose
AS-04	Cropped Knowledge Sculpture render	Cinematic statement, student authentication
AS-05	Subject-specific cinematic thumbnails	Course cards and details
AS-06	Geometric N monogram	Logo, admin authentication
AS-07	Concentric rings and architectural rules	CTA sections, decorative backgrounds
AS-08	Branded course placeholder	Missing course images

Reuse these assets rather than commissioning a separate illustration for every screen.

6. Logo direction
The supplied documents contain a preliminary logo direction but no finalized logo asset. Therefore, retain the following logo concept.



Conceptual direction only — not final logo artwork.The mark should combine an architectural geometric N with a widely spaced uppercase wordmark. The geometry may subtly suggest a folded page or ascending structure.
Property	Specification
Wordmark	Uppercase NEXORA
Letter spacing	.16em
Monogram	Angular geometric N
Minimum mark size	24px
Clear space	25% of mark height
Primary version	Charcoal on ivory
Dark version	Ivory or muted gold
Favicon	Monogram only
Sidebar logo	Monogram + wordmark

Avoid graduation caps, shields, generic book icons, mascots and complex gradients inside the logo.

7. Layout blueprint
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px

Maximum public container width: 1440px, including gutters.
Desktop — 12-column editorial gridPortal — fixed-width navigation and flexible workspace
7.2 Spacing system
Use only the following spacing values:

0, 4, 8, 12, 16, 20, 24, 32, 40, 48, 56, 64, 72, 80, 96, 120, 140px
Element	Spacing
Public desktop section	120px vertical
Public tablet section	80px vertical
Public mobile section	64px vertical
Portal sections	32px
Portal mobile sections	24px
Desktop card padding	24px
Mobile card padding	20px
Form field gap	20px
Form section gap	24px
Label-to-input gap	8px

7.3 Shape system

4px
Small

8px
Controls

12px
Cards

20px
Panels

Pill shapes are reserved for avatars, badges and progress indicators. Do not make every button fully rounded.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)

Portal panels use tonal contrast and borders rather than heavy elevation.

8. Motion personality
8.1 Final motion direction
Cinematic on discovery pages. Minimal on functional pages.

Motion should communicate craftsmanship, responsiveness and continuity. It must never make learning or administrative tasks slower.
Homepage

85%




About Us

60%




Course Catalog

40%




Course Details

35%




Student Portal

25%




Authentication

20%




Administrator Portal

15%




Learning Reader

10%




Relative creative motion intensity, not measured performance.
8.2 Exact animation specifications
Animation	Duration	Behavior
Homepage entrance	1200ms	Opacity and 24px upward movement
Heading reveal	600ms	Opacity and 16px upward movement
Section reveal	600ms	Once at 15% visibility
Stagger	60ms	Maximum total delay 240ms
Public page transition	300ms	Crossfade
Portal transition	150ms	Crossfade
Hover	250ms	Controlled elevation/color
Card lift	250ms	4px upward
Card tilt	250ms	Maximum ±4°
Image hover	250ms	Maximum scale 1.04
Button interaction	150ms	Color and optional scale 0.98
Modal entrance	250ms	Opacity and 8px movement
Statistic counter	800ms	Actual confirmed value
Progress bar	300ms	Actual confirmed percentage
Decorative floating	8 seconds	Maximum 8px vertical movement
Parallax	Scroll-dependent	Maximum 16px displacement

Entrance easing:
cubic-bezier(0.22, 1, 0.36, 1)


8.3 Cursor and magnetic behavior
Homepage sculpture responds to fine-pointer movement with a maximum orientation change of ±6°.

The decorative custom cursor is a 16px gold outline ring, restricted to the homepage sculpture area. The native cursor remains visible.

Magnetic buttons move their visual content by a maximum of 6px. Their actual interactive hit area remains stationary.

Magnetic interaction applies exclusively to selected public discovery CTAs.
8.4 Prohibited motion
Never apply decorative motion to PDF content, text readers, administrative tables, input fields, destructive controls or upload controls.

Do not implement scroll hijacking, forced scroll snapping, lengthy loading introductions, bouncing transitions, audio effects or unnecessary animated backgrounds.

Reduced-motion mode disables decorative floating, parallax, tilt, custom cursor, magnetic movement, animated counters and smooth scrolling. Persistent decorative motion also requires a Pause Effects control.

9. Signature 3D blueprint
9.1 Knowledge Sculpture






















11














The sculpture must symbolize expanding knowledge. It is a decorative brand experience, not a navigation mechanism.
9.2 Exact scene composition
Scene arrangement schematic, not a production 3D render.
Scene property	Exact direction
Main object	One open sculptural book
Supporting objects	Two orbital glass/metal rings and one floating prism
Main material	Brushed charcoal metal
Secondary material	Translucent optical glass
Edge treatment	Muted gold metallic trim
Lighting	Warm upper-left key light, soft fill and rim
Camera	Fixed perspective, 40° field of view
Composition	Front three-quarter perspective
Background	Charcoal radial studio lighting
Float	8px, 8-second cycle
Ambient rotation	±3°
Pointer rotation	±6°
Camera controls	None
Live scene count	One

9.3 Fallback and performance
Use the full scene on capable desktops. Simplify materials and render resolution on weaker laptops. Tablets and mobile devices use the static sculpture poster by default.

Fallback sequence:

Full interactive scene → simplified scene → static cinematic poster → branded CSS placeholder.

Proposed performance limits inherited from the design system are one canvas, a 1.5 maximum device pixel ratio, a hero asset of no more than 2MB, poster of no more than 250KB, thumbnails of no more than 150KB and a minimum target of 30fps before downgrading the scene.

The hero headline, navigation and CTAs must never depend on successful 3D rendering.

10. Reusable structural patterns
These component patterns are mandatory throughout the 21 screens.
10.1 Public navbar — NAV-01

Desktop layout: three aligned regions. Logo on the left, four navigation links in the center, authentication actions on the right.
Property	Specification
Height	72px desktop, 64px mobile
Position	Sticky top
Background	Warm ivory
Border	1px sand bottom border
Logo width	Approximately 136px
Link gap	32px
Active state	Thin bronze underline
Hover	Underline transition, 250ms
Guest actions	Login and Get Started
Authenticated action	Role-appropriate dashboard access

Mobile uses the logo on the left and a 44px menu control on the right. The menu expands below the header with vertically stacked links and authentication actions.

There is no mega menu, notification bell, language switcher or theme toggle.
10.2 Public footer — FTR-01
NEXORA
The art of learning.

An organized space to discover and pursue knowledge.

Explore

Home

About

Courses

Contact

Access

Student Login

Administrator Login



© NEXORA
Use a 12-column desktop grid divided into 6/3/3 columns.

The brand block contains the logo and a short description. The second block contains public navigation. The third contains approved account access links.

Padding: 48px top, 32px bottom. Use 24px gaps.

Mobile stacks the brand, Explore links, Access links and copyright in that order.

No newsletter signup, social links, fabricated contact details or additional legal pages.

The administrator login link remains subject to approval of its proposed placement.
10.3 Authentication shell — AUTH-01
Desktop:
- Minimal 72px header with logo and Back to Home.
- Main area split into equal 6-column artwork and form regions.
- Left artwork panel uses charcoal and the reused sculpture.
- Right form panel uses warm ivory.
- Form maximum width: 480px.
- Minimal copyright footer.
Mobile retains the header, a compact 180px artwork panel, form and copyright footer. Artwork must not push the form unnecessarily far down the screen.

Administrator authentication uses the separate centered dark pattern AUTH-02, with no large artwork panel.
10.4 Student portal shell — SHELL-S

Structural shell wireframe. Cards are schematic and do not establish additional metrics.Sidebar width: 248px. Background: #222220. Main workspace: #191917.

Navigation order is Dashboard, My Courses, Profile, with Log Out anchored at the bottom.

Each navigation row is 48px high, with a 20px icon and 12px gap. The active item has a low-opacity gold surface, gold text and a 2px left accent.

The topbar is 64px high. Page context sits left; student identity and profile access sit right.

Workspace padding: 32px desktop, 24px tablet and 20px mobile.

Below 1024px, replace the persistent sidebar with a modal navigation drawer. Do not add bottom navigation.
10.5 Administrator portal shell — SHELL-A
Use the same dimensions as SHELL-S with the following navigation order:
NEXORA
ADMINISTRATION
Overview

Courses

Students

Enrollments

Messages


Log Out


The topbar displays page context and administrator identity. No role switcher or unapproved administrator profile functionality.

Child course-management screens retain Courses as the selected navigation item. Edit Student retains Students as selected.

11. Reusable hero patterns
HERO-01 — Homepage cinematic hero
A full-viewport editorial composition, not a centered marketing headline over a stock photograph.

Left region: ivory, eyebrow, architectural rule, three-line serif headline, supporting text and two CTAs.

Right region: charcoal studio scene containing the sculpture.

The split is 6/6 columns. Minimum height is calc(100svh - 72px) on desktop.

The headline is:
Knowledge takes new form.

Use italic styling only for the final phrase. The heading remains real text, never baked into the artwork.

Mobile places the text and CTAs first, followed by the square sculpture poster. Hero height becomes content-driven.
HERO-02 — Editorial inner-page hero
Used by About Us.

A 7/5-column layout with the title and introductory text on the left and a vertical cinematic artwork crop on the right. Use a 64px desktop H1, 18px lead, 24px text gap and 4:5 artwork.

No CTA unless the sitemap explicitly requires one.
HERO-03 — Utility inner-page header
Used by Course Catalog and Contact Us.

Use an ivory background, left-aligned 64px H1, one introductory paragraph and a small architectural ring motif occupying the rightmost three columns.

Content padding: 64px top and 48px bottom. Mobile hides excess decorative geometry.
HERO-04 — Course details hero
Use a 7/5 split. Course information occupies seven columns; 16:9 artwork occupies five.

Content order: category eyebrow, course title, short description, instructor and duration. Enrollment controls belong to the following enrollment panel.
HERO-05 — Portal page header
No cinematic hero artwork.

Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.

Mobile stacks the action below the heading.

12. Reusable card patterns










COMPUTER SCIENCE
Introduction to Programming
Explore foundational programming concepts.
Duration
View Course



CARD-01 · Public course card










COMPUTER SCIENCE
Database Management
Instructor · DurationProgress

64%



Continue Learning



CARD-02 · Enrolled course card

Total Courses

—

CARD-03 · Statistic card
Learning material
PDF document


CARD-04 · Material item


All content in the card previews is illustrative.
Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block

Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.

Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

13. CTA and form patterns
13.1 Button system
Light themeExplore Courses

Learn More

View Course



Dark themeContinue Learning

View Details

Manage Materials




Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress

Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.

Destructive confirmation buttons use #A52F35 with white text.
13.2 Marketing CTA section — CTA-01
Use a full-width soft sand or ivory section with centered content, a large serif H2, one supporting paragraph and two horizontally aligned CTAs.

Text width: maximum 680px. Place thin concentric rings behind the right edge of the composition and a restrained gold radial glow.

Mobile stacks both buttons.
13.3 Form pattern — FORM-01
Personal Information
Full name
Full name


Email address
student@example.com


Save Changes



Maximum width: 760px for edit forms. Form labels always remain visible.

Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.

Use one column on mobile. Desktop may use two columns for directly related short fields.

Submit actions align right in administrative forms and occupy the full form width in authentication screens.
13.4 Table pattern — TABLE-01
Graphite surface, 12px radius, fine outer border.
Property	Value
Table header height	48px
Minimum row height	56px
Cell padding	12–16px
Text size	14px
Header background	#222220
Row background	#292927
Divider	#3C3C37
Hover	Subtle alternate surface
Actions	Rightmost column, labeled

No zebra striping, excessive badges or moving rows.

On mobile, tables scroll within their own labeled container, never creating horizontal overflow across the page.
13.5 Modal pattern — MODAL-01
Use a centered 480px dialog for confirmations and a 640px dialog for message details.

The anatomy is title, context, explanation, conditional feedback and action row.

Radius 12px, padding 24px, maximum height 90dvh, charcoal scrim at 60% opacity.

Cancel appears before the destructive confirmation. Focus defaults to Cancel for destructive operations.

14. Page inventory
The following screen identifiers and routes preserve the supplied sitemap. Routes remain implementation recommendations.
ID	Page	Route
PG-01	Home	/
PG-02	About Us	/about
PG-03	Course Catalog	/courses
PG-04	Course Details	/courses/:id
PG-05	Contact Us	/contact
PG-06	Student Login	/login
PG-07	Student Registration	/register
PG-08	Administrator Login	/admin/login
PG-09	Student Dashboard	/student/dashboard
PG-10	My Courses	/student/courses
PG-11	Course Learning	/student/courses/:id/learn
PG-12	Student Profile	/student/profile
PG-13	Admin Dashboard	/admin/dashboard
PG-14	Course Management	/admin/courses
PG-15	Add Course	/admin/courses/new
PG-16	Edit Course	/admin/courses/:id/edit
PG-17	Learning Material Management	/admin/courses/:id/materials
PG-18	Student Management	/admin/students
PG-19	Edit Student	/admin/students/:id/edit
PG-20	Enrollment Monitoring	/admin/enrollments
PG-21	Contact Messages	/admin/messages

Every numbered section in the following blueprint corresponds to an existing sitemap section. Conditional feedback and modals are states or overlays, not additional pages.

15. Public website — detailed page blueprints
PG-01 — HOME
Theme: Warm ivory with charcoal cinematic sections.
Motion: 85%.
Live 3D: Enabled exclusively in the hero.
Homepage vertical composition — eight sections in sitemap order.
Section-by-section implementation
#	Section	Exact composition and behavior
1	Navbar	NAV-01. Ivory sticky header. Home selected.
2	Cinematic Hero	HERO-01. 6/6 editorial text and interactive sculpture. Primary Explore Courses, secondary About NEXORA. Full cinematic entrance.
3	Platform Introduction	Ivory. 5-column architectural image left, 1-column breathing space, 6-column text right. Eyebrow “THE ACADEMY”, H2 “Learning, refined.”, platform-purpose paragraph. Scroll reveal.
4	Course Discovery	Ivory. Left H2 “Discover your next course.” and right Explore All Courses link. Three CARD-01 course cards on desktop; two tablet; one mobile. View Course per card.
5	Learning Experience	Soft sand. Centered H2 followed by five horizontally arranged steps connected by fine rules.
6	Cinematic Statement	Charcoal. 7-column statement left and 5-column reused sculpture right. H2 “Knowledge opens new perspectives.” Gold architectural rule and restrained parallax.
7	Final CTA	CTA-01. Ivory. H2 “Begin your learning journey.” Primary Create Student Account, secondary Explore Courses. Magnetic primary visual.
8	Footer	FTR-01. Charcoal, brand and access links.

Learning Experience composition
Your learning experience

Each step uses one 32px outline icon, a short title and explanatory text. Use BookOpen, CircleCheck, Files, ChartNoAxesColumn and ArrowRight respectively.

On mobile, replace the horizontal sequence with a vertical sequence, retaining its exact order.

Do not add testimonials, achievement claims, pricing, institutional statistics, instructor profiles or newsletter sections.

PG-02 — ABOUT US
Theme: Ivory, with a charcoal Experience section.
Motion: 60%.
Live 3D: None.
#	Section	Exact composition and behavior
1	Navbar	NAV-01. About selected.
2	About Hero	HERO-02. Left eyebrow “OUR IDENTITY”, H1 “About NEXORA”, introduction. Right architectural sculpture, 4:5 crop.
3	Our Purpose	Image left, text right in 5/7 composition. H2 “Our purpose”, educational objectives in short paragraphs.
4	Our Learning Philosophy	Soft sand. H2 left, four philosophy blocks arranged in 2×2 grid right. CARD-06 with outline icons and architectural dividers.
5	The NEXORA Experience	Charcoal. H2 and four approved experience items left; static Knowledge Sculpture render right.
6	Institutional Context	Ivory. Restrained text block, maximum width 760px, aligned left. Only approved institution content.
7	Final CTA	CTA-01. H2 “Discover what you can learn.” Explore Courses primary, Get Started secondary.
8	Footer	FTR-01.

The philosophy block order is Accessible Learning, Organized Content, Independent Progress and Course Discovery.

The Experience block order is Enrollment, PDF and Text Resources, Personal Dashboard and Progress Tracking.

Institution information remains pending. Stitch should retain the section in the design but must not fabricate a university name, history, accreditation or institutional achievements.

Motion consists of heading reveals, one-time section entrances and maximum 16px parallax on artwork.

PG-03 — COURSE CATALOG
Theme: Ivory.
Motion: 40%.
Live 3D: None.
NEXORA / COURSESExplore Courses
Discover your next learning opportunity.
Search courses


Category




Matching courses
Clear Filters











Programming
View Course












Database Systems
View Course












Design Principles
View Course




Catalog composition with illustrative course subjects.#	Section	Exact composition and behavior
1	Navbar	NAV-01. Courses selected.
2	Catalog Header	HERO-03. H1 “Explore Courses”, one supporting paragraph, architectural motif right.
3	Search and Filter Controls	Search field occupies seven columns, category dropdown three, Clear Filters two. Matching count below, left-aligned.
4	Course Grid	CARD-01. Four columns large desktop, three laptop, two tablet, one mobile. Full metadata and View Course CTA.
5	Catalog Feedback	Replaces the grid when loading, empty, unmatched or failed. Centered icon, H3, explanation and permitted CTA.
6	Footer	FTR-01.

Search and category controls stay above the results. No separate filter sidebar, price controls, course ratings, sorting options or unapproved category chips.

Mobile stacks search, category and Clear Filters in that order.

PG-04 — COURSE DETAILS
Theme: Ivory.
Motion: 35%.
Live 3D: None.
#	Section	Exact composition and behavior
1	Navbar	NAV-01. Courses selected.
2	Back Navigation	Left-aligned arrow-left icon and Back to Courses text link. 24px top spacing.
3	Course Hero	HERO-04. Category, H1, short description, instructor and duration left; cinematic artwork right.
4	Course Information and Enrollment	Full-width sand panel, 12px radius. Metadata and enrollment explanation occupy eight columns; state-appropriate CTA occupies four.
5	Course Overview	Ivory, left-aligned editorial reading column, maximum 800px. H2 followed by full description and available educational information.
6	Learning Materials Overview	Two equal document-information blocks: PDF and Text. Document icons, authorized availability information only.
7	Enrollment Feedback	Inline feedback below affected enrollment controls. Loading, confirmed success, failure and restricted states.
8	Footer	FTR-01.

Enrollment CTA state contract
Visitor

Login to Enroll


When public course access is allowed.

Eligible student

Enroll Now


Instant enrollment, no payment.

Enrolled student

Continue Learning


Only when eligible under the approved rules.

Administrator

Not applicable
No student enrollment controls.

No pricing, ratings, related courses, reviews, previews of protected materials or payment interfaces.

PG-05 — CONTACT US
Theme: Ivory.
Motion: Low.
Live 3D: None.
#	Section	Exact composition and behavior
1	Navbar	NAV-01. Contact selected.
2	Contact Hero	HERO-03. H1 “Contact NEXORA”, concise introduction and fine gold rings.
3	Contact Information	Left five columns. Approved institution name and contact details, separated by fine horizontal rules.
4	Contact Form	Right seven columns. Surface panel with 24px padding. Full name, email, subject and message in that order, subject to field approval.
5	Submission Feedback	Inside the form below Send Message. Sending, success, validation failure and safe retry.
6	Footer	FTR-01.

The Send Message button is full-width within the form.

Message textarea height: 160px minimum. Full name and email may share a desktop row. Subject and message occupy the full width.

Mobile stacks contact information above the form.

Do not include a map, fabricated telephone number, social links, support chatbot or FAQ section.

16. Authentication — detailed page blueprints
Authentication screens share the same brand identity but remove unnecessary discovery elements. No full public navigation, course links or decorative cursor interactions.
PG-06 — STUDENT LOGIN
Theme: Ivory form, charcoal artwork.
Pattern: AUTH-01.
Motion: 20%.

#	Section	Exact composition and behavior
1	Authentication Header	Logo left, Back to Home right. Ivory background.
2	Cinematic Artwork Panel	Left half. Static sculpture centered on charcoal. Brand statement below artwork.
3	Login Form	Right half, vertically centered, maximum width 480px. H1 Welcome Back, supporting line, email, password, full-width Log In button.
4	Authentication Feedback	Below submit action and within affected fields. Actual authenticating, invalid credentials, restricted account or connection error.
5	Registration Navigation	Centered line beneath form: “Don't have an account?” followed by Create an Account.
6	Minimal Footer	Centered NEXORA copyright, no additional navigation.

Artwork enters with a gentle opacity transition. Form content must be immediately usable.

No password recovery, social login, remember-me feature or unrelated onboarding controls.

PG-07 — STUDENT REGISTRATION
Theme: Ivory form, charcoal artwork.
Pattern: AUTH-01.
Motion: 20%.
#	Section	Exact composition and behavior
1	Authentication Header	Same as PG-06.
2	Cinematic Artwork Panel	Same sculpture crop, with the statement “Begin your learning journey.”
3	Registration Form	H1 Create Your Account. Full name, email address and password in a single-column form. Approved password requirements appear beneath password.
4	Registration Feedback	Field validation, actual pending state, confirmed success or failure.
5	Login Navigation	Centered line “Already have an account?” with Log In link.
6	Minimal Footer	Shared copyright footer.

The Create Account button is full-width and charcoal.

Do not add confirm-password fields, email verification, social authentication, profile questionnaires or interest-selection steps.

The destination after successful registration follows the approved authentication policy; Stitch must not invent automatic login or an onboarding route.

PG-08 — ADMINISTRATOR LOGIN
Theme: Dark charcoal.
Pattern: AUTH-02.
Motion: Minimal.
NEXORA

Back to Home
ADMINISTRATOR PORTALAdministrator Access
Authorized personnel only.
Account identifier

Password

Access Dashboard



© NEXORA
#	Section	Exact composition and behavior
1	Authentication Header	Charcoal, logo left, Administrator Portal label and Back to Home.
2	Administrative Login Heading	Centered monogram, restrained security icon, Manrope H1 Administrator Access, authorized-personnel notice.
3	Administrator Login Form	Single graphite panel, 480px maximum width. Approved account identifier and password. Full-width gold Access Dashboard button.
4	Authentication Feedback	Inline validation and actual authentication errors.
5	Minimal Footer	Muted copyright notice.

Use a subtle radial graphite background. No large sculpture, public administrator registration, role selection or account creation controls.

17. Student portal — detailed page blueprints
All four student screens use SHELL-S and dark theme tokens.

Public typography, magnetic controls and dimensional hover effects are not carried into the student workspace.
PG-09 — STUDENT DASHBOARD
Theme: Premium dark.
Motion: 25%.

#	Section	Exact composition and behavior
1	Student Sidebar	SHELL-S. Dashboard selected.
2	Topbar	Dashboard title left, student identity and profile access right.
3	Welcome Section	Full-width graphite panel, 20px radius. Greeting and supporting text left, subtle concentric gold geometry right. Explore Courses CTA below text.
4	Learning Overview	Two equal summary cards for confirmed enrolled count and approved personal progress summary. Actual counter/progress animation only.
5	Continue Learning	H2, then horizontal enrolled-course cards. Thumbnail left, title/progress center, Continue Learning right.
6	My Enrolled Courses Preview	H2 left, View My Courses right. Up to three preview cards using confirmed enrollment records.
7	Empty or Error State	Replace affected sections with permitted Explore Courses or Retry actions.

Welcome panel height is content-driven, with approximately 32px internal padding.

On mobile, the overview cards stack, horizontal course cards become vertical and the welcome illustration remains secondary to the greeting and CTA.

No invented learning streaks, achievement badges, recommended courses, charts or leaderboards.

PG-10 — MY COURSES
Theme: Dark.
Motion: Subtle progress updates.
My Courses
Manage your enrolled courses.
Explore Courses












Course title
Instructor · DurationProgress
64%



Continue Learning

Unenroll













Course title
Instructor · DurationProgress
25%



Continue Learning

Unenroll





Illustrative enrolled-card appearance. Progress values are mock design data.#	Section	Exact composition and behavior
1	Student Sidebar	SHELL-S. My Courses selected.
2	Topbar	My Courses and profile access.
3	Page Header	HERO-05. My Courses title, supporting text, gold Explore Courses action right.
4	Enrolled Courses Grid	CARD-02. Three columns at large desktop, two at laptop/tablet, one mobile. Full metadata and confirmed progress.
5	Empty or Error State	Centered BookOpen icon, clear explanatory copy and Explore Courses or Retry.
6	Unenrollment Modal	MODAL-01. Selected course title, confirmed consequences, Cancel and Confirm Unenrollment.

Unenroll appears as a secondary red text action below Continue Learning. It must never compete visually with the main learning action.

Unenrollment consequences must come from the approved business rules. Do not invent whether progress is permanently deleted or retained.

PG-11 — COURSE LEARNING
Theme: Dark navigation with a quiet ivory reader.
Motion: 10%.
Live 3D: None.

#	Section	Exact composition and behavior
1	Student Sidebar	SHELL-S. My Courses selected.
2	Topbar	Course Learning title and Back to My Courses action.
3	Course Learning Header	Course title, instructor and confirmed progress. Full-width 8px gold progress bar with numeric label. Completed-unit count only when defined.
4	Learning Material Navigation	Left secondary panel, 260px preferred width. CARD-04 material rows with PDF/Text icons, selected state and approved completion status.
5	Learning Content Reader	Right flexible region. Ivory reading surface, 12px radius, 32px padding, selected material title and authorized content.
6	Completion Controls	Directly below reader. Current status left, Mark as Complete primary action right, Continue Learning where applicable.
7	Learning Feedback	Affected region shows loading, missing materials, unsupported content, restricted access or failed completion update.

Reader specifications
The reader is the quietest screen in NEXORA.

Text content uses Manrope at 16–18px, line height 1.7 and a maximum line measure of 75 characters.

PDF content uses the authorized viewing or downloading method once that requirement is confirmed. Stitch must not decide the PDF-access policy.

At 1024–1279px, the secondary material panel reduces to 220px. Below 1024px it stacks above the reader. Main portal navigation becomes a drawer.

No decorative gradients, animated background, custom cursor, lesson video player, quiz tabs or invented curriculum hierarchy.

Completion controls must correspond to the approved learning unit. The design does not assume that a PDF, text material, lesson or entire course is necessarily the completion unit.

PG-12 — STUDENT PROFILE
Theme: Dark.
Motion: Functional micro-interactions only.
#	Section	Exact composition and behavior
1	Student Sidebar	SHELL-S. Profile selected.
2	Topbar	Profile title.
3	Profile Header	H1 My Profile with 72px initial-based avatar and student display name. Left aligned.
4	Personal Information Form	Graphite FORM-01 panel, maximum 760px. Full name and email displayed. Editable state follows approved field rules. Save Changes aligned right.
5	Profile Feedback	Inline saving, confirmed success, validation errors and safe retry.

Avatar uses a graphite circle with gold initials.

No profile-image upload, biography, password-changing functionality, preferences or notification settings.

18. Administrator portal — detailed page blueprints
All nine administrator screens use SHELL-A and the functional dark theme.

The administration area must look like a professional institutional workspace, not a marketing dashboard. Use clear data presentation, stable controls and consistent form alignment.
PG-13 — ADMIN DASHBOARD
Theme: Functional dark.
Motion: 15%.

#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Overview selected.
2	Topbar	Administration and administrator identity.
3	Dashboard Welcome	H1 Platform Overview, administrator greeting, subtle static geometric rules in right background.
4	Overview Statistics	CARD-03. Five proposed metrics arranged as three cards on the first row, two on the second.
5	Quick Management Actions	CARD-05. Add Course, Manage Courses, Manage Students, View Enrollments and View Messages.
6	Statistics Feedback	Individual card skeletons, unavailable indicators or actual zero values. Retry within affected region.

Add Course is the only filled gold quick-action card. Other quick actions use graphite surfaces with gold outline icons.

All five proposed metrics remain subject to approval. Unavailable values display an em dash and appropriate status text, never fabricated zeroes.

No revenue statistics, activity feeds, traffic charts, performance rankings or reporting modules.

PG-14 — COURSE MANAGEMENT
Theme: Dark.
Motion: Minimal.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Courses selected.
2	Topbar	Course Management title.
3	Page Header	HERO-05. Manage Courses, supporting text, Add Course primary CTA right.
4	Course Management Table	TABLE-01. Thumbnail, title, category, instructor, duration and actions.
5	Table Feedback	Loading skeletons, no courses with Add Course, failed retrieval with Retry.
6	Delete Course Modal	MODAL-01. Course title, permanent deletion warning, eligibility explanation, Cancel and Confirm Delete.

Manage Courses

Add Course



Course	Category	Actions
Course title	Category	Edit · Manage Materials

Delete
Course title	Category	Edit · Manage Materials

Delete


Compact table illustration. The actual desktop table retains all six approved columns.Thumbnail size: 64×36px. Course titles wrap to a maximum necessary number of lines.

Actions appear in the order Edit, Manage Materials, Delete. Use visible labeled links, not an unexplained ellipsis menu.

The server must confirm deletion eligibility. When blocked, the dialog explains the enrollment restriction and does not offer an executable Confirm Delete action.

Do not add course search, category filters, bulk selection or export controls to this page because they are not included in its supplied section inventory.

PG-15 — ADD COURSE
Theme: Dark.
Motion: Functional only.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Courses selected.
2	Topbar	Add Course title.
3	Page Header	H1 Create New Course with Back to Course Management link.
4	Basic Course Information	Graphite FORM-01. Course title full width, description full width, category full width, instructor and duration in a two-column row.
5	Course Thumbnail	Separate graphite panel directly below basic information. Approved selection control and 16:9 preview.
6	Form Actions	Validation summary, Cancel and gold Create Course aligned right.
7	Creation Feedback	Actual saving, success or failure. Manage Learning Materials CTA only after confirmed creation.

The combined form width is 760px, left-aligned in the workspace. Do not stretch text inputs across the entire desktop viewport.

Description textarea minimum height: 160px.

Thumbnail preview width: 320px desktop, 100% of available space on mobile up to that maximum.

Do not invent a thumbnail upload mechanism, category creation feature, difficulty selector, pricing field, publication workflow or instructor account selector.

PG-16 — EDIT COURSE
Theme: Dark.
Motion: Functional only.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Courses selected.
2	Topbar	Edit Course title.
3	Page Header	H1 Edit Course, existing course title in muted text, Back to Course Management link.
4	Course Information Form	Same field order and dimensions as PG-15, populated with authoritative values.
5	Course Thumbnail	Existing 16:9 preview and approved replacement control.
6	Form Actions	Cancel and Save Changes, aligned right.
7	Learning Materials Access	Graphite utility panel. BookOpen icon left, explanation center, Manage Learning Materials CTA right.
8	Update Feedback	Saving, confirmed success, validation errors, not-found state or failure.

The Add and Edit Course screens must reuse the same form structure. Only the heading, existing values, action wording and sitemap-specific materials access differ.

No destructive delete control on this screen. Course deletion remains within Course Management.

PG-17 — LEARNING MATERIAL MANAGEMENT
Theme: Dark.
Motion: Minimal.
Live 3D: None.
Back to Course ManagementManage Learning Materials
Associated course titleExisting Learning Materials
Material information
PDF
View Material


Material information
Text
Edit Text



PDF Upload
Choose PDF file
PDF documents
Upload PDF



Text Material
Enter learning content...
Save Text Material




#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Courses selected.
2	Topbar	Learning Materials title.
3	Page Header	Manage Learning Materials, associated course title, Back to Course Management.
4	Existing Materials	Full-width graphite panel. Stable document rows with type icon, available material information, View Material and applicable Edit Text.
5	PDF Upload	Graphite panel. Native file selection, selected filename, approved requirements, progress feedback and Upload PDF action.
6	Text Material	Graphite panel. Material title only if approved, labeled text editor, Save Text Material action.
7	Material Feedback	Inline state within relevant panel: empty, uploading, successful upload, invalid PDF, interrupted upload or failed text update.

The text editor uses a standard accessible multiline input with a minimum height of 240px. Do not add an unapproved rich-text toolbar.

The PDF selection area uses a clear upload icon and outlined file-selection control. Drag and drop is not required for this blueprint.

Do not display an invented maximum file size.

No module hierarchy, individual material deletion, video uploads, assignments or quizzes.

PG-18 — STUDENT MANAGEMENT
Theme: Dark.
Motion: Minimal.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Students selected.
2	Topbar	Student Management title.
3	Page Header	H1 Manage Students with short supporting text. No create-student button.
4	Student Search	Search input left, maximum width 480px, Clear Search text action adjacent. Search only approved fields.
5	Student Records Table	TABLE-01. Full name with initial avatar, email address, account status and Edit Student.
6	Table Feedback	Loading, no student records, no matching students or failed retrieval. Clear Search/Retry where applicable.

Student avatar size: 32px, graphite fill, gold initials.

Account status uses a labeled semantic badge, never a colored dot alone.

No permanent deletion, bulk actions, student creation, account impersonation or export controls.

PG-19 — EDIT STUDENT
Theme: Dark.
Motion: Functional only.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Students selected.
2	Topbar	Edit Student title.
3	Page Header	H1 Edit Student, selected student name, Back to Student Management link.
4	Student Account Information	FORM-01 graphite panel. Initial avatar, full name, email and actual account status. Only approved fields editable.
5	Form Actions	Cancel and gold Save Changes, right aligned.
6	Account Management	Separate graphite panel with restrained error-colored border. Current status, confirmed deactivation explanation and eligible Deactivate Account action.
7	Update Feedback	Saving, success, invalid input, missing student and failed update.
8	Deactivate Account Modal	MODAL-01. Student identity, confirmed consequences, Cancel, Confirm Deactivation.

Account Management

Display the current account status and the approved consequences of account deactivation.
Deactivate Account



The deactivation panel must be visually separated from routine information editing. Use a filled destructive button only in the confirmation dialog.

Do not invent account reactivation, permanent student deletion or password-reset controls.

PG-20 — ENROLLMENT MONITORING
Theme: Dark.
Motion: Confirmed counter only.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Enrollments selected.
2	Topbar	Enrollment Monitoring title.
3	Page Header	H1 Enrollment Monitoring and concise explanatory text.
4	Enrollment Overview	One CARD-03 statistic, maximum width 320px. Total enrollment count using approved counting rules.
5	Enrollment Records Table	TABLE-01. Student identity and associated course. Date and status columns only if approved.
6	Table Feedback	Loading rows, empty enrollment collection or retrieval failure with Retry.

The table is read-only. Do not display an Actions column.

No manual enrollment, enrollment approval, deletion, progress editing, export or additional analytics charts.

PG-21 — CONTACT MESSAGES
Theme: Dark.
Motion: Minimal.
#	Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Messages selected.
2	Topbar	Contact Messages title.
3	Page Header	H1 Contact Messages, explanatory text, approved unread count on the right if available.
4	Messages Table	TABLE-01. Sender name, sender email, subject where approved, message preview, read status and View Message.
5	Message Feedback	Loading, no messages, no unread messages and retrieval failure.
6	Message Details Modal	MODAL-01 wide variant, 640px. Sender information, subject, complete message, read status, Mark as Read and Close.

Contact Messages
Message
Status

Message subject
Message preview...
Unread


Message subject
Message preview...
Read

Message Details


Sender information
Message subject

Complete message content appears in this scrollable reading region.

Close

Mark as Read




Message table and conditional detail overlay pattern.Unread messages use a slightly stronger subject weight and a gold Unread label. Read messages use normal text weight and neutral status.

The View Message action opens the modal. Do not assume opening a message automatically marks it as read.

Mark as Read becomes unavailable after confirmed read status.

No reply composer, message deletion, email forwarding or automated email delivery.

19. Global interface states
Stitch must generate component variants for each operational state. They are not separate pages.
STATE-01 · Loading


Loading courses...

STATE-02 · EmptyNo courses yet
Explore available courses to begin learning.Explore Courses



STATE-03 · ErrorUnable to load
Something went wrong while retrieving information.Retry



STATE-04 · SuccessChanges saved
Your changes have been successfully saved.

STATE-05 · DisconnectedConnection unavailable
Check your connection before trying again.

STATE-06 · RestrictedAccess restricted
Permission is required to access this content.

STATE-07 · No resultsNo matching results
Adjust your search or filters.Clear Filters


STATE-08 · DisabledUnavailable

Explain why the action is unavailable when necessary.


State implementation rules
State	Mandatory behavior
Loading	Preserve existing layout dimensions
Pending operation	Show spinner and operation-specific label
Empty	Explain absence, offer permitted next action
No results	Clear Search or Clear Filters
Error	Explain failure without exposing internal details
Success	Appear only after confirmed persistence
Disconnected	Preserve safe inputs; never claim saved
Restricted	Do not expose protected data
Missing image	Use AS-08 branded placeholder
Missing material	Show material-unavailable message
Blocked deletion	Explain actual enrollment restriction
Invalid progress	Show unavailable, not fabricated percentage

All states must support both light and dark semantic color tokens.

20. Responsive blueprint
20.1 Required viewport targets

Component	Desktop	Tablet	Mobile
Public navbar	Horizontal	Collapsed menu	Collapsed menu
Homepage hero	6/6 split	Stacked editorial	Text then artwork
Editorial sections	Alternating split	Stacked	Stacked
Catalog grid	3–4 columns	2 columns	1 column
Portal sidebar	248px persistent	Drawer	Drawer
Student course grid	2–3 columns	2 columns	1 column
Statistics	Multi-column	2 columns	1 column
Authentication	Split screen	Stacked	Compact artwork and form
Forms	1–2 columns	1 column	1 column
Tables	Full width	Internal scroll	Internal scroll
Material navigation	Secondary sidebar	Above reader	Above reader
Modal	Centered	Centered	Width minus 32px
Live 3D	Adaptive interactive	Static poster	Static poster

20.2 Mobile-specific restrictions
At narrow widths, all essential actions remain accessible without horizontal page scrolling. Text and long titles wrap naturally.

Buttons must not become smaller than 44px touch targets. Hover-only behavior must not control essential functionality.

At 320px, force single-column content layouts, allow action groups to wrap and keep forms fully readable.

21. Accessibility specification
The design targets WCAG 2.2 AA, as proposed in the supplied design system. This is a design target, not a verified compliance certification.
Requirement	Mandatory implementation
Normal text contrast	At least 4.5:1
Large text contrast	At least 3:1
Meaningful control boundaries	At least 3:1
Focus ring	2px, 3px offset
Keyboard access	All essential controls
Touch targets	Minimum 44×44px
Text zoom	Support 200%
Heading structure	Logical semantic hierarchy
Labels	Persistent visible form labels
Errors	Text explanation and field association
Status	Text plus color/icon
Modals	Focus containment and restoration
Decorative images	Empty alternative text
Meaningful images	Descriptive alternative text
Decorative 3D	Hidden from assistive technology
Progress	Numeric and accessible value
Reduced motion	Fully supported
Reading content	Comfortable line length and spacing

The design must never use gold or low-contrast gray as a substitute for accessible primary text.

All decorative motion must remain optional. Learning material accessibility depends partly on the actual supplied PDF and text content.

22. Visual consistency and scope restrictions
22.1 Mandatory consistency
Every screen must use the same brand tokens, typography families, icon family, radius system, responsive breakpoints and operational-state language.

Public course cards and enrolled-course cards must clearly belong to the same product while preserving their different functional requirements.

Add Course and Edit Course reuse identical form layouts. Student Management, Course Management, Enrollment Monitoring and Contact Messages reuse the same table foundation.

Student and administrator portals reuse the same structural shell with role-appropriate navigation.
22.2 Explicitly prohibited additions
Stitch must not generate any interface, component or navigation entry for the following excluded functionality.
Quizzes and MCQs


Assignments


Examinations


Grading


Certificates


Video lessons


Live classes


Payments


Subscriptions


Checkout


Instructor portals


Reviews and ratings


Blogs


Notifications


Email delivery


Password recovery


Password changing


AI recommendations


Advanced analytics


Category management page


Public admin registration


Gamification




Do not add common template sections such as testimonials, pricing tables, partner logos, FAQ sections, newsletter subscriptions or fabricated success statistics.

23. Stitch master generation prompt
The following prompt should accompany the complete blueprint when generating the interfaces in Stitch.
You are the Lead UI/UX Designer for NEXORA, an institution-focused Online Course Management System.

Your task is to generate exactly 21 interface screens according to the supplied NEXORA Master Design Blueprint.

Treat the blueprint as the single source of truth for visual design. Do not reinterpret its aesthetic, redesign its layout patterns, substitute its color palette or introduce additional pages, sections or functionality.
BRAND
NEXORA represents “The Art of Learning.”

The visual direction is cinematic luxury, editorial architecture, intellectual minimalism and restrained futuristic design.

The public website should feel like a contemporary digital academy. The student portal should feel calm and focused. The administrator portal should feel structured and professionally efficient.
COLOR
Use the exact semantic color tokens from the blueprint.

Core brand colors:
- Warm Ivory: #F4EFE6
- Deep Charcoal: #191917
- Muted Gold: #BDA477
- Soft Sand: #DED5C6
- Graphite: #292927
- Antique Bronze: #8C7354
Use warm ivory as the dominant public background and charcoal as the dominant portal background.

Use charcoal primary buttons on light surfaces and muted gold primary buttons on dark surfaces.

Do not introduce indigo, violet, Bootstrap blue, neon colors or generic SaaS gradients.
TYPOGRAPHY
Use Cormorant Garamond for public editorial headings.

Use Manrope for body text, navigation, controls, forms, statistics, tables and all portal headings.

Homepage hero heading: 96px desktop, 52px mobile.

Public H1: 64px desktop, 40px mobile.

Portal H1: 32px desktop, 28px mobile.

Follow all remaining typography values in the blueprint.
ICONS AND IMAGERY
Use Lucide rounded-outline icons with 1.75px strokes.

Use cinematic educational sculpture artwork, translucent glass, bronze, stone and dark brushed metal.

Use consistent 16:9 course thumbnails.

Do not use generic student stock photographs, cartoons or colorful illustrations.

Use one signature Knowledge Sculpture composed of an open book, two orbital rings and a floating prism.

The only live 3D scene belongs to the homepage hero. Represent its intended appearance with a cinematic visual placeholder if live 3D generation is not supported.

Reuse static sculpture renders elsewhere.
STRUCTURE
Implement the exact reusable navbar, footer, hero, card, CTA, form, table, modal and portal-shell patterns defined in the blueprint.

Maintain a maximum public container width of 1440px.

Use the specified 12/8/4-column responsive grids.

Use a 248px portal sidebar and 64px portal topbar.

Use 8px control radius, 12px card radius and 20px feature-panel radius.

Do not use excessive rounded pills or heavy glassmorphism.
SCREEN INVENTORY
Generate the following screens in this exact order:

PG-01 Home
PG-02 About Us
PG-03 Course Catalog
PG-04 Course Details
PG-05 Contact Us
PG-06 Student Login
PG-07 Student Registration
PG-08 Administrator Login
PG-09 Student Dashboard
PG-10 My Courses
PG-11 Course Learning
PG-12 Student Profile
PG-13 Administrator Dashboard
PG-14 Course Management
PG-15 Add Course
PG-16 Edit Course
PG-17 Learning Material Management
PG-18 Student Management
PG-19 Edit Student
PG-20 Enrollment Monitoring
PG-21 Contact Messages

Follow the exact ordered section specifications for every screen.

Conditional feedback regions and confirmation dialogs are component variants or overlays, not additional screens.
MOTION
Use cinematic motion primarily on Home and About.

Use restrained public hover effects and functional portal micro-interactions.

Do not animate administrative tables, text-reading surfaces or sensitive operation controls.

Represent intended motion through annotations when actual motion cannot be generated.

Support reduced motion, static artwork fallbacks and mobile layouts.
BUSINESS RULES
Never invent unresolved functionality.

Use explicit design placeholders for pending institutional content or pending business-rule-dependent fields.

Never expose protected course materials publicly.

Never fabricate application statistics, enrollment records, institutional achievements or confirmed operation results.

Exclude quizzes, assignments, grading, certificates, payments, video lessons, instructor accounts, advanced analytics, email delivery and all other excluded functionality.
OUTPUT REQUIREMENTS
Generate one consistent visual system across all 21 screens.

Use 1440px desktop layouts and 375px mobile layouts as the primary design reference frames.

Include loading, empty, error, success, restricted, disconnected and disabled component variants.

Generate only the screens and sections specified in the blueprint.

Do not add creative alternatives, redesign the brand or make new visual decisions outside this specification.

If a requested visual effect is unsupported, preserve its defined composition and use the specified fallback. Annotate the limitation instead of replacing the design with a different creative direction.

The result must feel like NEXORA: intellectual, sophisticated, architectural, cinematic, accessible and professionally usable.





24. Recommended Stitch generation sequence
Generate the screens in five batches to reduce visual inconsistencies across the application.
1. Batch 1 — Visual foundation
   
   PG-01 Home, PG-03 Course Catalog, PG-06 Student Login, PG-09 Student Dashboard and PG-13 Admin Dashboard.
   Establish shared design tokens, public styling, authentication shell and both portal shells.
2. Batch 2 — Remaining public pages
   
   PG-02 About Us, PG-04 Course Details and PG-05 Contact Us.
   Reuse the public navbar, footer, typography and artwork.
3. Batch 3 — Authentication completion
   
   PG-07 Student Registration and PG-08 Administrator Login.
   Reuse authentication patterns without introducing new account workflows.
4. Batch 4 — Student workspace
   
   PG-10 My Courses, PG-11 Course Learning and PG-12 Student Profile.
   Preserve the established student portal shell.
5. Batch 5 — Administration workspace
   
   PG-14 through PG-21.
   Reuse the established administrator shell, tables, form panels and confirmation dialogs.

This sequence changes only the generation order, not the approved screen inventory or navigation hierarchy.

25. Design acceptance checklist
Use this checklist to review the generated interfaces before frontend implementation.
0/26
Design review checks completed

0%




Brand and visual identity
[ ] Exact NEXORA color palette applied
[ ] Cormorant Garamond and Manrope used correctly
[ ] Consistent Lucide outline icons
[ ] No generic blue or violet SaaS styling
[ ] Cinematic artwork follows the material direction

Layout and scope
[ ] All 21 screens generated
[ ] Every page follows its exact section order
[ ] No additional pages or sections
[ ] Public navbar and footer consistent
[ ] Student and administrator shells consistent
[ ] Forms, cards and tables reuse shared patterns

Motion and 3D
[ ] One live 3D scene intended for homepage only
[ ] Static sculpture fallback defined
[ ] No decorative motion in learning content or admin tables
[ ] Reduced-motion alternatives included

Responsive design and accessibility
[ ] Desktop and mobile layouts generated
[ ] No horizontal page overflow
[ ] Visible focus and accessible controls
[ ] Text contrast validated
[ ] Loading, empty and error states included
[ ] Status indicators do not rely solely on color

Functional scope
[ ] No quizzes or assignments
[ ] No payments or commercial marketplace features
[ ] No unapproved controls
[ ] No fabricated statistics or institutional content
[ ] Authorization-dependent states represented correctly
 Copy review results

26. Decisions, dependencies and limitations
26.1 Concrete design decisions made
The following decisions resolve creative choices that were not fully fixed in the source documents.
Decision	Final blueprint selection
Icon library	Lucide
Homepage headline	Knowledge takes new form.
Hero composition	Ivory/charcoal 6/6 architectural split
Sculpture geometry	Open book, two rings, one prism
Footer composition	Dark 6/3/3-column layout
Mobile portal navigation	Drawer, not bottom navigation
Learning reader	Ivory reading surface within dark portal
Student authentication	Charcoal artwork and ivory form
Admin authentication	Centered dark panel
Material editor	Accessible multiline text editor
Table mobile behavior	Internal horizontal scrolling
Reference design widths	1440px desktop, 375px mobile
Generation workflow	Five reusable design batches
Marketing headlines	Defined throughout this blueprint

These are prescriptive creative decisions for the design generator, not new business requirements.
26.2 Unresolved business requirements
The design generator must not resolve these by guessing.
Requirement	Blueprint treatment
Anonymous course browsing	Authorization-dependent state
Learning-unit structure	Data-driven completion controls
Progress calculation	Display confirmed values only
Continue Learning destination	Use approved selection rule
Unenrollment consequences	Approved confirmation copy required
Historical enrollment restrictions	Server-confirmed deletion eligibility
PDF viewing/downloading	Authorized reader variant
PDF upload limit	No invented limit
Editable student information	Approved fields only
Student deactivation consequences	Approved confirmation copy
Contact form fields	Proposed fields retained conditionally
Institution/contact information	Content pending
Dashboard metrics	Proposed metric cards
Enrollment table fields	Conditional columns
Material deletion	No active deletion control
Thumbnail supply method	Approved control required
Category rules	No separate category-management UI
Post-registration authentication	No assumed destination

26.3 Delivery limitations
The supplied design direction, design system and sitemap are marked as proposed or pending approval. This blueprint makes their creative recommendations concrete, but does not represent independent client approval.

The visual references and wireframes included here communicate design intent. They are not final production assets or exported Stitch screens.

The final logo, licensed fonts, production course artwork and actual interactive 3D model still need to be produced or sourced.

No application code, 3D engine, frontend framework or database technology has been selected or implemented in this blueprint. Actual browser accessibility, animation performance and responsive behavior have not yet been tested.

The two-day development timeline and zero commercial budget remain significant feasibility constraints. Prioritize functional screens, reusable components, accessibility and the required hero experience. Any incomplete approved visual effect must be recorded as a delivery exception rather than silently removed.

27. Final blueprint summary
Intellectual. Architectural. Cinematic.








Display typographyCormorant Garamond


Functional typographyManrope


IconographyLucide Outline


Signature experienceKnowledge Sculpture


Public designIvory Editorial


Portal designCharcoal Workspace




Validation item	Result
Sitemap screens covered	21/21
Public pages	5/5
Authentication pages	3/3
Student portal pages	4/4
Administrator portal pages	9/9
Additional pages	0
Additional business features	0
Live 3D locations	1
Reusable structural patterns	Defined
Responsive layouts	Defined
Motion behavior	Defined
Color and typography	Defined
Operational states	Defined
Stitch generation prompt	Included

Final design principle: Use 2D as the functional foundation, motion as the emotional layer and 3D as the signature brand experience.

Stitch must follow this blueprint consistently rather than treating every page as an independent creative exercise. The intended result is one cohesive NEXORA product across all 21 screens.

## 29. Motion Pattern Selection (Section 19a)

Source review: `docs/design.md` §8 (motion personality), `docs/sitemap.md` (21 screens).
`docs/appflow.md` was requested by Section 19a but is currently empty, so it contributed no
additional flow information. No new library is introduced — every selected pattern uses only
native CSS, Web Animations API, Intersection Observer and `requestAnimationFrame`, all already
allowed by `docs/architecture.md` §12.

Selection rule applied: at most one signature text effect and one signature scroll effect per
page. Micro-interactions are used only where they communicate success, error, selection or
progress. Functional pages keep the low motion intensities already defined in §8.1.

| Pattern | Type (text / micro-interaction / scroll) | Where used | Purpose | Library | Mobile behavior | Reduced-motion fallback |
|---|---|---|---|---|---|---|
| Mask Rise | text | PG-01 Home hero H1; PG-02 About page H2 (signature text effect on each page) | Cinematic editorial entrance; 16px rise from behind a clipping mask, 600ms | Native CSS + Intersection Observer (no new library) | Static visible heading; no mask or rise | Final text shown immediately, no transform or opacity animation |
| Number Count-up | text | PG-09 student dashboard and PG-13 admin dashboard, only when confirmed values exist | Functional feedback of approved progress/metrics; never a signature effect and never demo numbers | Native `requestAnimationFrame` + CSS | Final value rendered directly on small screens | Final value rendered immediately |
| Password Reveal | micro-interaction | PG-06 Student Login, PG-08 Administrator Login | State: credential visibility toggle | Native `<button>` + CSS | Same control, 44px target | Icon swaps instantly without transition |
| Error Shake | micro-interaction | PG-05 Contact, PG-06/PG-07/PG-08 authentication validation errors | State: rejected input; brief transform-only nudge, never hides the message | Native CSS keyframe | Single short nudge, no repeated shake | No movement; error text and border carry the state |
| Loading to Success | micro-interaction | PG-05 contact send, PG-12 profile save, PG-15/PG-16 course save, PG-17 material upload, PG-11 completion, PG-19 deactivation, PG-21 mark-as-read | State: pending → confirmed; button morphs spinner to check only after the server confirms | Native CSS | Same label-driven feedback, no size change | Static text: "Saving…" / "Saved" only when real state changes |
| Layered Parallax | scroll | PG-01 Home and PG-02 About architectural artwork, maximum 16px displacement (signature scroll effect on each page) | Depth without scroll hijacking; transform only | Native scroll listener + `requestAnimationFrame` | Disabled on coarse pointers and below 1024px; static artwork | Disabled; artwork remains static |
| One-time section reveal | scroll | PG-01–PG-05 public sections (baseline, not a signature effect) | Continuity between sections at 15% visibility, 600ms | Native Intersection Observer | Same one-time reveal, no stagger on small screens | All sections visible immediately |

### Rejected patterns (Section 19a menu)

- **Text — Typewriter, Scramble Decode, RGB Glitch, Letter Bounce, Wave, Letter Flip, Squiggle Underline, Zoom Punch, 3D Extrude, Split Halves, Strike & Replace, Rotating Word, Tracking Expand, Outline to Fill, Marker Highlight, Gradient Flow:** novelty effects that do not match the calm, editorial "Art of Learning" personality in §8. Several redraw or delay text, which risks readability and violates the rule that animation must never delay content.
- **Text — Word Stagger:** already covered by the approved 60ms/240ms stagger in §8.2; adopting it as a second text signature would overload Home and About.
- **Micro-interaction — Like Burst, Add to Cart, Star Rating, Bookmark Save, Copy Link, Tab Bar Slide, Segmented Control, Number Stepper, Long Press Menu, Swipe to Delete, Pull to Refresh, Checkbox Strike, Toggle Switch:** no matching feature or state exists in the approved scope. Adding them would invent UI or imply excluded commerce/social behavior.
- **Micro-interaction — Progress Ring:** the approved component is a labelled horizontal progress bar with numeric value (`docs/design-system.md` §5); a ring would be a second, less accessible representation.
- **Micro-interaction — Toast Drop:** inline `aria-live` feedback is the approved channel; a toast would duplicate it and can obscure content.
- **Micro-interaction — Accordion Expand:** no accordion is in the sitemap; material navigation is a flat list.
- **Scroll — Pinned Heading, 3D Card Zoom, Fixed 3D Model, Stacking Cards, Card Arc Carousel, Focus-frame Slider, Scroll-triggered Demo:** pinned/scroll-driven or 3D-heavy effects, prohibited by §8.4 and impractical on mobile.
- **Scroll — Sideways Text:** horizontal text motion conflicts with the 320px reflow requirement and harms readability.

No pattern is applied to the learning reader, administrative tables, input fields, destructive controls or upload controls, consistent with §8.4.

End of design-blueprint.md.