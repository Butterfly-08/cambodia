# Security & Privacy Checklist

- [x] **Server-side source of truth:** Donation amounts, campaign eligibility, and payment confirmation are validated server-side; client redirects never mark an order paid.
- [x] **Cryptographic webhook verification:** `PaymentWebhookController` verifies `X-Webhook-Signature` via `hash_equals` HMAC-SHA256 before queueing.
- [x] **Idempotency:** `donation_orders.idempotency_key` and `payment_events.provider_event_id` prevent duplicate orders, receipts, or totals.
- [x] **No sensitive payment storage:** Raw card numbers, CVV, and UPI PINs are never collected, stored, or logged.
- [x] **Private receipt storage:** Receipt PDFs are stored on `local` disk (`storage/app/private/receipts/...`), served via `ReceiptPolicy` or temporary signed URLs.
- [x] **Privacy-protective defaults:** Anonymous donor display is checked by default; marketing opt-in is unchecked by default; `ConsentRecord` tracks acknowledgements.
- [x] **Admin session & RBAC:** Least-privilege `EnsureUserHasPermission` middleware + `EnforceAdminInactivityTimeout` + `AuditLogger` with secret/PAN redaction.
- [x] **Rate limiting:** Applied to login, password reset, checkout creation, and support forms.

