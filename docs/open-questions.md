# NEXORA — Open Questions (prototype UI stage)

Status: OPEN. These items must not be resolved by the prototype UI. Components render a neutral
unavailable placeholder until an explicit owner decision is recorded here.

| ID | Question | Prototype behavior | Source |
|---|---|---|---|
| OQ-UI-01 | What is the approved progress formula and zero-unit behavior? | Progress renders "unavailable"; no percentage is displayed. | `docs/architecture.md` §22; `docs/role-permission-matrix.md` §3.13 (OQ-14) |
| OQ-UI-02 | Which administrator dashboard metrics are approved and from which records? | Stat cards render "—" (unavailable), never zero or demo numbers. | `docs/role-permission-matrix.md` §3.15 (OQ-17) |
| OQ-UI-03 | Are guests allowed to browse the catalog and course details? | Public routes are viewable in the prototype; access policy is unresolved and must be denied until approved. | `docs/sitemap.md`; `docs/architecture.md` §15 |
| OQ-UI-04 | What are the approved contact message fields and details? | Contact form shows only the four sitemap fields, marked proposed where applicable. | `docs/role-permission-matrix.md` §3.14 (OQ-16) |
| OQ-UI-05 | What is the approved PDF access method and size limit? | No PDF embed, download or limit is shown. | `docs/role-permission-matrix.md` §3.10 (OQ-13); `docs/database.md` §11 |
| OQ-UI-06 | Which student profile fields are editable? | Prototype form shows name and email only, pending approval. | `docs/role-permission-matrix.md` §3.5 (OQ-06) |
| OQ-UI-07 | What is the approved administrator identifier? | Login uses a generic identifier field; no credential value is supplied. | `docs/architecture.md` §22 |
| OQ-UI-08 | Are charts required anywhere? | No charts are implemented. If added later, each must state period, unit and source and be marked illustrative while using fixtures. | `docs/sitemap.md`; `docs/design-system.md` §5 |

Fixture data under `frontend/src/fixtures/` is **visual-only sample data**. It is replaced by a
single switch in `app/Support/PrototypeData/DataSource.php` during feature wiring (Section 24).
No fixture value is a requirement, a real record or an approved calculation.
