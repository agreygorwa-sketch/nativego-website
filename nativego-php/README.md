# NativeGo — PHP version (XAMPP + MySQL)

A full conversion of the NativeGo Flask application to PHP, so it runs on
XAMPP (Apache + MySQL) with no Python needed. Same routes, same behaviour,
same design (forest green / cream / terracotta) and the same database —
the PHP code talks to the exact same `nativego` MySQL database the Flask
app uses (10 tables, same names and columns).

## What is in here

| Path | What it is |
|---|---|
| `config.php` | PDO MySQL connection, sessions, CSRF, auth, password hashing (bcrypt + Werkzeug pbkdf2 verify with one-way upgrade), flash messages, helpers |
| `includes/header.php`, `includes/footer.php` | Shared public layout (from `base.html`) |
| `includes/admin_header.php`, `includes/admin_footer.php` | Admin sidebar layout (from `admin_base.html`) |
| `index.php`, `discover.php`, `provider.php`, `destinations.php`, `about.php`, `faq.php`, `contact.php`, `login.php`, `signup.php`, `logout.php`, `dashboard.php`, `dashboard-edit.php`, `my-requests.php`, `booking.php`, `favorites.php`, `profile.php`, `for-providers.php`, `safety.php`, `terms.php`, `privacy.php`, `guide.php`, `guide-requirements.php`, `guide-database.php`, `guide-how-it-works.php` | One PHP file per route |
| `admin/` | `index.php` (overview + chart), `users.php`, `providers.php`, `bookings.php`, `messages.php`, `reviews.php`, `reports.php`, `verifications.php` (approve/reject + document download), `activity.php` |
| `views/` | Page bodies, converted from the 35 Jinja2 templates |
| `static/` | `style.css` + the 6 provider photos (`static/images/`) |
| `database.sql` | The 10-table MySQL schema (same as the Flask `SCHEMA_MYSQL`) |
| `uploads/verifications/` | Where provider verification documents land (created automatically) |

## Install on the Mac (XAMPP)

1. Make sure MySQL is running (home MariaDB on port 3306) and the
   `nativego` database already exists with its 10 tables and seed data.
   If it does not exist yet:
   ```
   mysql -u root -e "CREATE DATABASE nativego CHARACTER SET utf8mb4;"
   mysql -u root nativego < database.sql
   ```
   The demo accounts (tourist@demo.co.ke / demo123, david@demo.co.ke /
   demo123, admin@nativego.co.ke / admin123) are already seeded in the
   Mac database — do NOT re-seed them.
2. Copy this whole folder into XAMPP's htdocs, e.g.
   `/Applications/XAMPP/xamppfiles/htdocs/nativego/`.
3. Open `http://localhost/nativego/` in the browser.

No Composer packages, no extensions beyond stock XAMPP PHP (PDO MySQL).

## Configuration

Connection details come from environment variables when set, otherwise
the XAMPP defaults are used:

| Variable | Default |
|---|---|
| `DB_HOST` | `127.0.0.1` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `nativego` |
| `DB_USER` | `root` |
| `DB_PASS` | *(empty)* |

On a hosted MySQL, set those variables (or edit the defaults in
`config.php`). To have contact-form messages emailed as well as saved,
set `RESEND_API_KEY` (and optionally `CONTACT_EMAIL`, default
`agrey.gorwa@strathmore.edu`); without a key, messages are saved to the
database only and the form still works.

## Behaviour kept from the Flask app

- Request lifecycle: pending → accepted/declined → completed → reviewed.
  A review is only meaningful after completion (the Flask code does not
  enforce that gate, and neither does this — same as the original).
- Favourites, provider availability + documents, provider verification
  (approve/reject), user activation and role changes, admin activity log,
  contact messages saved to the database.
- CSRF token on every POST form; login rate limiting (5 failed attempts
  per IP per 5 minutes); passwords hashed with bcrypt; existing demo
  accounts still use their Werkzeug pbkdf2 hashes, which PHP verifies
  with `hash_pbkdf2()` and upgrades to bcrypt on first successful login.
- Prepared statements (PDO) everywhere. Server-side validation mirrors
  the Flask rules (email format, 8+ character passwords, date not in
  the past, guests 1–50, 5 MB / PDF-JPG-PNG document uploads).

## Deliberately left out

- **The contact-email Resend call is wired but inactive** — same as the
  Flask app: it needs a Resend account and API key, which was not set up.
  Messages still save to the database.
- **The guide pages** (`guide.php`, `guide-requirements.php`,
  `guide-database.php`, `guide-how-it-works.php`) are included here
  because the Flask app still has them, even though they were removed
  from the static site. Delete the files if you do not want them.
- **No payments table / M-Pesa** — the Flask app has no payments table
  either (design seam only); nothing to convert.
- **No foreign-key constraints** — same as the Flask app, which enforces
  relations in application code.

## Testing

On this VM the PHP was verified against a scratch SQLite file only
(`DB_DRIVER=sqlite DB_PATH=…`), because the Mac's MySQL is not reachable
from here. The real target is MySQL; the code is written for PDO MySQL
and uses the same table/column names. To test locally against SQLite,
start PHP's built-in server from this folder with:

```
DB_DRIVER=sqlite DB_PATH=/tmp/nativego-test.db php -S 127.0.0.1:8080
```

then open http://127.0.0.1:8080/. That is a verification aid only — in
production the app must run on MySQL (XAMPP).
