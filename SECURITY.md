# Security Policy

## Scope

This repository handles payment instructions and customer-submitted payment evidence. It is not a bank, UPI processor, escrow service, or automatic settlement provider.

## Reporting a vulnerability

Do not publish exploitable details, credentials, customer records, screenshots, or proof-of-concept data in a public issue. Contact the repository maintainer privately through the security contact configured on the GitHub repository. If no private contact is configured, ask for one in a minimal public issue without disclosing the vulnerability details.

## Security expectations

- Never collect UPI PINs, OTPs, banking passwords, card details, or payment authorization secrets.
- A UTR/reference or screenshot is unverified evidence, not proof of settlement.
- Only the merchant should confirm funds after checking their bank/UPI statement.
- Keep screenshots and private customer data outside public web paths and enforce authorization on every download.
- Use HTTPS, secure session cookies, password hashing, CSRF protection, output escaping, PDO prepared statements, upload validation, and rate limiting where the host supports it.
- Do not commit `config.local.php`, database credentials, SMTP credentials, API keys, logs, or customer data.

## Deployment note

Shared hosting capabilities vary. Review `docs/INFINITYFREE_DEPLOYMENT.md` and do not assume background workers, cron, outbound SMTP, or private filesystem paths are available until tested on the actual account.
