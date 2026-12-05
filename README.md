# NEXORA — Online Course Management System (OCMS)

University semester project and professional portfolio application. Local-only, zero mandatory
service cost. Technology architecture is **APPROVED AND LOCKED** (see `docs/architecture.md`,
Architecture Approval Record). Business rules remain pending separate approval. The current
application is an incomplete prototype; protected pages and catalog access fail closed.

See `AGENTS.md` for the working contract every agent must follow.

## Locked stack

| Layer | Technology |
|---|---|
| Runtime / framework | PHP 8.4, Laravel 13.x, Composer 2.x |
| Frontend | Blade, Tailwind CSS 4.x, Vite, native JavaScript ES modules |
| Database / ORM | SQLite (`database/database.sqlite`), Eloquent |
| Auth / authorization | Laravel sessions (file driver), bcrypt, middleware/policies/gates |
| Storage | Local private/public filesystem under `storage/app/` |
| Motion / 3D | CSS + Web Animations API + Intersection Observer, Three.js (homepage only) |
| Testing / formatting | PHPUnit, Laravel Pint |
| Deployment | `http://127.0.0.1:8000`, local machine only |

No separate SPA/API server, hosted auth, Redis, workers, Docker, CDN dependencies, paid
services or cloud deployment. See `docs/architecture.md` §12 for deliberately avoided libraries.

## Documentation

- `docs/architecture.md` — approved, locked technical architecture (authoritative).
- `docs/implementation-plan.md` — bounded task plan and approval gates.
- `docs/database.md` — physical design candidate; **not approved for final migration**.
- `docs/srs.md`, `docs/role-permission-matrix.md` — behavior, data and access authority.
- `docs/design.md`, `docs/design-changes.md`, `docs/sitemap.md` — visual authority.
- `docs/stitch-visual-handoff.md` — Stitch export inspection; exports are visual references only.
- `design/` — original Stitch exports; read-only.

## Prerequisites

- PHP 8.4 with `pdo_sqlite`, `sqlite3`, `mbstring`, `curl`, `openssl`, `zip`, `fileinfo`, `gd`,
  `intl`, `bcmath`, `xml`.
- Composer 2.x.
- Node.js 24 LTS and npm.
- Git.

## Setup (once the locked stack is installed)

```bash
cp .env.example .env
composer install
npm ci
php artisan key:generate
touch database/database.sqlite
npm run build
php artisan serve --host=127.0.0.1
```

Open `http://127.0.0.1:8000`.

Do **not** run migrations or seeders until the business-rule/schema approval gates in
`docs/implementation-plan.md` §5 and `docs/database.md` §11 are satisfied. No application
features should be implemented before those gates. The current login and write actions are
placeholders; the UI prototype does not provide real authentication or persistence.

## Local quality checks

```bash
vendor/bin/pint --test
php artisan test
npm run build
git status --short
```

Commit and push after every completed step using `git commit -m "<type>: <short description>"`
with types: `feat`, `fix`, `docs`, `chore`, `perf`, `test`, `refactor`. Never commit `.env`,
the live SQLite database, logs, sessions, private uploads or credentials.
