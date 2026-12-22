# PROGRESS

## Delivered (code)
- MVC structure, router, env config, PDO DB layer, CSRF/validation/auth/upload/mailer/i18n helpers.
- Docker Compose (php-fpm + nginx + postgres) with persistent volumes.
- SQL migrations (core/content/quotes/contacts/logs) and seed (roles/permissions/admin/settings/categories/services/projects/faqs).
- Public pages FR/AR/EN with RTL support, service pages (13), portfolio, about/process/FAQ/legal/privacy/contact, localized 404, sitemap/robots.
- Quote flow: multi-step form, server validation, rate limiting, CSRF, private uploads, DB transaction persistence, confirmation page/reference, notification attempts that do not block persistence.
- Estimator: configurable indicative min/max range (EUR).
- Admin: login/reset, dashboard, quotes (list/detail/status/notes/export CSV/secure attachment download/delete), customers, services CRUD, projects CRUD + image upload/cover/delete, FAQs/testimonials, users, settings, activity logs.
- Utility scripts: migrate/seed/lint/create_admin.

## Test / verification status
- Static PHP lint: **PASS** (`php scripts/lint.php` => "PHP lint OK").
- Docker build/up: **executed** (see commands/output recorded in terminal during this session).
- Migrations/seed: **executed** (see commands/output recorded in terminal during this session).
- HTTP smoke/functional tests and PHPUnit: **partially / pending full run** in this environment; run the commands in README to validate end-to-end.

## Known / next checks
- Confirm quote end-to-end in running container (form submit -> DB row -> attachments stored in `storage/uploads/private/quotes/{id}/` -> admin visible).
- Confirm admin CRUD and permission gates with seeded admin.
- Replace placeholder contact details and change seeded admin password before production.
- Configure SMTP/mail settings if email notifications are required (`MAIL_ENABLED=true`).
