# NEXUS PAY feature status

This file distinguishes code present in this ZIP from the complete target product specification. Do not market roadmap items as already available.

## Available in this ZIP (single-admin application)

| Feature | Status / notes |
|---|---|
| PHP + MySQL application | Present; designed for shared hosting |
| Admin login and password change | Present |
| Create fixed-amount payment links | Present |
| Per-link UPI ID, payee name and QR | Present |
| Customer name, Indian phone, email and remark | Present |
| UPI app intents and QR display | Present; app availability varies by device |
| UTR or screenshot evidence submission | Present; at least one required |
| Manual pending/confirmed/rejected review | Present |
| WhatsApp and email prefilled message drafts | Present; merchant must press Send |
| Payment-link enable/disable | Present |
| Link visit / checkout / submission / confirmed event counts | Present; event counts, not unique visitor analytics |
| Private customer status reference | Present; keep the URL private |
| Printable receipt after confirmation | Present; merchant receipt, not bank-issued |
| Audit log entries for admin actions | Present in the database |
| Additive analytics/status migration | Present |

## Not implemented in this ZIP

- Public multi-merchant registration, email verification, password reset, account deletion, and user sessions.
- Secure persistent guest workspaces, recovery, guest-to-account migration, and guest backups.
- Multiple saved UPI profiles per merchant.
- Variable amounts, presets, min/max validation, custom customer fields, link expiration, and submission caps.
- Multi-merchant dashboards, merchant-level data isolation, customer CRM, and staff/team roles.
- Platform super-admin area and 2FA.
- SMTP delivery and configurable email templates beyond the current prefilled email draft.
- Developer API, API key lifecycle, idempotency, sandbox/test mode, webhooks, retries, and integration SDKs.
- CSV/JSON export, bulk actions, advanced date filters, and full chart dashboards.
- Automated UPI settlement verification.

## Release rule

Only move an item into the available section after the code, database migration, authorization, UI, documentation, and relevant tests are implemented. A UI mockup or roadmap entry is not an implementation.
