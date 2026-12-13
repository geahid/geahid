# Week 18 · Campus Ledger

A PHP and MySQL student portal adapted from the [Week 16 security lab](https://github.com/geahid/WST-WEEK16-LAB). Users can register, sign in, change their email and view only the student records assigned to them. Use fictional data only.

| Lesson | Submission | Verification |
|---|---|---|
| 1 · Deployment | [Fresh-clone findings, setup, smoke tests and environment comparison](../DEPLOY.md) | Local rehearsal passed. Apache and TechXP phone checks are pending. |
| 2 · Performance & SEO | [Mobile Lighthouse results, request sizes, individual changes and database measurements](performance.md) | Measured locally with throttling. Live link-preview screenshot pending. |

## Run a private rehearsal

From this `week18` directory, use PHP 8.2+ with PDO MySQL and sessions. Create a dedicated empty MySQL database and import [schema.sql](schema.sql) into it. The schema contains no accounts or student data.

1. Copy `config.example.php` to `config.php`. Set the database connection details and `base_url` to `http://127.0.0.1:8080`. Keep `prefix` empty for the supplied schema. Never commit `config.php`.
2. Run `php publish.php` to generate the installation-specific sitemap. Repeat when the public URL changes.
3. Run `php -S 127.0.0.1:8080 -t public` and open the configured address. The built-in server is for local testing only and ignores Apache compression rules.
4. Register two fictional users and follow the [smoke-test table](../DEPLOY.md#smoke-test-record). A new account has no records until a student is assigned to its user ID.

## Directory guide

- [public/](public/) — the **only** web root. Contains the landing page, account pages, record views, static assets and Apache rules.
- [bootstrap.php](bootstrap.php) and [auth.php](auth.php) — shared configuration, security headers, sessions and database access. Keep above the web root.
- [config.example.php](config.example.php) — settings template without credentials.
- [sitemap.xml](sitemap.xml) and [publish.php](publish.php) — template and command-line generator for the public sitemap.
