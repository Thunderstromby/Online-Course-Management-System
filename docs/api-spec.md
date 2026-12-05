# NEXORA API specification

Same-origin Laravel web routes use session authentication and CSRF protection.
This document describes implemented contracts, not an independent API server.

## POST /contact — public

Submit `name`, `email`, `subject`, and `message` as a CSRF-protected form.
After trimming, name must contain 2–100 characters, email must be valid and
at most 254 characters, subject 3–150, and message 10–2,000. Email is stored
in lowercase. Successful persistence redirects to the contact page with a
confirmation. Invalid input redirects with errors and safe prior input.
Identical submissions in a rolling 60-second window are rejected with a form
validation error. The endpoint is limited to five requests per minute per IP;
rate-limit failures return 429. No message content or email is written to logs.

## Administrator message retrieval

The administrator message route remains fail-closed until native session
authentication, account eligibility and administrator authorization are in
place. The UI prototype does not constitute an implemented read API.

All other mutation routes currently return 501 or fail closed; their final
contracts must be documented as their prerequisites and conflicts are resolved.
