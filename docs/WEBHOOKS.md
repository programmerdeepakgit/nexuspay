# Webhooks — planned

Webhooks are not implemented in this ZIP. Target events: `payment.submitted`, `payment.approved`, `payment.rejected`, `payment.under_review`, `payment_link.created`, `payment_link.disabled`, and `payment_link.enabled`.

The future implementation should sign each delivery with HMAC, include an event ID and timestamp, support replay protection, log delivery attempts and HTTP responses, and provide retry/manual retry. Shared hosting may not provide reliable background workers; scheduled PHP tasks or manual retry may be required and must be documented. A queued event must never be described as delivered until the endpoint response has been recorded.
