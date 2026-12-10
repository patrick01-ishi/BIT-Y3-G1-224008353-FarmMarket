# Database design — `farm_market`

Five tables in Third Normal Form (3NF). Create with `database/schema.sql`, demo data in `database/seed.sql`.

## Entity relationship diagram
```mermaid
erDiagram
    USERS   ||--o| FARMERS  : "has profile"
    FARMERS ||--o{ PRODUCE  : "sells"
    PRODUCE ||--o{ ORDERS   : "is ordered in"
    USERS   ||--o{ ORDERS   : "places (buyer)"
    ORDERS  ||--o| PAYMENTS : "is paid by"
```

## Tables
**users** – `user_id` PK · `username` UNIQUE · `email` UNIQUE · `password_hash` · `role` (admin/farmer/buyer) · `created_at`
**farmers** – `farmer_id` PK · `full_name` · `phone` · `location` · `user_id` FK→users (UNIQUE, CASCADE)
**produce** – `produce_id` PK · `farmer_id` FK→farmers (CASCADE) · `name` · `quantity_kg` (≥0) · `price_per_kg` (>0) · `available` · `image_path` (nullable)
**orders** – `order_id` PK · `produce_id` FK→produce (RESTRICT) · `buyer_id` FK→users (RESTRICT) · `quantity_kg` (>0) · `total` · `status` (Pending/Confirmed/Delivered/Cancelled) · `created_at`
**payments** – `payment_id` PK · `order_id` FK→orders (UNIQUE, RESTRICT) · `method` (MTN MoMo/Airtel Money/Card (simulated)) · `payer_phone` · `amount` · `reference` UNIQUE · `status` (Paid/Refunded) · `paid_at`

## Design decisions
- `orders.total` is a deliberate **price snapshot** (quantity × price at order time) so later price edits do not rewrite history; `payments.amount` copies it at payment time.
- `RESTRICT` on orders/payments protects history: produce or farmers that already have orders cannot be hard-deleted.
- `UNIQUE(order_id)` on `payments` guarantees one payment (one receipt) per order.
- No card numbers are stored; payments are simulated.

## Migrations for older databases
`migration_add_image.sql` (product photos) and `migration_add_payments.sql` (proof of payment) — run once each.
