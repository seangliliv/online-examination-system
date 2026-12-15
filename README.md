# Student Online Testing System

A PHP and PostgreSQL application for student, teacher, and administrator accounts, courses, and quizzes.

## Project layout

- `config/` — application bootstrap and runtime configuration
- `db/` — database connection compatibility include and clean schema
- `login/` — registration and login
- `Admin/`, `student/`, `teacher/` — role-specific pages
- `Client/`, `Assets/`, `images/` — public landing page and static assets
- `apache/`, `Dockerfile`, `render.yaml` — container and Render configuration

Existing page paths are retained so current relative links and includes continue to work. The `db/`, `config/`, and `test/` directories are not web-accessible.

## Requirements

- PHP 8.3 with PDO PostgreSQL (or Docker)
- Supabase PostgreSQL or another PostgreSQL 14+ service

Create a Supabase project before deploying. Use the database host and credentials from the project's database settings. The Render blueprint enables TLS with `sslmode=require`. Do not commit credentials.

## Run locally

Create a database, then import the clean schema:

```sh
psql "postgresql://YOUR_DB_USER:YOUR_DB_PASSWORD@YOUR_DB_HOST:5432/postgres?sslmode=require" < db/schema.sql
```

Build and run the web container (Apache is configured to honor the security rules in `.htaccess`):

```sh
docker build -t student-online-testing .
docker run --rm -p 10000:10000 \
  -e DB_HOST=YOUR_DB_HOST \
  -e DB_PORT=5432 \
  -e DB_NAME=postgres \
  -e DB_USER=YOUR_DB_USER \
  -e DB_PASSWORD=YOUR_DB_PASSWORD \
  student-online-testing
```

## Deploy to Render

1. Create a Supabase project and copy its database host, user, password, and connection port.
2. Push this repository to GitHub.
3. In Render, choose **New + → Blueprint**, select the repository, and apply `render.yaml`.
4. Enter the Supabase host, username, and password when prompted. Keep `DB_NAME=postgres`, `DB_PORT=5432`, and `DB_SSL=true` for the standard direct connection.
5. Wait for the deploy and confirm Render's `/health.php` health check succeeds.
6. Create the first administrator directly in the database with a password hash. Generate a hash with `php -r 'echo password_hash("REPLACE_WITH_A_LONG_UNIQUE_PASSWORD", PASSWORD_DEFAULT), PHP_EOL;'`, then insert it:

   ```sql
   INSERT INTO tbl_register (name, email, pwd, type)
   VALUES ('Administrator', 'admin@example.com', 'PASTE_HASH_HERE', 'Admin');
   ```

Public registration only allows Teacher and Student roles. Never set an administrator password in source code or commit it.

## Security and existing data

- Database access uses environment variables and parameterized queries for authentication.
- Passwords are stored as PHP password hashes; sessions use HTTP-only, SameSite cookies and regenerate their ID after authentication.
- The database/configuration directories, sample quiz pages, SQL files, and directory listings are blocked from web access.
- The previous SQL dump contained plaintext passwords and sample account data. It has been removed from the working tree; rotate any credentials that were in that dump, especially if this repository was public. Existing plaintext-password accounts will not work with the new login code. For a live database, back it up and perform a deliberate password-reset migration before deploying; do not import the old dump into production.
- This is a legacy application. Review and harden authorization, CSRF protection, output escaping, and parameterized database queries on the remaining course and quiz workflows before using it with real student data.
