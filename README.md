# NEXUS PAY

**Your UPI. Your Payment Links. Your Control.**

NEXUS PAY is an open-source PHP + MySQL application for creating fixed-amount UPI payment links, displaying UPI/QR instructions, collecting customer-submitted references or screenshots, and manually reviewing submissions.

> **Payment transparency:** NEXUS PAY is not a bank, UPI processor, or automatic settlement provider. It does not verify payments from screenshots or UTRs. The merchant must check the funds in their own bank/UPI account before confirming. Never collect a UPI PIN, OTP, banking password, or card credential.

## Current release

This ZIP contains the existing single-admin application plus analytics, private customer status tracking, printable receipts after confirmation, and open-source project resources. It is designed for PHP + MySQL shared hosting, including an InfinityFree-oriented deployment path.

### Included now

- Fixed-amount payment links.
- Link-specific UPI ID, payee name, and QR image.
- Customer name, phone, email, and optional remark.
- UPI app intent links and QR display.
- UTR/reference or screenshot submission (at least one required).
- Manual pending/confirmed/rejected review.
- Payment-link enable/disable.
- Event analytics: visits, checkout starts, submissions, and merchant-confirmed records.
- Private customer payment-status reference.
- Printable merchant receipt after manual confirmation.
- WhatsApp and email prefilled drafts (merchant manually sends).
- Admin audit log records.

See [`docs/FEATURE_STATUS.md`](docs/FEATURE_STATUS.md) for the exact implementation boundary.

## Not included yet

The complete NEXUS PAY 2.0 target includes multi-merchant registration, guest workspaces and recovery, UPI profiles, variable amounts, configurable customer fields, API keys, REST API, webhooks, sandbox mode, team permissions, SMTP delivery, and more. Those are documented in [`docs/PRODUCT_SPECIFICATION.md`](docs/PRODUCT_SPECIFICATION.md) and [`docs/ROADMAP.md`](docs/ROADMAP.md), but are **not implemented in this ZIP**. Do not advertise them as working features.

## Requirements

- PHP 8.1+ recommended (PHP 8.0+ may work)
- MySQL/MariaDB
- PDO MySQL and Fileinfo extensions
- HTTPS for production
- Writable `htdocs/storage/` and subdirectories

## Install on InfinityFree

1. Create a MySQL database in the hosting control panel.
2. Upload the **contents** of `htdocs/` into the hosting account's `htdocs/` directory.
3. Visit `https://YOUR-DOMAIN/install.php` and follow the installer.
4. Use a strong unique administrator password.
5. Sign in at `https://YOUR-DOMAIN/admin.php`.
6. Configure the UPI ID, recipient name, and QR code.
7. Create a payment link and test it with a controlled low-value payment.

For upgrades, back up the database and files first. Preserve `config.local.php` and the existing `storage/` data. See [`docs/INFINITYFREE_DEPLOYMENT.md`](docs/INFINITYFREE_DEPLOYMENT.md).

## Repository structure

```text
.
├── htdocs/                 # PHP application deployed to web root
│   ├── assets/             # CSS and JavaScript
│   ├── includes/           # PDO, session, CSRF and shared helpers
│   ├── migrations/         # Additive SQL migrations
│   ├── storage/            # Protected uploads/logs (never commit real data)
│   ├── admin.php           # Single-admin dashboard
│   ├── index.php           # Public payment checkout
│   ├── status.php          # Customer status lookup
│   └── receipt.php         # Printable confirmed receipt
├── docs/                   # Product spec, guides, roadmap, release copy
├── .github/                # Issue/PR templates and PHP lint workflow
├── CONTRIBUTING.md
├── LICENSE
└── SECURITY.md
```

## Development

1. Install PHP, MySQL, PDO MySQL, and Fileinfo locally.
2. Create a local database.
3. Copy `htdocs/config.example.php` to `htdocs/config.local.php` and fill in local credentials.
4. Keep `config.local.php` untracked.
5. Run the project using a local PHP server or your local Apache/Nginx setup.
6. Run PHP syntax validation:

```bash
find htdocs -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Security

- PDO prepared statements are used for database access.
- State-changing forms use CSRF tokens.
- Customer status references are random and stored as hashes.
- Uploaded evidence is MIME-checked and assigned random filenames.
- Payment evidence must remain private and must only be viewed through authorized routes.
- Keep production credentials, customer data, screenshots, logs, and local config out of Git.

Review [`docs/SECURITY.md`](docs/SECURITY.md) and the repository [`SECURITY.md`](SECURITY.md) before deployment.

## Open source and contributions

NEXUS PAY is released under the MIT License. Read [`CONTRIBUTING.md`](CONTRIBUTING.md), open an issue for major changes, and submit focused pull requests. GitHub setup commands are in [`docs/GITHUB_RELEASE.md`](docs/GITHUB_RELEASE.md).

## Social launch kit

LinkedIn post, X/Twitter post/thread, repository description, and first release notes are in [`docs/SOCIAL_MEDIA_LAUNCH_KIT.md`](docs/SOCIAL_MEDIA_LAUNCH_KIT.md).

## Documentation

- [User guide](docs/USER_GUIDE.md)
- [Developer guide](docs/DEVELOPER_GUIDE.md)
- [Full product specification](docs/PRODUCT_SPECIFICATION.md)
- [Feature status](docs/FEATURE_STATUS.md)
- [Roadmap](docs/ROADMAP.md)
- [API reference (planned)](docs/API_REFERENCE.md)
- [Webhooks (planned)](docs/WEBHOOKS.md)
- [Database/deployment notes](docs/INFINITYFREE_DEPLOYMENT.md)
- [FAQ](docs/FAQ.md)

## License

MIT — see [LICENSE](LICENSE).
