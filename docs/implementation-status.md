# NEXORA implementation status

## 5 December 2026 — contact submission

- The owner approved the required contact fields, validation limits, rate limit
  and duplicate-submission guard. The SRS conflicts involving learning-material
  types and new category, password and reactivation workflows are isolated in
  `business-rules.md`.
- The contact-only migration, validated public POST, atomic duplicate guard
  and safe persistence feedback are implemented. Tests use in-memory SQLite
  and temporary files; no live database was migrated for verification.
- Verification: `php artisan test` (13 tests, 62 assertions),
  `php vendor/bin/pint --test`, and `npm run build` passed. The build retains
  the existing local asset resolution and Three.js chunk-size warnings.
- Administrator message retrieval and read-state updates remain blocked until
  native authentication, account eligibility and administrator authorization
  have been implemented and tested. The complete vertical slice is therefore
  **not complete**.
- The complete candidate schema and remaining API contracts still need the
  requested SRS consistency review. No other placeholder routes have been
  promoted to working endpoints.
- **UNPROVEN:** browser submission and persistence across a real application
  restart, concurrent duplicate submissions using separate SQLite connections,
  administrator retrieval, and production deployment.

## Authentication blocker — bcrypt password length

The owner selected option 2 in `architecture-change-request.md`: keyed
HMAC-SHA-384 preprocessing followed by bcrypt, with a separate local pepper
and versioned storage. Authentication and administrator retrieval remain
unimplemented pending integration, secret provisioning and security tests.

The identity-only SQLite migration and guarded user model are implemented and
tested independently. They provide role constraints, unique normalized email,
versioned password-hash storage and a session-version field; they do not make
login, registration, deactivation or existing-session invalidation operational.
SQLite's non-ASCII normalization limitation is recorded in `database.md`.
