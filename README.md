# Online Examination System

A PHP and PostgreSQL examination portal for administrators, teachers, and students. The interface follows the modern dashboard style of the reference project while keeping this application deployable as a plain PHP container on Render.

## Project layout

- `config/` — application bootstrap and runtime configuration
- `db/` — PostgreSQL connection include and complete schema
- `config/ui.php` — shared responsive portal layout helpers
- `Assets/Style/app.css` — shared portal and authentication UI
- `docs/ROLE_PERMISSIONS.md` — permissions for Admin, Teacher, and Student roles
- `login/` — registration and login
- `Admin/`, `student/`, `teacher/` — role-specific pages
- `Client/`, `Assets/`, `images/` — public landing page and static assets
- `apache/`, `Dockerfile`, `render.yaml` — container and Render configuration

Existing page paths are retained so current relative links and includes continue to work. The `db/`, `config/`, and `test/` directories are not web-accessible.

## Requirements

- PHP 8.3 with PDO PostgreSQL (or Docker)
- Supabase PostgreSQL or another PostgreSQL 14+ service

Create a Supabase project before deploying. For Render, use the **Session pooler** or **Transaction pooler** connection details from Supabase's database settings. The direct `db.<project-ref>.supabase.co` endpoint is IPv6-only in some networks and can be unreachable from Render. The Render blueprint enables TLS with `sslmode=require`. Do not commit credentials.

## Run locally

Create a database, then import the clean schema:

```sh
psql "postgresql://postgres.YOUR_PROJECT_REF:YOUR_DB_PASSWORD@YOUR_POOLER_HOST:6543/postgres?sslmode=require" < db/schema.sql
```

Build and run the web container (Apache is configured to honor the security rules in `.htaccess`):

```sh
docker build -t student-online-testing .
docker run --rm -p 10000:10000 \
  -e DB_HOST=YOUR_POOLER_HOST \
  -e DB_PORT=6543 \
  -e DB_NAME=postgres \
  -e DB_USER=postgres.YOUR_PROJECT_REF \
  -e DB_PASSWORD=YOUR_DB_PASSWORD \
  student-online-testing
```

## Deploy to Render

1. Create a Supabase project and open **Connect** → **Connection string** → **Transaction pooler** (or Session pooler).
2. Push this repository to GitHub.
3. In Render, choose **New + → Blueprint**, select the repository, and apply `render.yaml`.
4. Enter the pooler host, username, and password when prompted. Keep `DB_NAME=postgres`, `DB_PORT=6543`, and `DB_SSL=true`. The pooler username is normally `postgres.<project-ref>`.
5. Wait for the deploy and confirm Render's `/health.php` health check succeeds.
6. Create the first administrator directly in the database with a password hash. Generate a hash with `php -r 'echo password_hash("REPLACE_WITH_A_LONG_UNIQUE_PASSWORD", PASSWORD_DEFAULT), PHP_EOL;'`, then insert it:

   ```sql
   INSERT INTO tbl_register (name, email, pwd, role)
   VALUES ('Administrator', 'admin@example.com', 'PASTE_HASH_HERE', 'Admin');
   ```

Public registration only allows Teacher and Student roles. Never set an administrator password in source code or commit it.
The database defaults omitted roles to `Student`; explicitly set `role` when creating Teacher or Admin accounts directly in Supabase.

## Features

- Administrator dashboard with department, major, subject, teacher, and student management
- Teacher dashboard with subject visibility, examination scheduling, question authoring, enrollment review, and results
- Student dashboard with subject access codes, published examinations, attempts, grading, and result history
- True/false, multiple-choice, and short-answer questions
- PostgreSQL/Supabase persistence with parameterized PDO queries

After importing `db/schema.sql`, create at least one department, major, and subject from the administrator portal. Teachers can then schedule examinations and publish them for enrolled students.

## Security and existing data

- Database access uses environment variables and parameterized PDO queries.
- Passwords are stored as PHP password hashes; sessions use HTTP-only, SameSite cookies and regenerate their ID after authentication.
- The database/configuration directories, sample quiz pages, SQL files, and directory listings are blocked from web access.
- The previous SQL dump contained plaintext passwords and sample account data. It has been removed from the working tree; rotate any credentials that were in that dump, especially if this repository was public. Existing plaintext-password accounts will not work with the new login code. For a live database, back it up and perform a deliberate password-reset migration before deploying; do not import the old dump into production.
- This is a legacy application. Review and harden authorization, CSRF protection, output escaping, and parameterized database queries on the remaining course and quiz workflows before using it with real student data.
