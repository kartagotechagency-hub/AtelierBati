# Atelier Bâti

Plateforme web premium (site vitrine + gestion des demandes) pour une entreprise de construction/rénovation en France.

## Stack
- PHP 8.3 (MVC léger, sans framework)
- PostgreSQL 16
- Nginx
- Docker Compose
- HTML/CSS/JS vanilla

## Fonctionnalités
- Site public multilingue **FR / AR / EN** (URLs localisées `/fr`, `/ar`, `/en`, RTL pour l'arabe)
- Pages: accueil, services (liste + détail), réalisations (filtres + détail), à propos, processus, demande de devis, contact, FAQ, estimation indicative, mentions légales, politique de confidentialité, 404
- Demande de devis multi-étapes: validation serveur, CSRF, rate limit, upload sécurisé (PDF/JPG/PNG/WEBP, 5 Mo), enregistrement en base même si l'email/WhatsApp n'est pas configuré
- Back-office `/admin`: tableau de bord, demandes de devis (statuts, notes, historique, export CSV, téléchargement sécurisé des pièces jointes), clients, services, réalisations (upload images), FAQ/témoignages, utilisateurs, paramètres, journal d'activité
- Estimateur indicatif (fourchette min/max configurable) — **non contractuel**
- SEO de base: balises meta/OG/canonical/hreflang, sitemap.xml, robots.txt, pages 404 localisées

## Démarrage rapide (Docker)
1. Copier l'environnement:
   ```bash
   cp .env.example .env
   ```
   (Windows PowerShell: `Copy-Item .env.example .env`)

2. Lancer les services:
   ```bash
   docker compose up -d --build
   ```

3. Lancer les migrations + seed:
   ```bash
   docker compose exec php php scripts/migrate.php
   docker compose exec php php scripts/seed.php
   ```

4. Ouvrir:
   - Site: http://localhost:8080/fr
   - Admin: http://localhost:8080/admin/login

### Compte admin (seed)
- Email: `admin@atelierbati.fr`
- Mot de passe: `Admin@2026!`

> Changez ces identifiants en production (variables `ADMIN_SEED_*` dans `.env` avant seed, ou via le back-office / script).

## Commandes utiles
```bash
docker compose up -d --build
docker compose exec php php scripts/migrate.php
docker compose exec php php scripts/seed.php
docker compose exec php php scripts/create_admin.php "Nom" "email@example.com" "MotDePasseFort"
docker compose exec php php scripts/lint.php
docker compose exec php php vendor/bin/phpunit
```

## Structure
- `public/` — front controller (`index.php`), assets, point d'entrée web
- `src/Core/` — router, DB (PDO), vues, auth, CSRF, validation, i18n, upload, mailer
- `src/Controllers/` — contrôleurs publics et `Admin/`
- `src/Repositories/` — accès données
- `src/Services/` — logique métier (devis, paramètres, estimateur)
- `src/Views/` — templates PHP (layouts/pages/partials/admin)
- `database/migrations/` — migrations SQL ordonnées
- `database/seeds/` — seed
- `lang/` — traductions UI (`fr/ar/en`)
- `storage/uploads/private/` — pièces jointes devis (non publiques)
- `storage/uploads/public/` — images projets (servies via `/media/projects/...`)

## Sécurité (implémentée)
- Requêtes SQL via PDO préparé
- Mots de passe hashés (`password_hash`)
- CSRF sur tous les formulaires POST
- Échappement HTML (`e()`)
- Upload: allowlist MIME/ext, taille max, nom aléatoire, stockage privé pour les documents de devis
- Téléchargement des pièces jointes devis uniquement via route admin authentifiée
- Rate limiting basique sur formulaires publics (contact/devis)
- Secrets via `.env` (non commité)

## Notes importantes
- Les coordonnées (téléphone/WhatsApp/adresse/réseaux) sont des **placeholders configurables** (admin > Paramètres / `.env`). Aucune donnée réelle inventée.
- Les projets du portfolio seed sont marqués **Projet de démonstration / Sample project**.
- L'envoi d'email est désactivé par défaut (`MAIL_ENABLED=false`). Les demandes de devis sont enregistrées en base quoi qu'il arrive.
- WhatsApp utilise un lien `wa.me` configurable (pas d'API).
