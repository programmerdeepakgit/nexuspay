# API reference — planned

**There is no public REST API in this release.** This document records the intended v1 contract so contributors can implement and review it consistently.

Base URL target: `https://nexuspay.free.nf/api/v1/`

Planned endpoints:

- `POST /payment-links`
- `GET /payment-links`
- `GET /payment-links/{id}`
- `PATCH /payment-links/{id}`
- `DELETE /payment-links/{id}`
- `GET /payments`
- `GET /payments/{id}`
- `POST /webhooks`

Planned controls: server-side API key authentication, hashed secrets, scopes, rate limiting, idempotency keys, pagination, consistent JSON errors, merchant ownership enforcement, and audit logs. No endpoint may automatically approve a payment or expose another merchant's records.
