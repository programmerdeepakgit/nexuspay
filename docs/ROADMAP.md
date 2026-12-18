# Product roadmap

The roadmap expands the existing single-admin payment-link application into the complete NEXUS PAY 2.0 platform described in `PRODUCT_SPECIFICATION.md`.

## P0 — Protect and stabilize the current release

- Review session hardening, login throttling, CSRF coverage, upload storage isolation, and evidence-download authorization.
- Add duplicate UTR detection and a review warning without auto-rejecting legitimate records.
- Add payment CSV export with private fields protected by admin authorization.
- Add link expiry and submission limits with server-side enforcement.
- Add a proper landing page, privacy policy, terms, and accessible mobile checkout.

## P1 — Single-merchant usability

- Multiple saved UPI profiles and immutable per-link UPI snapshots.
- Fixed and variable amount modes, presets, minimum/maximum validation.
- Configurable customer fields and checkout branding.
- Search, date/status filters, customer history, and daily analytics.
- Merchant notes, verification reasons, and immutable status-change history.
- SMTP notifications with explicit test-send and delivery diagnostics.

## P2 — Multi-user and guest workspaces

- Registered merchant accounts with verified email, password reset, session management, data export, and deletion.
- Guest workspaces with high-entropy recovery credentials and exportable backups.
- Secure guest-to-account migration with deduplication.
- Merchant ownership on every table and authorization check on every query/action.
- UPI profile management and merchant-level dashboard isolation.

## P3 — Developer platform

- Versioned REST API with hashed secret keys, scopes, revocation, rate limits, pagination, and idempotency.
- Server-side API examples for PHP, Python Flask, and JavaScript frontend + PHP backend.
- Signed webhooks, event IDs, delivery logs, replay protection, retry controls, and manual retry.
- Clearly isolated sandbox mode with unmistakable simulated labels and no path to mark real payments as paid.

## P4 — Teams and platform operations

- Team invitations and role-based permissions (owner, finance reviewer, read-only analyst).
- Least-privilege access to submissions; only owners can edit UPI/payment settings.
- Platform moderation, abuse reports, system health, retention policies, and admin audit trails.
- Optional two-factor authentication where the deployment environment supports it.

## InfinityFree compatibility gates

Before shipping SMTP, cron retries, webhooks, background processing, or private file storage, test them on the target hosting account. If the free host cannot provide a reliable capability, document a manual or external-worker alternative. Never silently claim delivery or execution.
