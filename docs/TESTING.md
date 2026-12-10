# Test plan — FarmMarket (224008353)

Run after `schema.sql` + `seed.sql`. Fill the **Result / evidence** column (screenshot name or ✔) as you test.

| # | Type | Test | Expected | Result / evidence |
|---|---|---|---|---|
| 1 | Happy | Register buyer `carol`, valid data | Redirect to login, "Account created" | |
| 2 | Failure | Register with 5-char password / mismatched confirm | Rejected client- and server-side with messages | |
| 3 | Failure | Register with existing username `alice` | "Username already taken." | |
| 4 | Happy | Login `alice` / `Password123!` | Home, flash "Welcome back, alice." | |
| 5 | Failure | Login with wrong password | Generic "Invalid username or password." | |
| 6 | Happy | Farmer `jean` adds produce "Onions" 100 kg @ 400 | Appears in `/produce.php` | |
| 7 | Failure | Add produce with price 0 or empty name | Form re-renders with errors and old values | |
| 8 | Happy | Farmer edits own produce price | List shows new price | |
| 9 | Failure (authz) | `jean` opens `/produce-form.php?id=4` (belongs to mukamana) | 403 Forbidden | |
| 10 | Happy | Type "tom" in search box | Grid filters without reload; Network shows `/api/produce?q=tom` | |
| 11 | Happy | `alice` orders 10 kg Carrots | Order #N Pending, total = 10×500 = 5,000; stock 110 kg | |
| 12 | Failure | `alice` orders more kg than stock | "Only X kg in stock." and no order created | |
| 13 | Happy | `jean` confirms then delivers the order | Status badge changes; invalid jump (Pending→Delivered) is refused | |
| 14 | Happy | `alice` cancels her Pending order | Status Cancelled; stock restored | |
| 15 | Security | POST `/produce-delete.php` without `_csrf` (curl) | HTTP 419 | |
| 16 | Security | Open `/produce-delete.php?id=1` via GET | 303 redirect, nothing deleted | |
| 17 | Failure | Delete produce that has orders | Friendly "has orders" message, row kept | |
| 18 | Happy | Admin deletes a farmer with no orders | Farmer removed | |
| 19 | Security | Visit `/orders.php` logged out | Redirect to login | |
| 20 | Security | Enter `<script>alert(1)</script>` as produce name | Shown as text, no alert (escaped) | |
| 21 | Happy | Farmer adds produce with a small JPG | Thumbnail on list, home and detail pages; file saved in `public/uploads/produce/` | |
| 22 | Happy | Edit produce and upload a new image | New image shown; old file removed from the folder | |
| 23 | Happy | Edit produce, tick "Remove current image" | Image disappears, card shows no picture | |
| 24 | Failure | Upload a `.txt` / `.pdf` file renamed to `.jpg` | "Image must be JPG, PNG or WEBP." and nothing saved | |
| 25 | Failure | Upload an image larger than 2 MB | "Image is too large (max 2 MB)." | |
| 26 | Happy | Delete produce that has an image | Row and image file both deleted | |
| 27 | Happy | `alice` opens Orders, clicks **Pay now** on order #2, picks MTN MoMo, enters `0788123456`, confirms | Redirect to receipt with "PAID" stamp, receipt no. `FM-...`, amount 7,000; menu icon count goes up | |
| 28 | Failure | Pay with MTN MoMo and an empty / invalid phone | "Enter the mobile money number (9-15 digits)." and no payment saved | |
| 29 | Failure | Pay the same order twice (second POST / reopen `/payment.php?order=2`) | Second attempt refused or redirected to the receipt; still one payment | |
| 30 | Security (authz) | `bob` opens `/payment.php?order=2` or POSTs a payment for it | 403 Forbidden, no payment created | |
| 31 | Security (authz) | `mukamana` (not the seller) opens `/receipt.php?id=1`; logged-out user opens any receipt | 403 / redirect to login; `jean` and admin can open order 1's receipt | |
| 32 | Happy | Click the receipt icon in the menu, then the icon on one row | Payments list, then that receipt; **Print / save as PDF** opens the print dialog | |
| 33 | Happy | Buyer cancels a paid Pending order | Receipt now stamped REFUNDED and the payment shows Refunded | |

