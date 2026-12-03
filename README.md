# FROST — Minecraft Community Website

PHP 8.1+ · MySQL 8 / MariaDB · plain HTML/CSS/JS on the front end (no heavy libraries).
Chosen because it runs on almost every shared host. See "Hosting" below.

## Project layout
```
public/          ← document root (point the domain here)
  index.php      front controller (clean URLs)
  auth/          Discord OAuth2 login / callback / logout
  assets/        css, js, optimised images
  uploads/       admin-uploaded images (scripts blocked)
public/admin/    FROST ADMIN dashboard (owner only)
src/             bootstrap, DB, helpers, integrations (Discord, Minecraft, Kick)
templates/       layout, pages, partials
lang/            ar.php (default, RTL) and en.php
database/        schema.sql
scripts/         install.php (create tables), backup.sh (DB backup)
config/          config.php (reads environment variables only)
```

## 1. Environment variables
Set these in the hosting panel's Environment Variables / PHP settings. Never put them in code.
See `.env.example`.

| Variable | Purpose |
|---|---|
| APP_URL | Public URL, e.g. https://your-domain |
| DB_HOST, DB_NAME, DB_USER, DB_PASS | MySQL connection |
| DISCORD_CLIENT_ID, DISCORD_CLIENT_SECRET | From Discord Developer Portal (secret stays on the server) |
| DISCORD_REDIRECT_URI | `https://your-domain/auth/callback.php` |
| DISCORD_GUILD_ID | Server ID (already set as default) |
| DISCORD_OWNER_ID | Owner's Discord user ID (already set as default) |
| MC_HOST, MC_PORT, KICK_CHANNEL | Defaults; can also be changed from the dashboard |

## 2. Discord setup
1. Discord Developer Portal → New Application → OAuth2.
2. Add redirect URL: `https://your-domain/auth/callback.php`.
3. Copy Client ID and Client Secret into the environment variables.
4. The Server Widget must stay enabled (Server Settings → Widget). It provides member/online counts without a bot.

Admin access is granted only when the Discord user ID equals `DISCORD_OWNER_ID`. Roles and names are ignored, and this is checked on the server for every admin request.

## 3. Install
1. Create a MySQL database and user, then set `DB_*` variables.
2. Run once: `php scripts/install.php` (or import `database/schema.sql` from phpMyAdmin).
3. Open `https://your-domain/admin/` and click "Login with Discord".

## 4. Hosting notes
- The site needs PHP 8.1+ with the `pdo_mysql`, `curl`, `fileinfo`/`gd` extensions. These are standard on shared hosting.
- The Minecraft status check opens a TCP connection to the server port from PHP. Some shared hosts block outgoing non-web ports. If so, status shows "Unknown" instead of a false result.
- Kick has no official public status API. Live status is best-effort; otherwise it shows "unconfirmed" with the channel link.
- Changing domains: only `APP_URL` and `DISCORD_REDIRECT_URI` change, and the redirect URL must be updated in the Discord portal.
- Backup: run `scripts/backup.sh` (needs the DB_* variables) to write compressed dumps outside the web root and keeps the last 14.

## 5. Security checklist (built in)
- Prepared statements (PDO) for all queries.
- CSRF token on every admin form and logout.
- HttpOnly + SameSite cookies; Secure when HTTPS is used; session idle timeout.
- Admin check on the server, based only on the Discord user ID.
- Login rate limit: 5 failed attempts per IP in 15 minutes.
- Uploads validated by real image type and size, stored under random names, and PHP execution blocked in the uploads folder.
- Output escaped everywhere with `e()`.
- Errors are logged, not displayed (unless `APP_DEBUG=1`).

## 6. Deploying on Vercel
Vercel does not run PHP by itself. This project uses the community runtime `vercel-php` (set in `vercel.json`).

1. Import the repo (or upload the folder) in Vercel. Framework preset: "Other". No build command.
2. Use an **external MySQL database** (Vercel cannot host MySQL). Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` to it.
3. Set the other variables from `.env.example` in Project Settings → Environment Variables, using your `*.vercel.app` (or custom) domain for `APP_URL` and `DISCORD_REDIRECT_URI`.
4. Add `https://<your-domain>/auth/callback.php` to the Discord OAuth2 redirect list.
5. Create the tables once: run `php scripts/install.php` locally with the same `DB_*` values, or import `database/schema.sql` into the database.
6. Redeploy.

Vercel-specific behaviour:
- Routing is done by `vercel.json` (`.htaccess` is ignored on Vercel). Entry point: `api/index.php`.
- Sessions are stored in the `sessions` table (`src/session_db.php`) because Vercel instances do not share files.
- The code folder is read-only, so the cache goes to `/tmp` (refreshes after cold starts).
- **Admin image uploads are disabled on Vercel.** Use the shared-hosting setup if you need uploads, or add an external file host (e.g. Vercel Blob) later.
- The Minecraft status check opens a TCP connection; if Vercel blocks it, status shows "Unknown".
