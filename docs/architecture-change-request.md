# Architecture change request — password length and bcrypt

## Owner decision — 5 December 2026

The owner selected **option 2**, authorizing a vetted bcrypt preprocessing
scheme while preserving the 128-character limit and the native Laravel session
architecture. The selected versioned scheme is
`bcrypt(base64(HMAC-SHA-384(password, pepper)))`, with a cryptographically
random pepper of at least 32 bytes kept outside the database and source control.
This follows the [OWASP password storage guidance](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html#pre-hashing-passwords-with-bcrypt).
The digest is 64 ASCII bytes, below bcrypt's limit; bcrypt supplies a unique
salt and a configured work factor of at least 12 for the application. Stored
hashes carry a version marker. Unknown formats fail closed. Do not fall back to
unversioned bcrypt or another secret.

The owner must retain a secure backup of the pepper separately from the SQLite
database. Losing it prevents password verification; changing it requires a
controlled password reset or migration. No usable pepper is committed. The
scheme must be tested and integrated through Laravel's native session guard;
choosing option 2 does not itself mean authentication has been implemented.

## Observed problem and evidence

The locked stack specifies Laravel native authentication with bcrypt
(`architecture.md` §§4.4, 7 and approval record). The owner approved passwords
of 8–128 characters on 5 December 2026. In the installed PHP 8.4 runtime,
`password_hash(..., PASSWORD_BCRYPT)` ignores password bytes after the first 72:
an isolated test hashed 72 `a` characters followed by `x`, and verification
with the same 72 characters followed by `y` returned true. Unicode characters
may occupy more than one byte, so a 72-byte limit is not a 72-character limit.
The test did not use or expose real credentials. Accepting the approved 128
characters with unmodified bcrypt would silently fail to distinguish some
different passwords and does not meet the approved security requirement.

## Locked clause affected

The bcrypt hashing selection and native authentication boundary in
`docs/architecture.md` are locked. No change to password handling or mandatory
dependency may be introduced merely to resolve this conflict without explicit
approval. Account authentication is not implemented while this remains open.

## Impact

| Area | Impact |
|---|---|
| Stack | Any solution must remain compatible with Laravel 13 and PHP 8.4; an alternative hashing algorithm or preprocessing scheme changes the approved password handling. |
| Data | Existing or future password hashes require an identified format and, if changing schemes later, a safe migration strategy. No user table has been migrated yet. |
| Security | Silent bcrypt truncation makes different long passwords equivalent. Preprocessing requires careful, reviewed domain separation and treatment of secrets. |
| Cost | Built-in PHP approaches have no mandatory recurring cost; complexity and maintenance differ. |
| Timeline | Authentication, administrator access and dependent features remain blocked until a decision is recorded and tested. |

## Options

1. **Change the password policy to a 72-byte maximum**, retaining standard
   Laravel bcrypt. Lowest complexity, but changes the newly approved 128
   character policy and must handle multibyte input explicitly.
2. **Approve a vetted bcrypt prehashing scheme** compatible with Laravel
   authentication. Could retain 128 characters but changes password handling,
   requires a documented format, test vectors, security review and migration
   plan, and must not be improvised.
3. **Approve a different Laravel-supported password hash**, after verifying its
   availability and security properties in the locked PHP runtime. Could
   support the approved length but substitutes the locked bcrypt choice and
   requires an architectural amendment.

## Original recommendation and required approval

The owner selected option 2 above. Option 1 would have been the smallest
change to the locked architecture, but it requires changing the approved
password policy. Options 2 and 3 require explicit approval of the precise
password-handling architecture before implementation. The specific option 2
scheme is recorded above for review and implementation.
