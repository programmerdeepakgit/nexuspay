# Contributing to NEXUS PAY

Thanks for considering a contribution. NEXUS PAY is an open-source PHP + MySQL UPI payment-link collection project. Contributions should preserve the lightweight shared-hosting deployment path unless a change is explicitly proposed as an optional adapter.

## Before you start

1. Read `README.md`, `docs/PRODUCT_SPECIFICATION.md`, `docs/FEATURE_STATUS.md`, and `docs/SECURITY.md`.
2. Search existing issues before opening a new one.
3. For a major feature, open an issue first and describe the user problem, data model changes, hosting impact, and security implications.
4. Do not include real customer data, payment screenshots, UPI credentials, database credentials, SMTP passwords, API secrets, or production configuration in issues or pull requests.

## Development setup

- PHP 8.1+ recommended
- MySQL/MariaDB
- PDO MySQL and Fileinfo PHP extensions
- HTTPS for realistic checkout testing

Create a local database, copy `htdocs/config.example.php` to `htdocs/config.local.php`, and fill in local-only credentials. Never commit `config.local.php`. Follow the installation instructions in `README.md`.

## Contribution rules

- Keep PHP/MySQL as the core stack for the InfinityFree-compatible edition.
- Use PDO prepared statements for database queries.
- Escape output with the shared `e()` helper.
- Protect state-changing forms with CSRF validation.
- Enforce ownership and authorization on every private resource as multi-user features are introduced.
- Validate uploads by MIME type, size, and generated filename; never trust the original filename.
- Do not expose payment evidence through public URLs.
- Never auto-approve a UTR or screenshot. Approval requires a merchant to verify funds in their own bank/UPI account.
- Do not collect UPI PINs, OTPs, banking passwords, card credentials, or other payment authorization secrets.
- Keep migrations additive. Do not drop existing user data during upgrades.
- Do not add non-working buttons, fabricated analytics, fake payment success, or unimplemented feature claims.
- Document any feature that requires cron, SMTP, external services, or hosting capabilities not guaranteed by InfinityFree.

## Pull request checklist

- [ ] Explain the problem and solution.
- [ ] Keep the change focused and backward-compatible where possible.
- [ ] Add/update SQL migrations without destructive data loss.
- [ ] Validate all inputs server-side.
- [ ] Check authorization, CSRF, XSS, upload safety, and error handling.
- [ ] Update README/docs/changelog.
- [ ] Run `php -l` on changed PHP files.
- [ ] State exactly which tests were run and which were not.
- [ ] Include screenshots for meaningful UI changes, with all private data removed.

## Commit style

Use clear messages such as `feat: add merchant UPI profiles`, `fix: validate payment amount server-side`, `docs: clarify InfinityFree deployment`, or `security: protect evidence downloads`.

By submitting a contribution, you agree that it may be distributed under the repository's MIT License.
