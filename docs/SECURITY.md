# Security and payment handling

NEXUS PAY currently collects payment instructions and customer-submitted evidence for manual review. It does not process or settle UPI payments and does not independently verify bank transactions.

## Required operational safeguards

- Never request/store UPI PINs, OTPs, banking passwords, card numbers, or account credentials.
- Treat UTRs and screenshots as unverified claims until the merchant checks their bank/UPI statement.
- Keep screenshots in protected storage and authorize every read; never expose raw upload paths.
- Keep production config and credentials out of Git.
- Use HTTPS and strong unique administrator credentials.
- Keep PHP patched and disable verbose production error display.
- Back up database and uploaded evidence securely; define retention and deletion rules.
- Avoid collecting customer information that is not needed for the payment.

## Before multi-merchant release

Add explicit merchant ownership to all records, enforce ownership in every read/write/export/download, add role checks, rate limits, account recovery safeguards, and tests for cross-merchant access. The present single-admin application must not be represented as a multi-tenant SaaS platform.
