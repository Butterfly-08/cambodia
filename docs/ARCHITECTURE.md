# System Architecture & Database ER Diagram

## High-Level Architecture
```mermaid
flowchart LR
    Visitor[Visitor / Devotee Browser] -->|HTTPS| Web[Laravel 13 Blade + Vite]
    Web -->|Hero 3D| Three[Three.js Gopuram Scene / SVG Fallback]
    Web -->|Checkout| OrderSvc[DonationOrderService]
    OrderSvc -->|Server Order| Gateway[PaymentGatewayInterface / SandboxAdapter]
    Gateway -->|Signed Webhook| WebhookCtrl[PaymentWebhookController]
    WebhookCtrl -->|Queued Job| WebhookProc[WebhookProcessorService]
    WebhookProc -->|Confirmed| ReceiptSvc[ReceiptService + DomPDF]
    WebhookProc -->|Email| Mailer[Queued Notifications]
    Admin[Admin / Finance Portal] -->|RBAC + Policies| Ops[Reconciliation & AuditLogger]
```

## Database Entity-Relationship Diagram
```mermaid
erDiagram
    USERS ||--o| DONOR_PROFILES : has
    USERS ||--o{ DONATION_ORDERS : places
    TEMPLES ||--o{ TEMPLE_IMAGES : has
    TEMPLES ||--o{ CAMPAIGNS : hosts
    DONATION_CATEGORIES ||--o{ CAMPAIGNS : categorizes
    CAMPAIGNS ||--o{ DONATION_ORDERS : receives
    DONATION_ORDERS ||--o{ PAYMENTS : has
    PAYMENTS ||--o{ PAYMENT_EVENTS : logs
    DONATION_ORDERS ||--o| RECEIPTS : issues
    DONATION_ORDERS ||--o{ CONSENT_RECORDS : records
    USERS ||--o{ AUDIT_LOGS : triggers
    USERS ||--o{ SUPPORT_TICKETS : submits
```

