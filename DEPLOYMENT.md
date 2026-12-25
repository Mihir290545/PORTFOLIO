# Production Deployment Guide (InfinityFree & Shared PHP/MySQL Hosting)

## 1. Requirements
- **PHP**: 8.2 or higher (with `pdo_mysql`, `fileinfo`, `mbstring`, `json` extensions enabled)
- **Database**: MySQL 8.0+ or MariaDB 10.4+
- **HTTPS**: SSL certificate enabled on your custom domain or subdomain

## 2. Database Setup (phpMyAdmin / Control Panel)
1. Log in to your hosting control panel (e.g., InfinityFree VistaPanel) and create a new MySQL database.
2. Note your **DB Host**, **DB Name**, **DB Username**, and **DB Password**.
3. Open **phpMyAdmin** for that database.
4. Import `database/migrations/001_initial_schema.sql`.
5. Import `database/seeds/001_initial_seed.sql`.

## 3. Environment Configuration
1. Copy `.env.example` to `.env` on your local machine (never commit `.env` to Git).
2. Update production values:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://yourdomain.com`
   - `SESSION_SECURE=true` (once HTTPS/SSL is active)
   - `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - Optional `MAIL_*` settings if SMTP/mail is enabled.

## 4. Manual / ZIP Upload to InfinityFree (`htdocs/`)
InfinityFree does not require Composer or shell access at runtime:
1. Package the project files (excluding `.git/`, `tests/`, `node_modules/`).
2. Upload the project into `htdocs/` (or place private folders one level above `htdocs/` if your hosting plan permits, and place `public/*` inside `htdocs/`).
3. If uploaded directly into `htdocs/`, verify that the root `.htaccess` is present so `.env`, `app/`, `config/`, `database/`, `resources/`, `routes/`, and `storage/` return `403 Forbidden` over HTTP.
4. Ensure `storage/logs/`, `storage/cache/`, `storage/resumes/`, `public/assets/uploads/projects/`, and `public/assets/uploads/profile/` are writable by PHP (`0755` or `0750`).

## 5. First-Time Admin Setup & Resume Upload
1. Visit `https://yourdomain.com/admin/setup` immediately after deployment.
2. Create your administrator account using a strong password (10+ characters, uppercase, lowercase, number, special character).
3. Sign in at `https://yourdomain.com/admin/login`.
4. Go to **Resume PDF** and upload your resume PDF (or redacted public PDF).
5. Go to **Profile Settings** and set your **Canonical Base URL** (`https://yourdomain.com`) and upload your profile photo.
6. Verify project **GitHub Repository URLs** in **Projects** before enabling their GitHub buttons.

## 6. Post-Deployment Security Checklist
- [ ] Confirm `https://yourdomain.com/.env` returns `403` or `404` (never `200`).
- [ ] Confirm `https://yourdomain.com/storage/logs/` returns `403` or `404`.
- [ ] Confirm `APP_DEBUG=false` in `.env`.
- [ ] Confirm `SESSION_SECURE=true` in `.env` over HTTPS.
- [ ] Confirm `/admin/setup` redirects to `/admin/login` after admin creation.
- [ ] Test contact form submission and verify it appears in `/admin/messages`.
- [ ] Test `/resume`, `/resume/view`, and `/resume/download` on desktop and mobile.
