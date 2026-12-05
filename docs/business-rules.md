# NEXORA business decisions — 5 December 2026

The project owner approved the decisions in the 5 December 2026 implementation
authorization. The technology architecture remains locked. These decisions are
not evidence that a feature has been implemented. When an approved decision
conflicts with the SRS or locked scope, the affected task is isolated below.

## Approved independent contact slice

- A public contact submission requires name (2–100 characters), email (valid,
  maximum 254), subject (3–150), and message (10–2,000). Trim input before
  validation; validate and persist on the server. No email is sent.
- Rate-limit submissions and reject identical submissions within 60 seconds.
  Identical means the same trimmed name, case-normalized email, subject and
  message. Successful responses follow confirmed persistence.
- Administrators may read messages and mark them read. Retrieval remains
  unavailable until administrator authentication and authorization exist.
- The independent contact table may be migrated before identity tables. It
  stores the required fields, a digest for duplicate detection, timestamps,
  and an optional read timestamp; an authorized read actor relationship is
  deferred until the identity schema is reviewed.

## Other approved decisions pending implementation

The owner approved the account lengths and password policy, email/password
administrator provisioning, guest access to published courses, enrollment
and progress lifecycle, 20 MB PDF uploads, authorized PDF viewing/download,
thumbnail limits, search, dashboard formulas, demo content and local security
logging described in the 5 December 2026 authorization. Record the precise
contracts and associated tests as each task is unblocked; do not infer missing
fields or claim functionality exists before implementation.

Account storage uses the owner-approved versioned prehash scheme in
`architecture-change-request.md`. The identity-only migration is reviewed
separately from the unresolved learning-material and category schema. It is
not an implemented registration, login, provisioning or deactivation workflow.

## Conflicts requiring isolation

| Conflict | Existing source | Effect |
|---|---|---|
| PDF-only materials versus required PDF **and text** materials | SRS OBJ-03, STU-07, LRN-02–03, PG-17 | Do not finalize the material schema or remove text support until reconciled. |
| Administrator-managed categories versus existing 21-screen scope and no category CRUD | Permission matrix §3 and architecture §15 | Do not add category routes or pages until scope is reconciled. |
| Student password editing versus excluded password-change UI | Architecture §7 and locked scope | Do not add a password-change screen or workflow until reconciled. |
| Reactivation versus previously excluded UI and permissions | Permission matrix §3.5 and sitemap | Keep reactivation unavailable until its scope is reconciled. |

The above isolates affected tasks; contact submission does not depend on them.
