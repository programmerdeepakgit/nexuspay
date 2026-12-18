# Developer guide

## Current architecture

- `htdocs/index.php`: public payment checkout and evidence submission.
- `htdocs/admin.php`: single-admin management and manual review.
- `htdocs/status.php`: customer-facing private status lookup.
- `htdocs/receipt.php`: printable merchant receipt for confirmed records.
- `htdocs/media.php`: controlled media delivery.
- `htdocs/includes/bootstrap.php`: configuration, PDO, session, CSRF, shared helpers, analytics extension.
- `htdocs/schema.sql`: base MySQL schema.
- `htdocs/migrations/`: additive schema updates.

## Local development

Use PHP 8.1+, MySQL/MariaDB, PDO MySQL and Fileinfo. Configure local database details in `htdocs/config.local.php` using `htdocs/config.example.php` as a reference. Never commit local credentials.

## Engineering rules

Use prepared statements, server-side validation, output escaping, CSRF protection, random tokens, and protected file delivery. Keep amount values server-authoritative. Any new multi-merchant feature must include ownership checks at the database/action layer, not only hide UI elements.

## API direction

The API described in `PRODUCT_SPECIFICATION.md` is a target design, not an available endpoint in this ZIP. When implemented, API secrets must be stored as hashes, displayed once, kept server-side, and scoped to a merchant. External applications may create links and read authorized statuses; they must not approve payments without merchant authorization.
