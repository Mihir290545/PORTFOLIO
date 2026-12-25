# MIHIR PORTFOLIO

Full-stack developer portfolio for **Mihir Raval** (`PHP Developer | Backend Developer | Full Stack Developer`), built with **PHP 8.2+ (OOP MVC + Service/Repository layers)**, **MySQL / MariaDB (PDO)**, **HTML5**, **CSS3**, and **Vanilla JavaScript (ES6+)** with zero frontend framework dependencies.

## Features

- **Public Portfolio**: Home, About, Skills, Projects, Project Details, Experience, Resume, Contact, and Custom 404 page.
- **Theme Switcher**: Respects system `prefers-color-scheme` on first visit and persists visitor preference in `localStorage`.
- **Resume Viewer & Download**: Dedicated `/resume` page with embedded PDF preview, open-in-new-tab, and download endpoints (`/resume/view`, `/resume/download`) backed by secure storage outside the public webroot.
- **Contact Management**: Server-side validated, CSRF-protected, rate-limited contact form stored in MySQL (`contact_messages`) with optional configurable email notifications.
- **Private Admin Dashboard (`/admin`)**:
  - One-time `/admin/setup` route available only when no administrator exists (strong password required, permanently disabled afterward).
  - Login rate limiting & account lockout, session regeneration, `password_hash` / `password_verify`.
  - CRUD for Projects (with screenshot uploads), Skills & Categories, Experience, Social Links, Profile Settings, Resume PDF upload/replacement, Message inbox (read/unread/archive/delete), and Password change.
- **REST-Style Public API**: `/api/portfolio`, `/api/projects`, `/api/projects/{slug}`, `/api/skills`, and `POST /api/contact`.

## Local Setup

1. Copy `.env.example` to `.env` and configure your local MySQL credentials.
2. Create the database and import schema + seed data:
   ```sql
   CREATE DATABASE mihir_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Import `database/migrations/001_initial_schema.sql` and `database/seeds/001_initial_seed.sql`.
3. Start the PHP development server:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
4. Visit `http://127.0.0.1:8000/admin/setup` to create your initial administrator account.

## Running Tests

```bash
php tests/run_tests.php
php tests/http_smoke_test.php
```

See [DEPLOYMENT.md](DEPLOYMENT.md) for InfinityFree and shared PHP/MySQL hosting instructions.
