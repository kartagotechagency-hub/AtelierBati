# AGENTS.md — Atelier Bâti

## Project
Atelier Bâti is a premium construction/renovation company website and business management platform for Tunisia.
Stack: PHP 8.3 (MVC), PostgreSQL, Nginx, Docker Compose, vanilla JS/CSS.

## Architecture
- `public/` web root (index.php front controller, assets, robots/sitemap endpoints)
- `src/Core/` framework utilities (Router, Database, Controller, View, Auth, CSRF, Validator, I18n, Uploader, Mailer)
- `src/Controllers/` public controllers; `src/Controllers/Admin/` admin controllers
- `src/Models/` domain models (lightweight)
- `src/Repositories/` DB access (PDO, prepared statements)
- `src/Services/` business logic (quotes, notifications, estimator, settings)
- `src/Middleware/` auth/csrf/rate-limit
- `src/Views/` PHP templates (layouts/pages/partials/admin/emails)
- `database/migrations/` SQL migrations (ordered by filename)
- `database/seeds/` seed SQL/PHP
- `lang/{fr,ar,en}/` UI translation arrays
- `storage/uploads/` private uploads (outside public serving; served via authorized route)
- `public/uploads/` only public-safe assets (project images copied/symlinked as needed) — but we prefer serving via controller for private docs; project images stored in `storage/uploads/public` and served through `/media/...` route or directly from `public/uploads` when non-sensitive.

## Conventions
- All DB access via PDO prepared statements. No string interpolation in SQL.
- CSRF token required on all POST forms (`csrf_token` field). Validate in middleware/helper.
- Escape output with `e()` helper (htmlspecialchars UTF-8).
- Passwords hashed with `password_hash()` / verified with `password_verify()`.
- Private attachments (quote docs/photos) stored in `storage/uploads/private/quotes/{id}/` with random filenames; never web-accessible directly. Download via authenticated admin route.
- Public project images stored in `storage/uploads/public/projects/` and exposed via `/media/projects/...` route.
- Translations: DB `*_translations` tables for content; `lang/*.php` for UI strings. Locale from URL prefix `/fr|/ar|/en`.
- RTL: `<html lang="ar" dir="rtl">` when locale is ar; CSS uses logical properties and `[dir="rtl"]` overrides.
- Config from environment variables (`.env` loaded by Core\Config). No secrets in code.
- Currency: TND. Timezone: Africa/Tunis.

## Key commands
- `docker compose up -d --build` — start
- `docker compose exec php php scripts/migrate.php` — run migrations
- `docker compose exec php php scripts/seed.php` — seed demo data + admin
- `docker compose exec php php scripts/create_admin.php` — create admin user
- `docker compose exec php php vendor/bin/phpunit` — tests
- `docker compose exec php php scripts/lint.php` — PHP lint

## Admin
- URL: `/admin` (login `/admin/login`)
- Default seeded admin: `admin@atelierbati.tn` / `Admin@2026!` (change in production; configurable via seed env)

## Notes
- No real company address/phone/registration/testimonials invented. Settings use configurable placeholders.
- Demo projects are labeled "Projet de démonstration / Sample project".
- Quote submissions must persist even if mail/WhatsApp not configured.
