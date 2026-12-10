# User guide — FarmMarket

**Demo accounts** (password `Password123!`): `admin`, `jean`, `mukamana` (farmers), `alice`, `bob` (buyers).

## Buyer
1. **Register** (role *buyer*) or log in as `alice`.
2. Open **Produce**, use the live search box, click an item and enter the kilograms to order.
3. Open **Orders**. Click **Pay now** on a pending order, choose MTN MoMo, Airtel Money or Card (simulated), and confirm.
4. The **Proof of payment** opens with the FarmMarket logo and a receipt number. Click **Print / save as PDF**.
5. All your receipts are under the receipt icon in the top menu and on the Home dashboard card.
6. A Pending order can be cancelled; if it was paid, the receipt is stamped **REFUNDED**.

## Farmer
1. Register as *farmer* (or log in as `jean`) and save **My profile** first.
2. **Produce → + Add produce**: name, quantity (kg), price per kg and an optional photo (JPG/PNG/WEBP, max 2 MB).
3. In **Orders**, confirm and then mark orders as delivered. Paid orders show their receipt icon.
4. The receipt icon lists **Payments received** for your produce.

## Admin
Log in as `admin`: manage all farmers, produce and orders and view all payments.

## Printing a receipt
Receipt page → **Print / save as PDF** → destination *Save as PDF*. Tick *Background graphics* if your browser asks, so the logo and colours print.

## Troubleshooting
| Problem | Fix |
|---|---|
| Blank page / error | Read the last line of `logs/app.log` |
| "Could not save image" | `public/uploads/produce/` must exist and be writable (`chmod -R 775 public/uploads` on Linux) |
| Receipt/payment pages fail on an old DB | Import `database/migration_add_payments.sql` once |
| Pretty URLs 404 on XAMPP | Enable `mod_rewrite` and `AllowOverride All` for `htdocs` |
