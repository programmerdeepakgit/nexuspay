# Changelog

## 2.0.1 — Open-source release preparation

- Retained the existing PHP + MySQL InfinityFree-compatible application.
- Included payment-link event analytics (visits, checkout starts, submissions, merchant-confirmed events).
- Included private customer payment-status tracking links.
- Included printable receipts after manual merchant confirmation.
- Added the full NEXUS PAY 2.0 product specification, feature-status matrix, roadmap, deployment/security/developer documentation, contribution guidelines, MIT license, GitHub templates, and social launch copy.
- Clearly documented that multi-merchant accounts, guest recovery, API/webhooks, developer sandbox, and team permissions are not implemented in this single-admin build.

## 2.0.0 — Existing application baseline

- PHP + MySQL UPI payment-link creation and customer checkout.
- Link-specific UPI ID, payee name, amount, and QR image.
- Customer details and UTR and/or screenshot submission.
- Manual admin review and WhatsApp/email draft links.
