# Week 18 · Campus Ledger deployment

**Local rehearsal passed; public release pending.** [Application](week18/) · [Performance and SEO evidence](week18/performance.md)

The [Week 17 handoff](https://github.com/geahid/WST-WEEK17-LAB/blob/main/DEPLOY.md) identifies the [Week 16 student app](https://github.com/geahid/WST-WEEK16-LAB/tree/d757f211450ec9413d1696885d5d2d2682bc5aab) and the TechXP domain `2450114.techxp.me`. It does **not** establish a working Week 18 URL. No changes were made to that host or its existing records. This is a separate copy in the profile repository, not a change to the other lab repositories.

## Lesson 1 · Fresh clone and portability

| Finding | Resolution in `week18/` |
|---|---|
| First clean clone of `95786e0` contained only the profile README. The separate Week 18 repository was empty. | Adapted the working account and record pages from the Week 16 source. Excluded vulnerable demos, attacker exercises and diagnostic pages. |
| The app required a private config but supplied no example. | Added an ignored `config.php`, committed example and PDO bootstrap outside the web root. |
| The original SQL selected a fixed database and created `members` and `items`; the PHP queried `users` and `students`. | Exported the two matching empty table definitions, including account lockout fields, ownership key and index. No database selection or data in the export. |
| Styles pointed to a fixed Week 16 folder, includes depended on the current directory and guest redirects assumed a nested page. | `__DIR__` for files; `base_url` for links, assets, redirects, cookie path and sitemap. Lowercase application filenames. |
| Record pages forced errors on, cookies forced Secure off, and the dashboard printed the session identifier. | One `debug` switch, HTTPS-derived cookie settings, no displayed session ID. All POST forms validate a session token. |

### Track A · Reproduce in a new folder

Use PHP 8.2+ with PDO MySQL and sessions, MySQL with InnoDB, and a dedicated empty database. Prefer a supported MySQL release for deployment. From the source checkout, use an **empty sibling destination**:

```sh
git clone --no-local . ../week18-rehearsal
cd ../week18-rehearsal/week18
cp config.example.php config.php
```

1. Create a database and a dedicated application user. Import `schema.sql` with an administrative account in phpMyAdmin or `mysql -u "$DB_ADMIN" -p "$DB_NAME" < schema.sql`. Grant the application only the reads and account inserts/updates it needs. Do not import over existing tables.
2. Fill in `dsn` (host or socket, database and charset), `user`, `secret` and the absolute `base_url` matching the browser address. Leave `prefix` empty for this schema. Set `debug` only for private development. Do not commit the file.
3. Run `php publish.php` after setting the URL. It renders `sitemap.xml` into `public/`. Point a dedicated Apache virtual host's document root at `public/`, or link its empty `htdocs` to that directory. Never expose the checkout itself. For a PHP-only rehearsal use `php -S 127.0.0.1:8080 -t public` with the matching HTTP origin. That server does not process Apache rules.
4. Run the table below with invented names and reserved `.invalid` emails. Register two users; in the empty test database assign one synthetic student to each via phpMyAdmin using their actual `users.id` values. Delete the fixtures, students first, after testing.

- [x] Second no-local clone at `dea3711`, private config created from that clone's example, clean Git status, independent `tracka` database, schema import and sitemap generation. PHP 8.5.12 served an `htdocs` link to `public/` with MySQL 5.7.29 isolated on a Unix socket. No working-folder app files copied. PHP lint passed.
- [x] Schema-only export via MySQL `SHOW CREATE TABLE` after resetting synthetic data. The `mysqldump` executable was unavailable. To repeat with the lesson tool on an empty schema: `mysqldump -u "$DB_ADMIN" -p --no-data --skip-add-drop-table --skip-comments "$DB_NAME" users students > schema.sql`. Review before committing.
- [x] Local warning proof below. Tracked app files contain no drive paths, fixed local web roots or database credentials. Password field names and hashing functions are expected.
- [ ] Confirm Apache modules and overrides on XAMPP or an equivalent Apache installation. The local proxy is not Apache evidence.

### Track B · TechXP release gates

Use the **same tested revision** as Track A. The existing domain may serve other coursework: use a dedicated site root or subdomain, not an overwrite of the existing site.

- [ ] Back up the existing release and database privately. Confirm the site root, PHP version/extensions, restricted log location and ability to store files above the document root. Stop if the hosting layout cannot keep private files outside it.
- [ ] Create an isolated database and least-privilege account. Import the data-free schema through the panel; remove any staged SQL file. If the panel requires a prefix, apply it to both table names and the foreign-key reference **in the import copy** and set the matching `prefix`. Do not alter existing Week 17 tables.
- [ ] Issue and verify the TLS certificate and renewal; configure HTTP → HTTPS at the host. Set server-level error display off, logging on, and directory listing off. Check even startup errors are private.
- [ ] Upload only `public/` contents, including `.htaccess`, into the document root. Put `auth.php`, `bootstrap.php` and a new private `config.php` immediately above it. Set the real HTTPS `base_url`, `debug=false`, and host-supplied database settings. Render and upload the matching sitemap (render locally with the public URL and blank database settings if the host lacks CLI access).
- [ ] Before opening access, verify warning logging, HTTPS redirects, Secure/HttpOnly/SameSite cookies, security headers, lockout after three failures, no accessible SQL/config/logs, and compression. Remove all temporary probes and test accounts before launch.
- [ ] Walk each row below from a phone over mobile data using temporary synthetic fixtures in a restricted test window. Remove those fixtures, verify removal, then record the final HTTPS URL, date, device and results. Capture a chat preview of the **public home only**.
- [x] **Local performance budget:** cold mobile home ≤ 30,000 transferred bytes, LCP ≤ 2.5 s, CLS ≤ 0.10, Lighthouse performance and SEO ≥ 90, and no more than one student-list SELECT per request. [Measured results](week18/performance.md).
- [ ] Repeat the budget on HTTPS and save the live report. If a gate fails, keep access restricted, restore the previous release and configuration, and restore a verified backup only if a database change needs reversal.

### Smoke-test record

| Journey / expected result | A · local HTTP | B · phone HTTPS |
|---|---|---|
| Home, links, getting-started guide, generated sitemap | Pass | Pending |
| Guest requests nested records → login | Pass | Pending |
| Register two fictional accounts; reject duplicate email | Pass | Pending |
| Reject incorrect sign-in; valid sign-in opens dashboard | Pass | Pending |
| Empty list, then only assigned student visible | Pass | Pending |
| Own detail succeeds; another owner's and malformed IDs return 404 | Pass | Pending |
| Missing email-change token → 403; valid change works | Pass | Pending |
| GET logout → 405; POST ends session; dashboard requires login | Pass | Pending |
| Sign in again using updated email, log out and remove fixtures | Pass | Pending |

### Warning proof

In the private rehearsal only, a temporary page loaded the bootstrap, called `trigger_error('week18-check', E_USER_WARNING)` and printed `OK`. With `debug=false` the response was `OK` and the private server log contained `PHP Warning: week18-check in …/public/warn.php on line 1`. With `debug=true` the browser response also contained the warning. Restored false, checked again and removed the page. For Track B repeat **only the false case** under restricted access, record the redacted log line and response, then delete the probe. Never enable debug publicly.

### A vs B · differences and causes

| Area | A | B and cause / verification needed |
|---|---|---|
| `.htaccess` | PHP's built-in server ignores Apache directives. A separate local gzip proxy supplied compression. | Pending. On staging compare `style.css` with `Accept-Encoding: gzip` before and after enabling the rule, bypassing caches. Check `Content-Encoding` and `Vary`; an unchanged compressed result may come from the host/CDN. Verify `mod_filter`, `mod_deflate` and `AllowOverride FileInfo` before attributing it to this file. |
| Table naming | Fresh import uses `users` and `students`. | Week 17's panel inspection found `wst_school__users` and `wst_school__students` because that installation uses a namespace. This is prior evidence, not a Week 18 runtime result. Verify the new import separately. |
| HTTPS and session cookies | HTTP test origin; Secure disabled by the configured scheme. | Pending. The HTTPS config should enable Secure and HSTS; verify the redirect and actual response headers. |

No other live behavior was observed. Do not treat the expected differences as completed phone tests.
