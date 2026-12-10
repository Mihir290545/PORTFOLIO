# Mihir Raval — Full Stack Developer Portfolio

A clean, responsive full-stack developer portfolio built with **React 19**, **Vite 6**, **Custom CSS3** (light & dark themes), **PHP 8.2+**, and **MySQL (PDO)**.

## Tech Stack

- **Frontend:** React 19, Vite 6, JavaScript (ES6+), Lucide Icons, Custom CSS with CSS Custom Properties
- **Backend:** Native PHP 8.2+ REST endpoints (`backend/api/`) with PDO prepared statements, CSRF tokens, origin verification, honeypot filtering, and DB-backed rate limiting
- **Database:** MySQL / MariaDB (`backend/database/schema.sql`), with an optional `DB_DRIVER=sqlite` local fallback for environments without a running MySQL service

## Project Structure

```text
├── index.html                    # Root HTML, SEO/OG metadata, zero-flash theme bootstrap
├── package.json
├── vite.config.js                # Vite dev/preview proxy (/api -> http://127.0.0.1:8000)
├── .env.example                  # Safe environment template (no real secrets)
├── public/
│   ├── .htaccess                 # Apache security headers, /api routing & SPA fallback
│   ├── favicon.svg
│   ├── images/
│   │   ├── mihir-raval.jpg       # Developer portrait
│   │   └── projects/             # Project screenshots & previews
│   └── resume/
│       └── Mihir_Raval_Resume.pdf
├── src/
│   ├── components/               # Header, ThemeSwitcher, SectionHeading, ProjectShowcaseCard, CaseStudyDrawer, NotFoundPage
│   ├── data/                     # portfolioData.js & projectsData.js
│   ├── hooks/                    # useThemePreference, useActiveSection, useScrollReveal
│   ├── sections/                 # HeroSection, AboutSection, SkillsSection, ProjectsSection, TrajectorySection, ContactSection, FooterSection
│   ├── services/                 # contactService.js (validation, CSRF & API client)
│   ├── styles/                   # design-tokens.css, base.css, layout.css
│   ├── App.jsx
│   └── main.jsx
├── backend/
│   ├── api/                      # csrf-token.php, contact.php, health.php
│   ├── config/                   # env.php, database.php
│   ├── database/                 # schema.sql
│   ├── helpers/                  # security.php, rate_limiter.php
│   └── router.php                # Router for PHP built-in development server
└── tests/
    ├── frontend.test.mjs         # Node test runner suite (validation, assets, verified links)
    └── backend_test.php          # PHP backend security, SQLi, CSRF & rate-limiter suite
```

## Local Development Setup

### 1. Install Frontend Dependencies

```bash
npm install
```

### 2. Configure Environment Variables

Copy `.env.example` to `.env` and fill in your local configuration:

```bash
cp .env.example .env
```

### 3. Configure Database (MySQL or Portable SQLite)

Start MySQL (e.g. via XAMPP Control Panel) and import `backend/database/schema.sql`:

```bash
mysql -u root < backend/database/schema.sql
```

*(If MySQL is not running locally, set `DB_DRIVER=sqlite` in `.env` so PHP initializes `backend/storage/portfolio.sqlite` via PDO automatically.)*

### 4. Start PHP Backend & Vite Frontend

Terminal 1 (PHP API server):

```bash
php -S 127.0.0.1:8000 backend/router.php
```

Terminal 2 (Vite dev server):

```bash
npm run dev
```

Visit `http://localhost:5173`. Requests to `/api/*` are proxied to `http://127.0.0.1:8000`.

## Testing & Production Build

```bash
# Run frontend unit & asset integrity tests
npm test

# Run PHP backend validation & security tests
php tests/backend_test.php

# Build production bundle into dist/
npm run build
```

## Deployment Notes

1. Run `npm run build` to generate the optimized bundle in `dist/`.
2. **Apache / PHP + MySQL hosting** (XAMPP, VPS, shared hosting):
   - Deploy the contents of `dist/` (including `.htaccess`) to your document root (`htdocs/` or `public_html/`).
   - Deploy `backend/` alongside it, import `backend/database/schema.sql` into MySQL, and configure `.env` with production DB credentials, `IP_HASH_SECRET`, and `ALLOWED_ORIGINS`.
   - `.htaccess` blocks direct web access to `backend/config/`, `backend/database/`, `backend/helpers/`, and `backend/storage/`.
3. **Static-only hosting** (Vercel, Netlify, GitHub Pages):
   - Static hosts do not execute PHP/MySQL natively. Host `backend/` on a PHP-capable server and set `VITE_API_BASE` at build time, or rely on the UI's direct `mailto:` fallback when the PHP API is unavailable.
