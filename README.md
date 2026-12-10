# Online Farm Produce Marketplace ("FarmMarket")

**Student:** ISHIMWE PATRICK · **Reg. No.:** 224008353 · **Project No.:** 41 (Group 1)
**Repo name:** `BIT-Y3-G1-224008353-FarmMarket` · **Collaborator:** `bemmy2005`

Farmers list produce; buyers order by the kilogram (payment is simulated). Built with vanilla PHP 8 (MVC, PDO),
MySQL, HTML5/CSS3 and vanilla JavaScript — no frameworks — following the Day 1–10 SPMS tutorial architecture.

## Database (5 entities, 3NF)
| Table | Key columns |
|---|---|
| `users` | user_id (PK), username (UQ), email (UQ), password_hash, role (admin/farmer/buyer), created_at |
| `farmers` | farmer_id (PK), full_name, phone, location, user_id (FK→users, UQ) |
| `produce` | produce_id (PK), farmer_id (FK→farmers), name, quantity_kg, price_per_kg, available, image_path |
| `payments` | payment_id (PK), order_id (FK→orders, UQ), method, payer_phone, amount, reference (UQ), status (Paid/Refunded), paid_at |
| `orders` | order_id (PK), produce_id (FK→produce), buyer_id (FK→users), quantity_kg, total, status |

`orders.total` is a deliberate price snapshot (quantity × price at order time) so later price edits do not rewrite history.

## Setup
1. Requirements: PHP 8.1+ with `pdo_mysql`, MySQL/MariaDB 10.4+.
2. Create the database (creates `farm_market`, then seeds it):
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
3. DB credentials come from environment variables (defaults in brackets): `DB_HOST` [127.0.0.1], `DB_PORT` [3306],
   `DB_NAME` [farm_market], `DB_USER` [root], `DB_PASS` [empty]. See `.env.example`.
4. Run (choose one):
   - **XAMPP/Apache:** copy this folder to `C:\xampp\htdocs\`, start Apache + MySQL, import `database/schema.sql` then `database/seed.sql` in phpMyAdmin, and open <http://localhost/BIT-Y3-G1-224008353-FarmMarket/>. Requires `mod_rewrite` (enabled by default in XAMPP) and `AllowOverride All` for `htdocs`.
   - **PHP built-in server:** `php -S localhost:8000 -t public public/index.php` and open <http://localhost:8000>.

**Demo accounts** (password for all: `Password123!`): `admin` (admin), `jean` and `mukamana` (farmers), `alice` and `bob` (buyers).

## Routes
| Route | Purpose | Access |
|---|---|---|
| `/` | Home + live stats | all |
| `/register.php`, `/process-registration.php` | Register (buyer/farmer), `password_hash()` | guest |
| `/login.php`, `/process-login.php`, `/logout.php` | Session login/logout, `password_verify()` | all |
| `/produce.php`, `/produce-show.php?id=` | List + live search, details | all |
| `/produce-form.php`, `/produce-save.php`, `/produce-delete.php` | **Full CRUD on produce** | owner farmer / admin |
| `/farmers.php`, `/farmer-form.php`, `/farmer-save.php`, `/farmer-delete.php` | **Full CRUD on farmers** (create/edit own; admin edits/deletes any) | see code |
| `/orders.php`, `/order-save.php`, `/order-status.php` | Place order (buyer), list, status updates | role-based |
| `/payment.php?order=`, `/payment-save.php` | **Pay for an order** (simulated: MTN MoMo / Airtel Money / card) | buyer, own orders |
| `/receipt.php?id=` | **Proof of payment** (printable / save as PDF) | buyer, the seller farmer, admin |
| `/payments.php` | List of proofs of payment (the receipt icon in the menu) | role-based |
| `GET /api/produce?q=` | **JSON live search** | all |
| `POST /api/produce/delete` | Async delete (JSON + `X-CSRF-Token`) | owner / admin |
| `GET /api/dashboard` | JSON counters | all |

## How to upload a photo for each product
The photo upload is built into the produce form (one photo per product).

1. Log in as a **farmer** (e.g. `jean` / `Password123!`) or as `admin`. Buyers cannot add or edit produce.
2. A farmer needs a profile first: click **My profile** and save it. Without a profile, "Add produce" redirects you there.
3. Open **Produce** and click **+ Add produce** (to add a photo to an existing product, click **Edit** on its card instead).
4. Fill in the name, quantity and price, then click **Choose file** under *Product image* and pick a JPG, PNG or WEBP photo (max 2 MB). A preview appears under the button.
5. Click **Save**. The photo now shows on the Home page, the Produce list and the product details page.

**Change or remove a photo:** click **Edit** on the product. Choose a new file to replace the photo, or tick *Remove current image* to delete it, then **Save**.

**If the upload fails**
- *"Image must be JPG, PNG or WEBP"* or *"too large"*: use a smaller or supported file type.
- *"Could not save image"*: the folder `public/uploads/produce/` must exist and be writable. On Windows/XAMPP this is normally fine; on Linux run `chmod -R 775 public/uploads`.
- Existing database created before images were added: import `database/migration_add_image.sql` once.

## Product images
Farmers/admin can add, replace or remove a product image on the produce form. Rules: JPG/PNG/WEBP only, max 2 MB,
type checked from the real file content (`finfo`) and `getimagesize`, saved under `public/uploads/produce/` with a random
filename (never the user's filename). Old files are deleted on replace/remove/delete. If you imported an older schema,
run `database/migration_add_image.sql` once.

## Proof of payment
After ordering, a buyer clicks **Pay now** (Orders page), picks MTN MoMo, Airtel Money or Card, and confirms. The payment is **simulated**:
no real money moves and no card details are collected or stored. The app creates a receipt number (`FM-YYYYMMDD-XXXXXX`) and shows a
printable **Proof of payment** page (use *Print / save as PDF*). The receipt icon in the top menu (with a count of paid receipts), the card on the
Home dashboard and the icon on each paid order all open it. Buyers see their own receipts, farmers see payments for their produce, admin sees all.
A paid order that is cancelled gets its receipt stamped **REFUNDED** (stock is returned as before). Existing database? Run `database/migration_add_payments.sql` once.

## Business rules
- Buyers order produce; the stock row is locked in a transaction (`SELECT … FOR UPDATE`), stock is decremented, and the item becomes unavailable at 0 kg.
- One payment per order (UNIQUE `order_id`); a cancelled order cannot be paid; only the buyer who placed the order can pay it.
- Status flow: `Pending → Confirmed → Delivered`; `Cancelled` from Pending/Confirmed returns stock. Buyers may only cancel their own Pending orders; the produce's farmer or admin does the rest.
- A produce item or farmer that already has orders cannot be hard-deleted (FK `RESTRICT`) — a friendly message suggests marking it unavailable.

## Security checklist
`htmlspecialchars()` on all output (`View::e`) · PDO prepared statements with `EMULATE_PREPARES=false` · CSRF token on every POST and API mutation (HTTP 419) · server-side validation (`Validator`) · `password_hash`/`password_verify` · `session_regenerate_id` on login · HttpOnly/SameSite cookies · role + ownership checks · POST-only mutations · generic login error · errors logged to `logs/app.log`, never shown · security headers.

## Documentation
[`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) · [`docs/DATABASE.md`](docs/DATABASE.md) · [`docs/USER_GUIDE.md`](docs/USER_GUIDE.md) · [`docs/TESTING.md`](docs/TESTING.md) · [`docs/PROJECT_NOTES.md`](docs/PROJECT_NOTES.md)

## Tests
See [`docs/TESTING.md`](docs/TESTING.md) — 33 test cases (happy + failure paths) with a column for your evidence.

## Layout
```
public/index.php (front controller)   src/{Config,Controllers,Models,Services,Support,Views}
public/assets/{css,js,img}               database/{schema.sql,seed.sql}      docs/   logs/
```
