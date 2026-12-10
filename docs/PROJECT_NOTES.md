# Project notes (hand-off for the next session)

**Student:** ISHIMWE PATRICK · 224008353 · Project No. 41 · Online Farm Produce Marketplace
**Stack:** vanilla PHP 8 (MVC, PDO), MySQL, HTML/CSS/JS. Run: `php -S localhost:8000 -t public public/index.php` (XAMPP: `C:\xampp\php\php.exe`).
**Database:** `farm_market` (root, empty password). Import `schema.sql` then `seed.sql`. Demo logins: admin, jean, mukamana, alice, bob / `Password123!`.

## Done
- 5 entities (users, farmers, produce, orders, payments), full CRUD on produce + farmers, order placing/status flow
- Register/login (hashing), roles + ownership checks, CSRF, validation, escaping, error log
- JSON API: live search, async delete, dashboard stats
- Product image upload (add / replace / remove) - needs `migration_add_image.sql` on older DBs
- README.md, docs/TESTING.md (33 test cases)

## Added 2026-12-08: proof of payment (simulated)
- New `payments` table + `Payment` model, `PaymentController`, views `payments/{form,index,receipt}.php`, `payments.js`, `migration_add_payments.sql`.
- Pay now (orders page) -> receipt page (printable). Receipt icon in menu + Home dashboard card. Cancel of a paid order -> payment Refunded.
- Tested with curl across all roles (pay, validation, double pay, 403s, refund) and in a real browser (Chromium via Playwright).
- Test cases 27-33 added to docs/TESTING.md (fill your evidence).

## Added 2026-12-09: branding, receipt, homepage, docs
- Company logo `public/assets/img/logo.svg` (+ favicon) in header, footer, home hero and receipt.
- Proof of payment redesigned: letterhead with logo, watermark, reference bar, buyer / farmer / method blocks, itemised table, print styles.
- Home page: hero, trust points, stats, how-it-works steps, product cards; sticky header and full footer.
- Docs completed: ARCHITECTURE.md (was only 2 lines), new DATABASE.md (ER diagram) and USER_GUIDE.md; README links them.
- Not yet run in a browser/PHP on this side (no PHP in the sandbox) - open the home page and a receipt on your PC to check.

## Verified (2026-12-08, PHP 8.3 + MariaDB 10.11, built-in server, scripted with curl)
- All PHP files pass `php -l`; schema.sql + seed.sql import cleanly; `logs/app.log` stayed empty through every run.
- Passed: register (ok / short password / duplicate), login (ok / wrong password), produce CRUD + validation, ownership 403s,
  live search API, order placing (stock + total snapshot), oversize / zero / negative / non-numeric quantity refused,
  status flow incl. refused Pending->Delivered jump, buyer cancel restores stock, farmer/buyer role limits,
  CSRF 419 (form + API), GET delete refused, delete-with-orders blocked, XSS escaped, async API delete,
  image add / replace / oversize / fake-JPG / remove / delete-cleans-file, no script execution in uploads,
  farmer profile create + validation, admin delete of farmer (no orders) and block when orders exist.
- No code bugs were found, so no source files were changed. Still not tried: a real browser (JS live search UI, image preview,
  CSS/mobile layout) and Apache/XAMPP `.htaccess` rewrites - check those on your PC.

## Still to do (student)
- Fill test evidence, record 2-3 min demo, push to GitHub (`BIT-Y3-G1-224008353-FarmMarket`), add `bemmy2005`, submit on LMS.

## Ideas for next time
- Fix any runtime errors (send `logs/app.log` last line), images for farmer profiles, order/produce pagination, screenshots for README.
