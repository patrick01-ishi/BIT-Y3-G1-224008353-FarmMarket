# Architecture — FarmMarket (224008353)

## 1. Overview
FarmMarket is a vanilla PHP 8 MVC application (no frameworks) backed by MySQL/MariaDB through PDO.

```
Browser ──► public/index.php (front controller, match router)
            │
            ├─► Controller (src/Controllers)   reads request, checks role/ownership + CSRF
            │      ├─► Validator (src/Services)    server-side validation
            │      └─► Model (src/Models)          PDO prepared statements ──► MySQL
            └─► View (src/Views)                  escaped HTML (View::e) ──► Browser
```

Async path: `produce-live.js` / `dashboard.js` → `FM.api()` (fetch + `X-CSRF-Token`) → `Api\*Controller` → `Response::json()` envelope `{ok, data | error}`.

## 2. Folder structure
| Folder | Purpose |
|---|---|
| `public/` | Web root: `index.php`, `.htaccess`, `assets/{css,js,img}`, `uploads/produce/` (product photos) |
| `public/assets/img/` | Company logo (`logo.svg`) and favicon (`favicon.svg`) |
| `src/Config/` | `Database.php` (PDO connection from env vars) |
| `src/Controllers/` | `Home`, `Auth`, `Produce`, `Farmer`, `Order`, `Payment` + `Api/{Produce,Dashboard}` |
| `src/Models/` | `User`, `Farmer`, `Produce`, `Order`, `Payment` |
| `src/Services/` | `Validator.php` |
| `src/Support/` | `Auth`, `Csrf`, `Security`, `Flash`, `Upload`, `Url`, `View`, `Response`, `Logger`, `ErrorHandler`, `autoload` |
| `src/Views/` | `layouts/{header,footer}`, `home`, `auth`, `produce`, `farmers`, `orders`, `payments/{form,index,receipt}` |
| `database/` | `schema.sql`, `seed.sql`, `migration_add_image.sql`, `migration_add_payments.sql` |
| `docs/` | This documentation set |
| `logs/` | `app.log` (errors are logged, never shown to users) |

## 3. Request lifecycle
1. Apache `.htaccess` (or the PHP built-in server router) sends every non-file request to `public/index.php`.
2. The front controller starts a hardened session, registers the error handler, sends security headers and resolves the path with `Url::path()`.
3. A `match` expression maps the path (e.g. `/receipt.php`) to a controller method.
4. The controller calls `Auth::require()`, enforces role/ownership, validates input and calls the model.
5. `View::render()` wraps the page in `layouts/header.php` and `layouts/footer.php`.

## 4. Roles and access
| Role | Can do |
|---|---|
| Guest | Browse home, produce, farmers; register; login |
| Buyer | Place orders, cancel own Pending orders, pay own orders, view own receipts |
| Farmer | Manage own profile and produce, confirm/deliver orders for own produce, view payments received |
| Admin | Everything, including editing/deleting any farmer or produce and viewing all payments |

## 5. Main modules
- **Authentication** – `password_hash` / `password_verify`, `session_regenerate_id` on login.
- **Produce & Farmers** – full CRUD, live search (`GET /api/produce?q=`), image upload via `Support\Upload` (MIME check with `finfo`, random file names).
- **Orders** – stock row locked with `SELECT … FOR UPDATE`; `orders.total` is a price snapshot; status flow `Pending → Confirmed → Delivered`, `Cancelled` returns stock.
- **Payments (simulated)** – one payment per order, receipt number `FM-YYYYMMDD-XXXXXX`, printable **Proof of payment** carrying the FarmMarket logo; cancelling a paid order marks it **Refunded**.

## 6. Security measures
Output escaping (`View::e`) · PDO prepared statements (`EMULATE_PREPARES=false`) · CSRF token on every POST and API mutation (HTTP 419) · server-side validation · role and ownership checks (403) · POST-only mutations · HttpOnly/SameSite cookies · upload validation · security headers · errors logged to `logs/app.log`.

## 7. User interface and branding
- Company logo: `public/assets/img/logo.svg` (green sprout-in-basket mark); used in the site header, footer, home hero, product placeholders, favicon and the proof-of-payment letterhead and watermark.
- Colours: forest green `#1f3d2b`, leaf green `#2e8b57`, harvest gold `#f2c94c`. Styles live in `public/assets/css/style.css` (responsive, with print rules for the receipt).
- No external fonts, CDNs or images, so the app works offline.

## 8. Deployment
- **XAMPP:** copy the folder to `htdocs`, import `database/schema.sql` then `database/seed.sql`, open `http://localhost/BIT-Y3-G1-224008353-FarmMarket/`.
- **Built-in server:** `php -S localhost:8000 -t public public/index.php`.
- Database settings come from environment variables (see `.env.example`).

## 9. Related documents
[`DATABASE.md`](DATABASE.md) · [`USER_GUIDE.md`](USER_GUIDE.md) · [`TESTING.md`](TESTING.md) · [`PROJECT_NOTES.md`](PROJECT_NOTES.md) · [`../README.md`](../README.md)
