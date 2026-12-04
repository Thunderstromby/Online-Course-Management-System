===== PAGE: Home =====

BUILD-FROM-SCRATCH PROMPT — PG-01 Home
Proposed route: /. Generate only this page. No complete template was selected. Original UI with architectural references only. Lintel Architects: architectural composition, generous whitespace and restrained cinematic motion. Editorial Practice: fine borders, warm paper-like surfaces and metallic accents. Do not copy layouts, logos, content or artwork. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
All public footers are charcoal with ivory text; keep Administrator Login placement conditional on approval.

HERO-01 — Homepage cinematic hero
A full-viewport editorial composition, not a centered marketing headline over a stock photograph.
Left region: ivory, eyebrow, architectural rule, three-line serif headline, supporting text and two CTAs.
Right region: charcoal studio scene containing the sculpture.
The split is 6/6 columns. Minimum height is calc(100svh - 72px) on desktop.
The headline is:
Knowledge takes new form.
Use italic styling only for the final phrase. The heading remains real text, never baked into the artwork.
Mobile places the text and CTAs first, followed by the square sculpture poster. Hero height becomes content-driven.

13.2 Marketing CTA section — CTA-01
Use a full-width soft sand or ivory section with centered content, a large serif H2, one supporting paragraph and two horizontally aligned CTAs.
Text width: maximum 680px. Place thin concentric rings behind the right edge of the composition and a restrained gold radial glow.
Mobile stacks both buttons.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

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

Use a full-width desktop Learning Experience sequence in this exact order: Browse courses, Enroll instantly, Access PDF and text materials, Track learning progress, Continue learning. Hero eyebrow: NEXORA — The Art of Learning.

EXACT PAGE DESIGN BLUEPRINT
Theme: Warm ivory with charcoal cinematic sections.
Motion: 85%.
Live 3D: Enabled exclusively in the hero.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Navbar
   - NEXORA logo.
   - Home, About, Courses, Contact.
   - CTA: Login / Get Started.
   - Authenticated users receive role-appropriate portal access.
   - Motion: Navigation underline, subtle transitions.
2. Cinematic Hero
   - Eyebrow: NEXORA — The Art of Learning.
   - Large editorial headline.
   - Short introduction to the platform.
   - Primary CTA: Explore Courses.
   - Secondary CTA: About NEXORA.
   - 3D: Interactive Knowledge Sculpture featuring an open book, glass rings and metallic geometric forms.
   - Motion: Cinematic entrance, floating sculpture, mouse-follow, magnetic CTA and decorative cursor.
3. Platform Introduction
   - Introduction to NEXORA.
   - Purpose of the learning platform.
   - Editorial image-and-text composition.
   - 2D: Architectural lines and abstract educational imagery.
   - Motion: Scroll-triggered text reveal.
4. Course Discovery
   - Section heading.
   - Selected available courses.
   - Course thumbnail, title, category, instructor and duration.
   - Card CTA: View Course.
   - Section CTA: Explore All Courses.
   - Visual: Cinematic thumbnails.
   - Motion: Card tilt, hover lift and staggered reveal.
5. Learning Experience
   - Browse courses.
   - Enroll instantly.
   - Access PDF and text materials.
   - Track learning progress.
   - Continue learning.
   - 2D: Minimal outline icons and geometric accents.
   - Motion: Sequential scroll reveals.
6. Cinematic Statement Section
   - Short brand statement about knowledge and learning.
   - Charcoal background with muted gold accents.
   - Visual: Reused dimensional sculpture render.
   - Motion: Subtle parallax and heading reveal.
7. Final CTA Section
   - Learning invitation headline.
   - Short supporting text.
   - Primary CTA: Create Student Account.
   - Secondary CTA: Explore Courses.
   - 2D: Gold radial gradient and architectural rings.
   - Motion: Magnetic primary CTA.
8. Footer
   - NEXORA logo and short brand description.
   - Home, About, Courses and Contact links.
   - Student Login.
   - Administrator Login — proposed placement.
   - Copyright notice.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

These journeys are derived from approved functionality. Exact navigation, screen grouping and interaction designs will be defined during information architecture and UX design.
7.1 Course Discovery Journey
Anonymous course browsing is pending approval.
7.2 Student Registration and Enrollment
No checkout, payment or administrator approval is required.

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: About Us =====

BUILD-FROM-SCRATCH PROMPT — PG-02 About Us
Proposed route: /about. Generate only this page. No complete template was selected. Original UI with architectural references only. Lintel Architects: architectural composition, generous whitespace and restrained cinematic motion. Editorial Practice: fine borders, warm paper-like surfaces and metallic accents. Do not copy layouts, logos, content or artwork. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
All public footers are charcoal with ivory text; keep Administrator Login placement conditional on approval.

HERO-02 — Editorial inner-page hero
Used by About Us.
A 7/5-column layout with the title and introductory text on the left and a vertical cinematic artwork crop on the right. Use a 64px desktop H1, 18px lead, 24px text gap and 4:5 artwork.
No CTA unless the sitemap explicitly requires one.

13.2 Marketing CTA section — CTA-01
Use a full-width soft sand or ivory section with centered content, a large serif H2, one supporting paragraph and two horizontally aligned CTAs.
Text width: maximum 680px. Place thin concentric rings behind the right edge of the composition and a restrained gold radial glow.
Mobile stacks both buttons.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory, with a charcoal Experience section.
Motion: 60%.
Live 3D: None.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Navbar
   - Shared public navigation.
   - CTA: Login / Get Started.
2. About Hero
   - About NEXORA heading.
   - Introduction to the platform.
   - 2D: Cinematic educational sculpture artwork.
   - Motion: Editorial heading reveal.
3. Our Purpose
   - Purpose of the course management system.
   - Educational objectives.
   - Alternating image-and-text composition.
   - Motion: Scroll reveal.
4. Our Learning Philosophy
   - Accessible learning.
   - Organized educational content.
   - Independent learning progress.
   - Simplified course discovery.
   - 2D: Outline icons and architectural dividers.
5. The NEXORA Experience
   - Course enrollment.
   - PDF and text learning resources.
   - Personal learning dashboard.
   - Progress tracking.
   - Visual: Reused dimensional artwork.
   - Motion: Staggered content reveal and subtle parallax.
6. Institutional Context
   - Approved institution information.
   - Educational context.
   - Content remains pending until institutional information is supplied.
7. Final CTA Section
   - Primary CTA: Explore Courses.
   - Secondary CTA: Get Started.
   - Motion: Subtle magnetic interaction.
8. Footer
- Shared public footer.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Course Catalog =====

BUILD-FROM-SCRATCH PROMPT — PG-03 Course Catalog
Proposed route: /courses. Generate only this page. No complete template was selected. Original grid; optional shadcn/ui Input, Select, Card and Skeleton structural primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
All public footers are charcoal with ivory text; keep Administrator Login placement conditional on approval.

HERO-03 — Utility inner-page header
Used by Course Catalog and Contact Us.
Use an ivory background, left-aligned 64px H1, one introductory paragraph and a small architectural ring motif occupying the rightmost three columns.
Content padding: 64px top and 48px bottom. Mobile hides excess decorative geometry.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory.
Motion: 40%.
Live 3D: None.
1	Navbar	NAV-01. Courses selected.
2	Catalog Header	HERO-03. H1 “Explore Courses”, one supporting paragraph, architectural motif right.
3	Search and Filter Controls	Search field occupies seven columns, category dropdown three, Clear Filters two. Matching count below, left-aligned.
4	Course Grid	CARD-01. Four columns large desktop, three laptop, two tablet, one mobile. Full metadata and View Course CTA.
5	Catalog Feedback	Replaces the grid when loading, empty, unmatched or failed. Centered icon, H3, explanation and permitted CTA.
6	Footer	FTR-01.
Search and category controls stay above the results. No separate filter sidebar, price controls, course ratings, sorting options or unapproved category chips.
Mobile stacks search, category and Clear Filters in that order.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Navbar
   - Shared public navigation.
2. Catalog Header
   - Explore Courses heading.
   - Short introductory text.
   - 2D: Subtle architectural motif.
   - Motion: Heading entrance.
3. Search and Filter Controls
   - Course search input.
   - Category dropdown.
   - Clear Filters control.
   - Matching course count.
4. Course Grid
   - Cinematic course thumbnails.
   - Course title.
   - Category.
   - Description excerpt.
   - Instructor name.
   - Duration.
   - CTA: View Course.
   - Responsive grid: one to four columns.
   - Motion: Subtle card tilt, image scaling and hover lift.
5. Catalog Feedback Area — Conditional
   - Loading skeletons.
   - No courses available.
   - No matching results.
   - Failed retrieval feedback.
   - CTA: Clear Filters / Retry, where applicable.
6. Footer
- Shared public footer.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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
28.1 Empty States
ID	Scenario	Expected behavior
EDGE-01	No courses available	Display an informative empty catalog state.
EDGE-02	Search returns no results	Display a no-results message and allow search modification.
EDGE-03	Selected category contains no courses	Display an empty category result.

28.8 Failed API or Application Operations
These cases apply to logical operation failures, regardless of whether a separate API architecture is selected.
ID	Scenario	Expected behavior
EDGE-75	Course retrieval fails	Display an error state, not a misleading empty catalog.
EDGE-76	Student dashboard data fails to load	Display a loading-failure state.

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Course Details =====

BUILD-FROM-SCRATCH PROMPT — PG-04 Course Details
Proposed route: /courses/:id. Generate only this page. No complete template was selected. Original editorial composition and enrollment panel; optional Button and Alert primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
All public footers are charcoal with ivory text; keep Administrator Login placement conditional on approval.

HERO-04 — Course details hero
Use a 7/5 split. Course information occupies seven columns; 16:9 artwork occupies five.
Content order: category eyebrow, course title, short description, instructor and duration. Enrollment controls belong to the following enrollment panel.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory.
Motion: 35%.
Live 3D: None.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Navbar
   - Shared public navigation.
2. Back Navigation
   - CTA: Back to Courses.
3. Course Hero
   - Course category.
   - Course title.
   - Short description.
   - Instructor name.
   - Course duration.
   - Cinematic course artwork.
   - Motion: Subtle image and text entrance.
4. Course Information and Enrollment Panel
   - Course metadata.
   - Enrollment state, where applicable.
   - Information about instant enrollment without payment.
   - CTA for visitor: Login to Enroll.
   - CTA for eligible student: Enroll Now.
   - CTA for enrolled student: Continue Learning.
   - Administrators do not receive student-only enrollment controls.
5. Course Overview
   - Full course description.
   - Available educational content information.
   - Readable editorial typography.
6. Learning Materials Overview
   - PDF material availability.
   - Text material availability.
   - Material information subject to authorization rules.
   - Protected content is not exposed publicly.
   - 2D: Document and text icons.
7. Enrollment Feedback Area — Conditional
   - Enrollment loading state.
   - Confirmed enrollment success.
   - Enrollment failure.
   - Restricted access or unavailable course feedback.
8. Footer
- Shared public footer.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Contact Us =====

BUILD-FROM-SCRATCH PROMPT — PG-05 Contact Us
Proposed route: /contact. Generate only this page. No complete template was selected. Original layout; optional Input, Textarea, Button and Alert primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
All public footers are charcoal with ivory text; keep Administrator Login placement conditional on approval.

HERO-03 — Utility inner-page header
Used by Course Catalog and Contact Us.
Use an ivory background, left-aligned 64px H1, one introductory paragraph and a small architectural ring motif occupying the rightmost three columns.
Content padding: 64px top and 48px bottom. Mobile hides excess decorative geometry.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory.
Motion: Low.
Live 3D: None.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Navbar
   - Shared public navigation.
2. Contact Hero
   - Contact NEXORA heading.
   - Short introduction.
   - 2D: Restrained geometric artwork.
   - Motion: Heading reveal.
3. Contact Information
   - Approved institution name.
   - Approved contact details.
   - No invented address, phone number or social links.
4. Contact Form
   - Full name — proposed field.
   - Email address — proposed field.
   - Subject — proposed field.
   - Message.
   - Field validation feedback.
   - CTA: Send Message.
   - Motion: Input focus and submission micro-interactions.
5. Submission Feedback Area — Conditional
   - Sending state.
   - Message successfully submitted.
   - Invalid input feedback.
   - Submission failure.
   - CTA: Retry when safe.
6. Footer
- Shared public footer.
  Contact information and form sections appear side by side on desktop and stack in the listed order on mobile.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

28.12 Contact Message Edge Cases
ID	Scenario	Expected behavior
EDGE-113	Empty contact message	Prevent invalid submission.
EDGE-114	Invalid sender email	Display validation feedback if the email field is approved.
EDGE-115	Repeated submission	Apply duplicate-submission safeguards defined during detailed design.
EDGE-116	Administrator opens a nonexistent message	Display an appropriate missing-record state.
EDGE-117	Already-read message is marked read again	Maintain the read state without error.
EDGE-118	Read-status update fails	Report failure without falsely updating persisted status.
EDGE-119	Unauthorized user requests contact messages	Deny access.

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Student Login =====

BUILD-FROM-SCRATCH PROMPT — PG-06 Student Login
Proposed route: /login. Generate only this page. No complete template was selected. Use shadcn/ui login-02 as a structural reference only: retain split artwork/form regions and labeled form controls, replace all visual defaults, content and layout dimensions with AUTH-01. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory form, charcoal artwork.
Pattern: AUTH-01.
Motion: 20%.
Section	Exact composition and behavior
1	Authentication Header	Logo left, Back to Home right. Ivory background.
2	Cinematic Artwork Panel	Left half. Static sculpture centered on charcoal. Brand statement below artwork.
3	Login Form	Right half, vertically centered, maximum width 480px. H1 Welcome Back, supporting line, email, password, full-width Log In button.
4	Authentication Feedback	Below submit action and within affected fields. Actual authenticating, invalid credentials, restricted account or connection error.
5	Registration Navigation	Centered line beneath form: “Don't have an account?” followed by Create an Account.
6	Minimal Footer	Centered NEXORA copyright, no additional navigation.
Artwork enters with a gentle opacity transition. Form content must be immediately usable.
No password recovery, social login, remember-me feature or unrelated onboarding controls.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Authentication Header
   - NEXORA logo.
   - CTA: Back to Home.
2. Cinematic Artwork Panel
   - Brand statement.
   - Educational sculpture artwork.
   - Charcoal, ivory and muted gold composition.
   - 2D: Static 3D-rendered image.
   - Motion: Gentle entrance transition.
3. Login Form
   - Welcome Back heading.
   - Supporting text.
   - Email address.
   - Password.
   - Validation feedback.
   - CTA: Log In.
4. Authentication Feedback Area — Conditional
   - Authenticating state.
   - Invalid credentials.
   - Restricted account feedback.
   - Connection failure.
5. Registration Navigation
   - Don't have an account?
   - CTA: Create an Account.
6. Minimal Footer
- NEXORA copyright notice.
  Visual layout: Split-screen on desktop; artwork and form stacked or decorative artwork simplified on mobile. No live 3D.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Student Registration =====

BUILD-FROM-SCRATCH PROMPT — PG-07 Student Registration
Proposed route: /register. Generate only this page. No complete template was selected. Use shadcn/ui signup component structure only: retain labeled fields and submit action, replace fields, style and split composition with AUTH-01. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Ivory form, charcoal artwork.
Pattern: AUTH-01.
Motion: 20%.
Section	Exact composition and behavior
1	Authentication Header	Same as PG-06.
2	Cinematic Artwork Panel	Same sculpture crop, with the statement “Begin your learning journey.”
3	Registration Form	H1 Create Your Account. Full name, email address and password in a single-column form. Approved password requirements appear beneath password.
4	Registration Feedback	Field validation, actual pending state, confirmed success or failure.
5	Login Navigation	Centered line “Already have an account?” with Log In link.
6	Minimal Footer	Shared copyright footer.
The Create Account button is full-width and charcoal.
Do not add confirm-password fields, email verification, social authentication, profile questionnaires or interest-selection steps.
The destination after successful registration follows the approved authentication policy; Stitch must not invent automatic login or an onboarding route.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Authentication Header
   - NEXORA logo.
   - CTA: Back to Home.
2. Cinematic Artwork Panel
   - Learning invitation.
   - Educational sculpture artwork.
   - 2D: Static cinematic render.
   - Motion: Gentle image entrance.
3. Registration Form
   - Create Your Account heading.
   - Full name.
   - Email address.
   - Password.
   - Approved password requirements.
   - Field validation feedback.
   - CTA: Create Account.
4. Registration Feedback Area — Conditional
   - Registration loading.
   - Confirmed registration success.
   - Invalid input.
   - Registration failure.
5. Login Navigation
   - Already have an account?
   - CTA: Log In.
6. Minimal Footer
- NEXORA copyright notice.
  Visual layout: Consistent with student login. No quizzes, onboarding questionnaire, social authentication or email verification.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

28.2 Invalid Input
ID	Scenario	Expected behavior
EDGE-12	Required field is empty	Prevent submission and identify the field.
EDGE-13	Field contains only whitespace	Treat the value as empty where applicable.
EDGE-14	Invalid email format	Display email validation feedback.
EDGE-15	Duplicate registration email	Apply the approved uniqueness rule; proposed behavior is rejection.
EDGE-16	Password violates credential policy	Reject registration and explain applicable requirements.
EDGE-17	Course information is incomplete	Prevent invalid course creation or updates.

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Administrator Login =====

BUILD-FROM-SCRATCH PROMPT — PG-08 Administrator Login
Proposed route: /admin/login. Generate only this page. No complete template was selected. Use shadcn/ui login-01 as structural reference only: retain centered login form and labeled controls, replace theme, heading, credentials and shell with AUTH-02. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

No live 3D on this page. Use static artwork only where explicitly listed.

AUTH-02 takes precedence over AUTH-01: centered dark login panel, no split artwork; use Manrope throughout this administrative access screen.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark charcoal.
Pattern: AUTH-02.
Motion: Minimal.
Section	Exact composition and behavior
1	Authentication Header	Charcoal, logo left, Administrator Portal label and Back to Home.
2	Administrative Login Heading	Centered monogram, restrained security icon, Manrope H1 Administrator Access, authorized-personnel notice.
3	Administrator Login Form	Single graphite panel, 480px maximum width. Approved account identifier and password. Full-width gold Access Dashboard button.
4	Authentication Feedback	Inline validation and actual authentication errors.
5	Minimal Footer	Muted copyright notice.
Use a subtle radial graphite background. No large sculpture, public administrator registration, role selection or account creation controls.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Authentication Header
   - NEXORA logo.
   - Administrator Portal label.
   - CTA: Back to Home.
2. Administrative Login Heading
   - Administrator Access.
   - Authorized personnel notice.
   - 2D: Restrained NEXORA monogram and geometric accents.
3. Administrator Login Form
   - Account identifier, using the approved credential format.
   - Password.
   - Validation feedback.
   - CTA: Access Dashboard.
4. Authentication Feedback Area — Conditional
   - Authenticating state.
   - Invalid credentials.
   - Unauthorized account feedback.
   - Connection failure.
5. Minimal Footer
- NEXORA copyright notice.
  Visual layout: Dark charcoal interface, centered login panel, subtle gold accents and minimal motion. No public administrator registration.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Student Dashboard =====

BUILD-FROM-SCRATCH PROMPT — PG-09 Student Dashboard
Proposed route: /student/dashboard. Generate only this page. No complete template was selected. Optional shadcn/ui sidebar-07/sidebar primitives, dashboard-01 structural reference, Card, Progress, Sheet and Skeleton. Retain accessible navigation/card primitives, remove unrelated charts and commercial widgets. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
10.4 Student portal shell — SHELL-S
Structural shell wireframe. Cards are schematic and do not establish additional metrics.Sidebar width: 248px. Background: #222220. Main workspace: #191917.
Navigation order is Dashboard, My Courses, Profile, with Log Out anchored at the bottom.
Each navigation row is 48px high, with a 20px icon and 12px gap. The active item has a low-opacity gold surface, gold text and a 2px left accent.
The topbar is 64px high. Page context sits left; student identity and profile access sit right.
Workspace padding: 32px desktop, 24px tablet and 20px mobile.
Below 1024px, replace the persistent sidebar with a modal navigation drawer. Do not add bottom navigation.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Premium dark.
Motion: 25%.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Student Sidebar
   - NEXORA logo.
   - Dashboard.
   - My Courses.
   - Profile.
   - Log Out.
2. Topbar
   - Current page title.
   - Student name.
   - Profile access.
   - Mobile navigation toggle.
3. Welcome Section
   - Personalized greeting.
   - Short learning invitation.
   - CTA: Explore Courses.
   - 2D: Restrained gold geometric accents.
4. Learning Overview
   - Enrolled course count.
   - Available personal learning progress.
   - Proposed summary cards.
   - Motion: Animated confirmed counters and progress indicators.
5. Continue Learning Section
   - Eligible enrolled courses.
   - Course thumbnail.
   - Course title.
   - Current progress.
   - CTA: Continue Learning.
   - Destination follows the approved learning selection rule.
6. My Enrolled Courses Preview
   - Enrolled course cards.
   - Category, instructor and duration.
   - Progress indicator.
   - CTA: View My Courses.
7. Empty or Error State — Conditional
   - No enrolled courses.
   - Learning information unavailable.
   - CTA: Explore Courses / Retry.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

5.6 Learning Progress Requirements
ID	Requirement	Status
PRG-01	Students can manually mark learning content complete.	Confirmed
PRG-02	Progress is calculated automatically.	Confirmed
PRG-03	Progress persists across normal application usage and restarts.	Confirmed
PRG-04	Students can view their learning progress.	Confirmed
PRG-05	Students can use Continue Learning.	Confirmed
PRG-06	Individual PDF or text materials serve as completable learning units.	Assumption
PRG-07	Repeated completion requests do not increase progress incorrectly.	Derived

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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: My Courses =====

BUILD-FROM-SCRATCH PROMPT — PG-10 My Courses
Proposed route: /student/courses. Generate only this page. No complete template was selected. Optional shadcn/ui Card, Progress and Alert Dialog; retain accessible card/progress/confirmation structure only. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
10.4 Student portal shell — SHELL-S
Structural shell wireframe. Cards are schematic and do not establish additional metrics.Sidebar width: 248px. Background: #222220. Main workspace: #191917.
Navigation order is Dashboard, My Courses, Profile, with Log Out anchored at the bottom.
Each navigation row is 48px high, with a 20px icon and 12px gap. The active item has a low-opacity gold surface, gold text and a 2px left accent.
The topbar is 64px high. Page context sits left; student identity and profile access sit right.
Workspace padding: 32px desktop, 24px tablet and 20px mobile.
Below 1024px, replace the persistent sidebar with a modal navigation drawer. Do not add bottom navigation.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

13.5 Modal pattern — MODAL-01
Use a centered 480px dialog for confirmations and a 640px dialog for message details.
The anatomy is title, context, explanation, conditional feedback and action row.
Radius 12px, padding 24px, maximum height 90dvh, charcoal scrim at 60% opacity.
Cancel appears before the destructive confirmation. Focus defaults to Cancel for destructive operations.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Subtle progress updates.
1	Student Sidebar	SHELL-S. My Courses selected.
2	Topbar	My Courses and profile access.
3	Page Header	HERO-05. My Courses title, supporting text, gold Explore Courses action right.
4	Enrolled Courses Grid	CARD-02. Three columns at large desktop, two at laptop/tablet, one mobile. Full metadata and confirmed progress.
5	Empty or Error State	Centered BookOpen icon, clear explanatory copy and Explore Courses or Retry.
6	Unenrollment Modal	MODAL-01. Selected course title, confirmed consequences, Cancel and Confirm Unenrollment.
Unenroll appears as a secondary red text action below Continue Learning. It must never compete visually with the main learning action.
Unenrollment consequences must come from the approved business rules. Do not invent whether progress is permanently deleted or retained.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Student Sidebar
   - Shared student navigation.
2. Topbar
   - My Courses title.
   - Student profile access.
3. Page Header
   - My Courses heading.
   - Short supporting text.
   - CTA: Explore Courses.
4. Enrolled Courses Grid
   - Course thumbnail.
   - Course title.
   - Category.
   - Instructor name.
   - Duration.
   - Confirmed course progress.
   - Primary CTA: Continue Learning, when eligible.
   - Secondary CTA: Unenroll.
   - Motion: Subtle progress-bar transitions.
5. Empty or Error State — Conditional
   - No enrolled courses.
   - Failed course retrieval.
   - CTA: Explore Courses / Retry.
6. Unenrollment Modal — Conditional Overlay
   - Selected course name.
   - Explanation of the confirmed unenrollment consequences.
   - CTA: Cancel.
   - Destructive CTA: Confirm Unenrollment.
   - Loading and operation feedback.
   - Motion: Brief modal fade.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Course Learning =====

BUILD-FROM-SCRATCH PROMPT — PG-11 Course Learning
Proposed route: /student/courses/:id/learn. Generate only this page. No complete template was selected. Original reader with optional shadcn/ui sidebar, Progress and Sheet primitives. No imported reader template. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
10.4 Student portal shell — SHELL-S
Structural shell wireframe. Cards are schematic and do not establish additional metrics.Sidebar width: 248px. Background: #222220. Main workspace: #191917.
Navigation order is Dashboard, My Courses, Profile, with Log Out anchored at the bottom.
Each navigation row is 48px high, with a 20px icon and 12px gap. The active item has a low-opacity gold surface, gold text and a 2px left accent.
The topbar is 64px high. Page context sits left; student identity and profile access sit right.
Workspace padding: 32px desktop, 24px tablet and 20px mobile.
Below 1024px, replace the persistent sidebar with a modal navigation drawer. Do not add bottom navigation.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark navigation with a quiet ivory reader.
Motion: 10%.
Live 3D: None.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Student Sidebar
   - Shared student navigation.
2. Topbar
   - Course Learning title.
   - CTA: Back to My Courses.
3. Course Learning Header
   - Course title.
   - Instructor name.
   - Current learning progress.
   - Completed learning units, once the completion-unit structure is approved.
   - Motion: Confirmed progress-bar updates.
4. Learning Material Navigation
   - Available PDF and text materials.
   - Material titles, subject to data-model approval.
   - Material-type icons.
   - Selected material indicator.
   - Completion status associated with the approved learning unit.
   - CTA: Open Material.
5. Learning Content Reader
   - Selected material information.
   - Authorized PDF access area.
   - Text learning content.
   - Readable content typography.
   - PDF viewing or downloading controls subject to approval.
   - No decorative motion or live 3D.
6. Completion Controls
   - Current completion status.
   - CTA: Mark as Complete.
   - CTA: Continue Learning, where applicable.
   - Progress updates only after successful persistence.
7. Learning Feedback Area — Conditional
   - Material loading.
   - No materials available.
   - Unsupported or missing material.
   - Restricted access.
   - Failed completion update.
   - CTA: Retry / Back to My Courses.
     Visual layout: Material navigation on the left and reader on the right for desktop. Navigation appears above the reader on mobile.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

This formula and flat material structure are recommendations, not approved business rules.
Progress retention, zero-material behavior, rounding, material updates and Continue Learning selection require confirmation. Pasted text.txt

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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Student Profile =====

BUILD-FROM-SCRATCH PROMPT — PG-12 Student Profile
Proposed route: /student/profile. Generate only this page. No complete template was selected. Optional shadcn/ui Avatar and form primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
10.4 Student portal shell — SHELL-S
Structural shell wireframe. Cards are schematic and do not establish additional metrics.Sidebar width: 248px. Background: #222220. Main workspace: #191917.
Navigation order is Dashboard, My Courses, Profile, with Log Out anchored at the bottom.
Each navigation row is 48px high, with a 20px icon and 12px gap. The active item has a low-opacity gold surface, gold text and a 2px left accent.
The topbar is 64px high. Page context sits left; student identity and profile access sit right.
Workspace padding: 32px desktop, 24px tablet and 20px mobile.
Below 1024px, replace the persistent sidebar with a modal navigation drawer. Do not add bottom navigation.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Functional micro-interactions only.
Section	Exact composition and behavior
1	Student Sidebar	SHELL-S. Profile selected.
2	Topbar	Profile title.
3	Profile Header	H1 My Profile with 72px initial-based avatar and student display name. Left aligned.
4	Personal Information Form	Graphite FORM-01 panel, maximum 760px. Full name and email displayed. Editable state follows approved field rules. Save Changes aligned right.
5	Profile Feedback	Inline saving, confirmed success, validation errors and safe retry.
Avatar uses a graphite circle with gold initials.
No profile-image upload, biography, password-changing functionality, preferences or notification settings.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Student Sidebar
   - Shared student navigation.
2. Topbar
   - Profile title.
3. Profile Header
   - My Profile heading.
   - Student display name.
   - 2D: Initial-based avatar.
4. Personal Information Form
   - Full name.
   - Email address.
   - Only approved fields are editable.
   - Validation feedback.
   - CTA: Save Changes.
5. Profile Feedback Area — Conditional
   - Saving state.
   - Changes successfully saved.
   - Invalid input.
   - Update failure.
   - CTA: Retry when appropriate.
     Visual treatment: Stable graphite form panel, gold focus states and restrained button micro-interactions. No password-changing functionality or live 3D.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
5.3 Student Management and Learning
ID	Requirement
STU-01	Students shall register using full name, email address and password.
STU-02	Students shall be able to log in and log out.
STU-03	Students shall be able to view and edit their personal profiles.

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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Admin Dashboard =====

BUILD-FROM-SCRATCH PROMPT — PG-13 Admin Dashboard
Proposed route: /admin/dashboard. Generate only this page. No complete template was selected. Optional shadcn/ui sidebar-07/sidebar primitives and dashboard-01 structural reference, Card, Sheet and Skeleton. Remove charts, commercial widgets and unrelated navigation. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

Five proposed metric labels in order: Total Courses, Total Students, Total Enrollments, Active Students, Unread Messages. Do not fabricate counts; conditional on approval.

EXACT PAGE DESIGN BLUEPRINT
Theme: Functional dark.
Motion: 15%.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Overview selected.
2	Topbar	Administration and administrator identity.
3	Dashboard Welcome	H1 Platform Overview, administrator greeting, subtle static geometric rules in right background.
4	Overview Statistics	CARD-03. Five proposed metrics arranged as three cards on the first row, two on the second.
5	Quick Management Actions	CARD-05. Add Course, Manage Courses, Manage Students, View Enrollments and View Messages.
6	Statistics Feedback	Individual card skeletons, unavailable indicators or actual zero values. Retry within affected region.
Add Course is the only filled gold quick-action card. Other quick actions use graphite surfaces with gold outline icons.
All five proposed metrics remain subject to approval. Unavailable values display an em dash and appropriate status text, never fabricated zeroes.
No revenue statistics, activity feeds, traffic charts, performance rankings or reporting modules.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - NEXORA logo.
   - Overview.
   - Courses.
   - Students.
   - Enrollments.
   - Messages.
   - Log Out.
2. Topbar
   - Administration heading.
   - Administrator identity.
   - Mobile navigation toggle.
3. Dashboard Welcome Section
   - Administrator greeting.
   - Platform overview heading.
   - 2D: Subtle architectural background accents.
4. Overview Statistics
   - Total Courses.
   - Total Students.
   - Total Enrollments.
   - Active Students.
   - Unread Messages.
   - All five metrics remain proposed pending approval.
   - Motion: Animated counters based on actual retrieved values.
5. Quick Management Actions
   - CTA: Add Course.
   - CTA: Manage Courses.
   - CTA: Manage Students.
   - CTA: View Enrollments.
   - CTA: View Messages.
   - 2D: Consistent outline icons.
6. Statistics Feedback Area — Conditional
   - Loading statistics.
   - Unavailable statistics.
   - Valid zero-value statistics.
   - CTA: Retry.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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
FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Course Management =====

BUILD-FROM-SCRATCH PROMPT — PG-14 Course Management
Proposed route: /admin/courses. Generate only this page. No complete template was selected. Optional shadcn/ui Table and Alert Dialog; retain accessible table/dialog structure only. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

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

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Minimal.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Courses selected.
2	Topbar	Course Management title.
3	Page Header	HERO-05. Manage Courses, supporting text, Add Course primary CTA right.
4	Course Management Table	TABLE-01. Thumbnail, title, category, instructor, duration and actions.
5	Table Feedback	Loading skeletons, no courses with Add Course, failed retrieval with Retry.
6	Delete Course Modal	MODAL-01. Course title, permanent deletion warning, eligibility explanation, Cancel and Confirm Delete.
Compact table illustration. The actual desktop table retains all six approved columns.Thumbnail size: 64×36px. Course titles wrap to a maximum necessary number of lines.
Actions appear in the order Edit, Manage Materials, Delete. Use visible labeled links, not an unexplained ellipsis menu.
The server must confirm deletion eligibility. When blocked, the dialog explains the enrollment restriction and does not offer an executable Confirm Delete action.
Do not add course search, category filters, bulk selection or export controls to this page because they are not included in its supplied section inventory.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Course Management title.
3. Page Header
   - Manage Courses heading.
   - Course management supporting text.
   - CTA: Add Course.
4. Course Management Table
   - Course thumbnail.
   - Course title.
   - Category.
   - Instructor.
   - Duration.
   - Actions.
   - CTA: Edit.
   - CTA: Manage Materials.
   - CTA: Delete, subject to enrollment restrictions.
5. Table Feedback Area — Conditional
   - Loading courses.
   - No courses available.
   - Failed course retrieval.
   - CTA: Add Course / Retry.
6. Delete Course Modal — Conditional Overlay
   - Selected course title.
   - Permanent deletion warning.
   - Explanation of enrollment restrictions.
   - CTA: Cancel.
   - Destructive CTA: Confirm Delete, only when eligible.
   - Loading, success or blocked-deletion feedback.
     Visual treatment: Graphite table surfaces, thumbnail imagery, gold action accents and subtle row hover states. No 3D effects.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
10.2 Course Deletion Rules
Condition	Required behavior
Course has enrollments	Block permanent deletion.
Course has no enrollments	Allow permanent deletion.
Course has historical or cancelled enrollments	Pending clarification.
Course does not exist	Handle the operation without changing unrelated data.
Unauthorized deletion request	Reject the request.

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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Add Course =====

BUILD-FROM-SCRATCH PROMPT — PG-15 Add Course
Proposed route: /admin/courses/new. Generate only this page. No complete template was selected. Optional shadcn/ui reusable form primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Functional only.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Add Course title.
3. Page Header
   - Create New Course heading.
   - CTA: Back to Course Management.
4. Basic Course Information
   - Course title input.
   - Course description textarea.
   - Category control.
   - Instructor name input.
   - Course duration input.
5. Course Thumbnail Section
   - Thumbnail selection control using the approved image-supply method.
   - Image preview.
   - Thumbnail validation feedback.
   - 2D: Branded image placeholder.
6. Form Actions
   - CTA: Cancel.
   - Primary CTA: Create Course.
   - Validation error summary.
7. Creation Feedback Area — Conditional
   - Saving course.
   - Confirmed creation success.
   - Failed creation.
   - CTA: Manage Learning Materials after successful creation.
     Visual treatment: Dark form panels, accessible field boundaries and minimal input micro-interactions.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Edit Course =====

BUILD-FROM-SCRATCH PROMPT — PG-16 Edit Course
Proposed route: /admin/courses/:id/edit. Generate only this page. No complete template was selected. Optional shadcn/ui reusable form primitives; identical to Add Course. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

Exact reused Add Course form: title full width, description full width (160px minimum textarea), category full width, instructor and duration in a two-column desktop row; one column tablet/mobile. Combined form width 760px left-aligned. Thumbnail 16:9 preview, 320px desktop and up to 320px mobile. Approved replacement method only.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Functional only.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Edit Course title.
3. Page Header
   - Edit Course heading.
   - Existing course title.
   - CTA: Back to Course Management.
4. Course Information Form
   - Existing course title.
   - Course description.
   - Category.
   - Instructor name.
   - Duration.
5. Course Thumbnail Section
   - Existing thumbnail preview.
   - Approved thumbnail replacement control.
   - Image validation feedback.
6. Form Actions
   - CTA: Cancel.
   - Primary CTA: Save Changes.
7. Learning Materials Access
   - Short explanation of associated learning resources.
   - CTA: Manage Learning Materials.
8. Update Feedback Area — Conditional
   - Saving changes.
   - Successfully updated.
   - Invalid input.
   - Course not found.
   - Update failure.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Learning Material Management =====

BUILD-FROM-SCRATCH PROMPT — PG-17 Learning Material Management
Proposed route: /admin/courses/:id/materials. Generate only this page. No complete template was selected. Original document layout with optional shadcn/ui Input and Textarea. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Minimal.
Live 3D: None.
Section	Exact composition and behavior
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

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Learning Materials title.
3. Page Header
   - Manage Learning Materials heading.
   - Associated course title.
   - CTA: Back to Course Management.
4. Existing Learning Materials
   - Material information.
   - PDF or Text type indicator.
   - Material title, subject to approval.
   - Available material content or file reference.
   - CTA: View Material.
   - CTA: Edit Text, for editable text content.
   - 2D: PDF and text document icons.
5. PDF Upload Section
   - PDF file selection.
   - Selected filename.
   - File type requirements.
   - Approved maximum file size, once defined.
   - CTA: Upload PDF.
   - Upload progress and validation feedback.
6. Text Material Section
   - Material title, subject to approval.
   - Text content editor.
   - CTA: Save Text Material.
   - Content validation feedback.
7. Material Feedback Area — Conditional
   - No learning materials.
   - Upload in progress.
   - Successful upload.
   - Invalid PDF.
   - Interrupted upload.
   - Failed text update.
   - CTA: Retry when safe.
     Visual treatment: Stable document management interface. No live 3D, animated editor or nested curriculum structure.
     Individual material deletion is not included as an active control until its rules are approved.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Student Management =====

BUILD-FROM-SCRATCH PROMPT — PG-18 Student Management
Proposed route: /admin/students. Generate only this page. No complete template was selected. Optional shadcn/ui Table, Input, Badge and Avatar. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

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

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Minimal.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Students selected.
2	Topbar	Student Management title.
3	Page Header	H1 Manage Students with short supporting text. No create-student button.
4	Student Search	Search input left, maximum width 480px, Clear Search text action adjacent. Search only approved fields.
5	Student Records Table	TABLE-01. Full name with initial avatar, email address, account status and Edit Student.
6	Table Feedback	Loading, no student records, no matching students or failed retrieval. Clear Search/Retry where applicable.
Student avatar size: 32px, graphite fill, gold initials.
Account status uses a labeled semantic badge, never a colored dot alone.
No permanent deletion, bulk actions, student creation, account impersonation or export controls.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Student Management title.
3. Page Header
   - Manage Students heading.
   - Student management supporting text.
4. Student Search Section
   - Student search input.
   - Search by approved fields.
   - CTA: Clear Search.
5. Student Records Table
   - Student full name.
   - Email address.
   - Account status.
   - Available management actions.
   - CTA: Edit Student.
   - 2D: Initial-based avatars and status indicators.
6. Table Feedback Area — Conditional
   - Loading student records.
   - No students available.
   - No matching students.
   - Failed retrieval.
   - CTA: Clear Search / Retry.
     Visual treatment: Dark data table with accessible status indicators and restrained hover effects.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Edit Student =====

BUILD-FROM-SCRATCH PROMPT — PG-19 Edit Student
Proposed route: /admin/students/:id/edit. Generate only this page. No complete template was selected. Optional shadcn/ui form and Alert Dialog primitives. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Maximum width: 760px for edit forms. Form labels always remain visible.
Inputs are 48px high with 8px radius and a meaningful 1px control border. Textareas have a minimum height of 120px.
Use one column on mobile. Desktop may use two columns for directly related short fields.
Submit actions align right in administrative forms and occupy the full form width in authentication screens.

13.5 Modal pattern — MODAL-01
Use a centered 480px dialog for confirmations and a 640px dialog for message details.
The anatomy is title, context, explanation, conditional feedback and action row.
Radius 12px, padding 24px, maximum height 90dvh, charcoal scrim at 60% opacity.
Cancel appears before the destructive confirmation. Focus defaults to Cancel for destructive operations.

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Functional only.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Students selected.
2	Topbar	Edit Student title.
3	Page Header	H1 Edit Student, selected student name, Back to Student Management link.
4	Student Account Information	FORM-01 graphite panel. Initial avatar, full name, email and actual account status. Only approved fields editable.
5	Form Actions	Cancel and gold Save Changes, right aligned.
6	Account Management	Separate graphite panel with restrained error-colored border. Current status, confirmed deactivation explanation and eligible Deactivate Account action.
7	Update Feedback	Saving, success, invalid input, missing student and failed update.
8	Deactivate Account Modal	MODAL-01. Student identity, confirmed consequences, Cancel, Confirm Deactivation.
The deactivation panel must be visually separated from routine information editing. Use a filled destructive button only in the confirmation dialog.
Do not invent account reactivation, permanent student deletion or password-reset controls.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Edit Student title.
3. Page Header
   - Edit Student heading.
   - Selected student name.
   - CTA: Back to Student Management.
4. Student Account Information
   - Full name.
   - Email address.
   - Account status.
   - Initial-based avatar.
   - Only approved fields are editable.
5. Form Actions
   - CTA: Cancel.
   - Primary CTA: Save Changes.
6. Account Management Section
   - Current account status.
   - Explanation of account deactivation.
   - CTA: Deactivate Account, when applicable.
7. Update Feedback Area — Conditional
   - Saving changes.
   - Successful update.
   - Invalid input.
   - Student not found.
   - Update failure.
8. Deactivate Account Modal — Conditional Overlay
   - Selected student identity.
   - Explanation of confirmed deactivation consequences.
   - CTA: Cancel.
   - Destructive CTA: Confirm Deactivation.
   - Operation loading and result feedback.
     Permanent deletion and account reactivation controls are not included.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Enrollment Monitoring =====

BUILD-FROM-SCRATCH PROMPT — PG-20 Enrollment Monitoring
Proposed route: /admin/enrollments. Generate only this page. No complete template was selected. Optional shadcn/ui read-only Table and Card. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

Pattern	Composition	Behavior
CARD-01	Image, category, title, description where required, instructor, duration, CTA	Public tilt and lift
CARD-02	Image, title, metadata, confirmed progress, Continue Learning, permitted secondary action	Stable, no tilt
CARD-03	Label, numeric value, optional icon	Confirmed counter only
CARD-04	Type icon, title, status, permitted action	Stable row
CARD-05	Outline icon, action title, arrow	Quick administration link
CARD-06	Heading, short explanation, fine divider	Editorial feature block
Course cards have a 12px radius and 1px border. Images sit flush at the top, with a 20–24px padded content region.
Align course-card CTAs at the bottom of equal-height grid cards. Wrap long course titles rather than hiding important information.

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

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Confirmed counter only.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Enrollments selected.
2	Topbar	Enrollment Monitoring title.
3	Page Header	H1 Enrollment Monitoring and concise explanatory text.
4	Enrollment Overview	One CARD-03 statistic, maximum width 320px. Total enrollment count using approved counting rules.
5	Enrollment Records Table	TABLE-01. Student identity and associated course. Date and status columns only if approved.
6	Table Feedback	Loading rows, empty enrollment collection or retrieval failure with Retry.
The table is read-only. Do not display an Actions column.
No manual enrollment, enrollment approval, deletion, progress editing, export or additional analytics charts.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Enrollment Monitoring title.
3. Page Header
   - Enrollment Monitoring heading.
   - Short supporting text.
4. Enrollment Overview
   - Total enrollment count, using the approved counting rules.
   - Motion: Subtle confirmed counter animation.
5. Enrollment Records Table
   - Student identity.
   - Associated course.
   - Additional enrollment fields only after approval.
   - Enrollment date and lifecycle status are proposed fields.
   - Read-only record presentation.
6. Table Feedback Area — Conditional
   - Loading enrollment records.
   - No enrollment records.
   - Failed retrieval.
   - CTA: Retry.
     Visual treatment: Dark administrative table with minimal animation. No manual enrollment, approval, deletion or export controls.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====

===== PAGE: Contact Messages =====

BUILD-FROM-SCRATCH PROMPT — PG-21 Contact Messages
Proposed route: /admin/messages. Generate only this page. No complete template was selected. Optional shadcn/ui Table and Dialog. All shadcn/ui references are optional free MIT component patterns, conditional on a compatible stack; do not select a framework or import a complete template. Apply the exact NEXORA colors, fonts, icons, section structure and dimensions below, not component defaults.

You are generating a single original NEXORA interface in Google Stitch. NEXORA is an institution-focused Online Course Management System, “The Art of Learning.” Follow the specifications below literally. They are the complete design instructions for this page. Do not generate any other page, creative alternative, additional section or business feature. Component state variants and modal overlays are not extra pages. Use professional English. If an effect cannot be generated, preserve its specified composition and annotate the implementation requirement instead of redesigning it.

BRAND AND COLOR
Cinematic luxury, editorial architecture, intellectual minimalism, restrained futuristic design; archetypes Sage and Creator. Contemporary digital academy meets architectural library and digital art gallery, not a commercial marketplace or generic SaaS. Public pages are warm and expressive, students calm and focused, administration structured and efficient. Visual complexity decreases from discovery to functional workflows.
Core colors: Warm Ivory #F4EFE6; Deep Charcoal #191917; Muted Gold #BDA477; Soft Sand #DED5C6; Graphite #292927; Antique Bronze #8C7354. Public color distribution target 65% ivory, 25% charcoal, 10% accents; portals 70% charcoal, 20% graphite, 10% accents. These are visual targets, not strict pixel areas.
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
2.6 Strict color rules
- Never use gold as small body text on ivory.
- Use charcoal primary buttons on public light sections.
- Use gold primary buttons on dark sections and portals.
- Use bronze exclusively for decorative artwork.
- Reserve semantic colors for operational feedback.
- Do not introduce indigo, violet, electric blue or neon gradients.
- Use a radial gold glow at a maximum opacity of 12% for decorative sections only.
- Do not place gradients behind forms, tables or learning content.
TYPOGRAPHY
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

ICONS, IMAGERY AND LOGO
Use Lucide rounded-outline icons only, never mixed icon families. Icons: 1.75px stroke, 20px standard, 16px small, 32–48px decorative; muted gold active dark navigation, theme muted inactive, semantic error for destructive. Minimum 44×44px touch targets. Label important actions.
Use cinematic sculptural renders, architectural imagery and abstract educational objects.
Do not use generic smiling-student photography, cartoon characters, stock classroom photographs or unrelated illustrations.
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

GRID, SPACING, RADII AND DEPTH
7.1 Responsive grid
Viewport	Grid	Gutter	Gap
Below 640px	4 columns	20px	16px
640–1023px	8 columns	32px	24px
1024–1439px	12 columns	48px	32px
1440px and above	12 columns	80px	32px
Maximum public container width: 1440px, including gutters.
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
Radius: 4px small, 8px controls, 12px cards, 20px feature panels. Pills only for avatars, badges and progress indicators.
7.4 Depth and shadow
Token	CSS value
Subtle	0 2px 8px rgba(0,0,0,.06)
Card	0 8px 24px rgba(0,0,0,.10)
Elevated	0 16px 40px rgba(0,0,0,.15)
Dark	0 8px 24px rgba(0,0,0,.25)
Accent glow	0 0 24px rgba(189,164,119,.12)
Portal panels use tonal contrast and borders rather than heavy elevation.

MOTION SPECIFICATION (apply only where this page explicitly calls for each effect)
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

BUTTONS AND COMMON CONTROLS
Variant	Usage
Primary	Main page or section action
Secondary outline	Alternate navigation, cancel
Tertiary text	Lightweight links
Destructive	Confirmed deletion, unenrollment, deactivation
Disabled	Currently unavailable action
Pending	Actual operation in progress
Button dimensions: 48px standard, 56px marketing CTA, 40px compact desktop, minimum 44px touch controls. Radius 8px, horizontal padding 24px.
Destructive confirmation buttons use #A52F35 with white text.
Use no unapproved action. Do not add a component solely because it is defined in the common system.

RESPONSIVE AND ACCESSIBILITY
Generate 1440px desktop and 375px mobile reference frames and specify tablet behavior. Use the responsive grid above. At below 1024px, collapse public navigation and portal sidebar into their prescribed menu/drawer; stack editorial and authentication regions; use one-column forms on tablet and mobile. Catalog: 3–4 desktop, 2 tablet, 1 mobile. Student course grids: 2–3 desktop, 2 tablet, 1 mobile. Statistics: multi-column desktop, 2 tablet, 1 mobile. Tables: internal labeled horizontal scroll, no page overflow. Material navigation stacks above reader below 1024px. Modals centered; mobile width minus 32px. Live 3D adaptive desktop only, static poster tablet/mobile.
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

GLOBAL OPERATIONAL STATE CONTRACT
Generate applicable component variants, not separate screens or permanent feedback sections. Loading: “Loading…” skeletons preserve layout; pending: actual spinner with operation-specific label. Empty: explain absence and permitted action. No results: “No matching results” plus Clear Search or Clear Filters where applicable. Error: “Unable to load” or specific safe failure with Retry where safe. Success: only after confirmed persistence, e.g. “Changes saved.” Disconnected: “Connection unavailable”; preserve safe inputs and never claim saved. Restricted: “Access restricted”; do not expose protected data. Disabled: “Unavailable”; explain why as needed.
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

SRS AND SCOPE GUARDRAILS
Only Student and Administrator authenticated roles; Visitor is an unauthenticated state. Enforce authorization on the server, not just via hidden controls; design states must reflect that requirement, not claim to implement security. Students only see their own private records and authorized materials. Administrator access is predefined; no public administrator registration. Enrollment is instant for authenticated eligible students, without payment or admin approval. Contact messages are stored, not emailed. Manual completion and automatic progress remain in scope; do not choose completion-unit structure or formula. No duplicate completion inflation; no unconfirmed progress or success. Never fabricate records, institutional claims or statistics; use explicit data placeholders, and if demonstration records are necessary label them fictional. Preserve inputs on safe retries and distinguish failed retrieval from genuine empty results. No invented credentials, limits, access rules or technologies.
Do not generate quizzes, MCQs, assignments, examinations, assessments, grading, certificates, video lessons, live classes, nested curriculum modules, payments, subscriptions, checkout, carts, instructor portals, additional roles, blogs, forums, reviews, ratings, wishlists, notifications, email delivery, password recovery/change, MFA, social login, email verification, AI assistants/recommendations, advanced analytics, separate category management, public admin registration, gamification, music or sound effects. No testimonials, pricing tables, partner logos, FAQ, newsletter, invented success statistics or new pages. No paid template dependencies. The exact page instructions below take precedence over any generic component pattern. Do not substitute colors, type, icons, layouts or imagery.

PAGE-SPECIFIC REUSABLE PATTERNS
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
For administrator screens replace student navigation and identity with the administrator navigation and identity specified above; do not show student links.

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

HERO-05 — Portal page header
No cinematic hero artwork.
Use a left-aligned Manrope H1 and supporting information. The primary page action sits on the far right, vertically aligned with the title block.
Mobile stacks the action below the heading.

No live 3D on this page. Use static artwork only where explicitly listed.

EXACT PAGE DESIGN BLUEPRINT
Theme: Dark.
Motion: Minimal.
Section	Exact composition and behavior
1	Administrator Sidebar	SHELL-A. Messages selected.
2	Topbar	Contact Messages title.
3	Page Header	H1 Contact Messages, explanatory text, approved unread count on the right if available.
4	Messages Table	TABLE-01. Sender name, sender email, subject where approved, message preview, read status and View Message.
5	Message Feedback	Loading, no messages, no unread messages and retrieval failure.
6	Message Details Modal	MODAL-01 wide variant, 640px. Sender information, subject, complete message, read status, Mark as Read and Close.
Message table and conditional detail overlay pattern.Unread messages use a slightly stronger subject weight and a gold Unread label. Read messages use normal text weight and neutral status.
The View Message action opens the modal. Do not assume opening a message automatically marks it as read.
Mark as Read becomes unavailable after confirmed read status.
No reply composer, message deletion, email forwarding or automated email delivery.

EXACT SITEMAP SECTION ORDER AND CONTENT
1. Administrator Sidebar
   - Shared administrator navigation.
2. Topbar
   - Contact Messages title.
3. Page Header
   - Contact Messages heading.
   - Short supporting text.
   - Unread message count, subject to metric approval.
4. Messages Table
   - Sender name, if approved.
   - Sender email, if approved.
   - Subject, if approved.
   - Message preview.
   - Read or unread status.
   - CTA: View Message.
   - 2D: Envelope icons and read-status indicators.
5. Message Feedback Area — Conditional
   - Loading messages.
   - No contact messages.
   - No unread messages.
   - Failed retrieval.
   - CTA: Retry.
6. Message Details Modal — Conditional Overlay
   - Full sender information, where available.
   - Message subject.
   - Complete message content.
   - Read status.
   - CTA: Mark as Read.
   - CTA: Close.
   - Read-status update feedback.
   - Motion: Subtle modal entrance.
     No message deletion, automated email delivery or email reply functionality.
RELEVANT SRS REQUIREMENTS AND EDGE CASES
Treat assumptions and proposed rules as pending, never as approved. Where a requirement is not finalized, show a clearly conditional design placeholder and do not implement or invent the rule.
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

28.12 Contact Message Edge Cases
ID	Scenario	Expected behavior
EDGE-113	Empty contact message	Prevent invalid submission.
EDGE-114	Invalid sender email	Display validation feedback if the email field is approved.
EDGE-115	Repeated submission	Apply duplicate-submission safeguards defined during detailed design.
EDGE-116	Administrator opens a nonexistent message	Display an appropriate missing-record state.
EDGE-117	Already-read message is marked read again	Maintain the read state without error.
EDGE-118	Read-status update fails	Report failure without falsely updating persisted status.
EDGE-119	Unauthorized user requests contact messages	Deny access.

FINAL OUTPUT CHECK
Render only this screen at desktop and mobile reference widths, with tablet adaptation and applicable state variants. Match the section order, component dimensions, exact palette, fonts, imagery and motion above. Use only authorized data and actions. Do not invent sections, colors, structure, features, business rules or destinations. Annotate unsupported effects and unresolved requirements, without changing the design.

===== END PAGE =====