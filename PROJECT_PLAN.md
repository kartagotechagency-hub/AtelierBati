# PROJECT_PLAN.md — Atelier Bâti

## 1. Project analysis (initial state)
- Working directory: `C:\Users\utilisateur\desktop\batiment`
- Initial state: **empty** (no existing HTML prototype, no source files).
- Action: build the full application from scratch while honoring the spec (including backup rule — nothing to back up). A premium static prototype is not required since none exists; the production app itself will embody the design.

## 2. Product scope
Premium construction/renovation platform for Tunisia ("Atelier Bâti"): public marketing site + portfolio + advanced quote system + admin backoffice + multilingual (fr/ar/en) + chatbot + budget estimator.

## 3. Architecture
- **Pattern:** lightweight MVC (front controller) in PHP 8.3, no framework.
- **Routing:** custom router mapping `/{locale}/{slug...}` and `/admin/...`. Locale defaults to `fr`.
- **DB:** PostgreSQL 16, SQL migrations, PDO repositories.
- **Rendering:** PHP templates with layout inheritance; shared design system CSS.
- **Auth:** session-based, bcrypt, roles/permissions, CSRF, rate limiting.
- **Uploads:** private storage under `storage/uploads/private` served via authorized controller; public project images under `storage/uploads/public` served via `/media/` controller.
- **I18n:** URL locale prefix + DB translation tables for content + `lang/*.php` for UI strings. RTL for Arabic.
- **Mail:** PHP mail()/SMTP wrapper; failures logged but never block quote persistence.
- **Chatbot:** rule-based JS widget + small PHP endpoint for FAQ/service data.
- **Estimator:** JS UI + PHP endpoint using admin-configurable rates from `settings`.

## 4. Data model (main tables)
users, roles, permissions, role_permissions, password_reset_tokens,
customers, contact_messages,
services, service_translations, categories, category_translations,
projects, project_translations, project_images,
quote_requests, quote_request_services, quote_attachments, quote_status_history, quote_notes,
faqs, faq_translations, testimonials, testimonial_translations,
settings, activity_logs, email_notifications.

## 5. Public pages
/ (-> /fr), /{locale} home, /services, /services/{slug}, /realisations, /realisations/{slug},
/a-propos, /processus, /devis, /contact, /faq, /politique-confidentialite, /mentions-legales, /404.
/media/projects/{file} (public images). /estimation (estimator page/section).

## 6. Admin modules
Dashboard, Quotes (list/detail/status/notes/export), Customers, Services, Projects, Content (pages/FAQ/testimonials), Users/roles, Settings, Activity logs. Auth: login/logout/forgot-password (token flow).

## 7. Implementation phases
1. Foundation: Docker, config, core (DB/router/view/auth/csrf/i18n/validator/uploader), migrations, seed.
2. Public site: layout/design system, all pages, home sections, SEO.
3. Services & portfolio: catalog (13 services) + project gallery/filters/detail + admin CRUD.
4. Quotes: multi-step form, uploads, persistence, notifications, admin workflow/export.
5. Admin: dashboard, customers, content, users, settings, logs.
6. i18n/RTL: full fr/ar/en, language switcher, localized metadata.
7. Chatbot + estimator (configurable rates).
8. Tests, lint, security hardening, docs, final verification.

## 8. Key decisions / assumptions
- No real company coordinates/registration/testimonials invented; all configurable in Settings with neutral placeholders.
- Demo portfolio items seeded but clearly labeled "Projet de démonstration".
- WhatsApp is a configurable `wa.me` link (no API dependency). Email via SMTP config; skipped gracefully if unset.
- Composer used only for PHPUnit autoload/dev; app has no runtime Composer dependency (works even without composer install via simple autoload). `composer.json` included.
- Nginx + PHP-FPM containers; Postgres 16.
- File uploads: images jpg/png/webp, docs pdf; max 5MB each, max 10 files; random names; MIME checked.

## 9. Risks / blockers
- Docker build/tests require Docker Desktop running.
- No existing prototype to preserve (noted).
- Email/WhatsApp are environment-dependent; handled gracefully.
