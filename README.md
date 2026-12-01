# DonorNexa

Secure, role-based blood donor portal that matches verified hospitals with eligible donors in real time.
Built with Core PHP (PDO), MySQL/MariaDB, HTML5, CSS3 and vanilla JavaScript.

## Requirements

- PHP 8.1 or newer with extensions: `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (photo compression), `session`
- MySQL 8 or MariaDB 10.5+
- Apache with `mod_rewrite` (XAMPP, WAMP or LAMP). Any project folder name works.

## Setup

1. Copy the `DonorNexa` folder to your web root, for example `C:\xampp\htdocs\DonorNexa`.
2. Start Apache and MySQL.
3. Create the database by importing the SQL files in this order (both files drop and recreate `donornexa`):
   ```
   mysql -u root < sql/schema.sql
   mysql -u root < sql/seed.sql
   ```
   Or open phpMyAdmin, run `sql/schema.sql`, then `sql/seed.sql`.
4. Check the database connection in `config/db.php` (host, port, user, password).
5. Check `APP_URL` in `config/app.php`. Set `APP_DEBUG` to `false` for demos where error details should be hidden.
6. Open `http://localhost/DonorNexa/public/`.

Writable folders needed: `public/uploads/` (photos and licences) and `logs/`.

PHP upload limits (`php.ini`): photos can be up to 2 MB, so set `upload_max_filesize = 3M` and
`post_max_size = 8M`. Restart Apache after changing them. Larger requests show a friendly "Upload too large" page.

## Test accounts

Password for every account: **`password`**

| Role     | Email                    | Notes                         |
|----------|--------------------------|-------------------------------|
| Admin    | admin@donornexa.pk       | Full admin module             |
| Hospital | hospital1@donornexa.pk   | Verified, Karachi             |
| Hospital | hospital2@donornexa.pk   | Verified, Lahore              |
| Hospital | hospital5@donornexa.pk   | Pending verification          |
| Donor    | donor01@mail.pk to donor30@mail.pk | Eligible donors      |

## Feature overview

- **Guest:** homepage with live statistics (AJAX), public emergency board (no patient or phone data), blood-group compatibility, registration.
- **Donor:** profile edit with photo upload (JPG/PNG, max 2 MB, renamed, MIME-checked), availability ON/OFF, eligibility and next-eligible date, matched requests with Accept/Decline (AJAX, optional decline reason), donation history and badges (1st, 5th, 10th).
- **Hospital:** registration with licence PDF (pending until verified), request creation with urgency, ranked donor list (phone masked until donor accepts), donation recording (1 or 2 units), mark fulfilled or cancel, blood inventory, donations list.
- **Administrator:** donor records (search, filters, sorting, pagination), dashboard with charts (requests per week, demand vs supply, fulfilment rate), hospital verification with licence viewing, user block/unblock, live donor search, requests, cities, settings (cool-down, age, weight, pool size, critical limit), audit log, CSV reports.

## Business rules (CEP section 4)

- **Compatibility:** data-driven map in the `blood_compatibility` table.
- **Eligibility:** age within the admin-set range, weight minimum, availability ON, active account, cool-down passed. The `v_eligible_donors` view applies these rules.
- **Ranking:** exact group bonus, same-city bonus, days since last donation (capped at 365), response-rate factor. The top-N donors are notified.
- **Critical auto-expansion:** when a critical request has no donor left pending, the pool grows by the configured amount (capped at 50).
- **Concurrency:** accepting a match and recording donations run in PDO transactions with `SELECT ... FOR UPDATE`, locking the request first. Over-allocation is rejected.
- **Auto-expiry:** open requests past their required-by time become `expired`. Unanswered donors receive a "No response" status.
- **Privacy:** donor phone numbers are shown to the hospital only after acceptance. Each reveal is written to the audit log.
- **Anti-misuse:** at most 3 open critical requests per hospital (configurable). Cancelling a request lowers the hospital trust score by 10.
- **Audit trail:** every status change is logged with user, action, old value, new value, IP address and timestamp.

Housekeeping (auto-expiry and expansion) runs at most once a minute, from the front controller.

## Security

- Passwords hashed with `password_hash` and checked with `password_verify`.
- All SQL uses PDO prepared statements. Sort columns are checked against a whitelist.
- CSRF token on every form and JSON endpoint (`X-CSRF-Token` header).
- Output escaped with `htmlspecialchars` through the `e()` helper.
- Role-based access control on every protected page (401, 403, 404 pages).
- Session ID regenerated on login. Session and remember-me cookies are `HttpOnly` and `SameSite=Lax`, and `Secure` on HTTPS.
- "Remember me" uses a random selector and token. Only a SHA-256 hash of the token is stored.
- Login rate limit: 5 failed attempts per email in 15 minutes.
- Uploads: renamed to random names, MIME type checked on the server, size limited. Licence PDFs are served only through an admin-checked route.

## Folder structure

```
DonorNexa/
├── config/        db.php, app.php
├── src/           Core, Models, Repositories, Services, Controllers, Exceptions
├── public/        index.php (front controller), assets/css, assets/js, uploads/
├── templates/     layout.php, partials/, public/, donor/, hospital/, admin/, errors/
├── api/           JSON endpoints (stats, emergencies, respond_match, donor_search, chart_data)
├── sql/           schema.sql, seed.sql
├── logs/          error.log
└── README.md
```

## Known limitations

- Demo-quality email and SMS are not implemented. Notifications are in-app only.
- Licence files are protected by the admin route and an `.htaccess` deny rule. The PHP built-in server does not read `.htaccess`, so use Apache for production.
- Password reset by email is not implemented.
- Charts use inline SVG drawn by `charts.js` (no external chart library).
- Without the GD extension, uploaded photos are validated but stored without compression.

## Code structure notes

- **Interfaces** (`src/Contracts/`): `EligibilityRule`, `RankingStrategy`, `ImageProcessor`.
- **Traits** (`src/Traits/`): `SanitizesInput` (request input helpers), `JsonResponse` (AJAX detection and JSON replies).
- **AJAX status updates:** verify, block/unblock and request close use `data-ajax` forms. The server returns a re-rendered row, so no page reload is needed. Without JavaScript the normal form post still works.
- **Coding style:** PSR-12 checked with PHP_CodeSniffer (`phpcs --standard=PSR12 src`). The entry files `bootstrap.php`, `config/app.php` and `api/respond_match.php` are exempt from the side-effects sniff by design.
