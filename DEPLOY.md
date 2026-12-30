# Deploying NX Organics to cPanel

Requirements: PHP 8.2+ (8.3 recommended), MySQL, and the PHP extensions
`intl, mbstring, pdo_mysql, zip, gd, fileinfo, curl`.

## 1. Prepare cPanel
1. **Select PHP Version** → PHP 8.3 → enable the extensions above.
2. **MySQL® Databases** → create a database + user → add the user to the database with *All Privileges*.
3. Optional but recommended: **Domains** → set the domain's *Document Root* to `nxorganics/public`.

## 2. Upload
Upload `nxorganics-deploy.zip` to your home folder (not inside `public_html`), then
**File Manager → Extract** into a folder such as `/home/USERNAME/nxorganics`.
The zip already contains `vendor/`, so no Composer is needed.

*If you cannot change the document root*, extract the zip **into `public_html`** instead.
The included root `.htaccess` sends all traffic to `public/` and keeps `.env`, `vendor/` and `storage/` unreachable.

## 3. Configure
1. Copy `.env.cpanel.example` to `.env` (File Manager → Copy/Rename).
2. Edit `.env`: set `APP_URL`, the three `DB_*` values, and the **setup values**:
   `SETUP_TOKEN` (long random string), `ADMIN_EMAIL`, `ADMIN_PASSWORD`.
3. Make sure these folders are writable (permission **775**): `storage/` (recursive) and `bootstrap/cache/`.

## 4. Run setup (in the browser)
Open:

    https://YOURDOMAIN.com/run-setup?token=YOUR_SETUP_TOKEN

The page runs, in order: checks (PHP, extensions, permissions, database) → APP_KEY → database migrations →
storage link → admin panel assets → admin user → clears all caches (nothing is cached on purpose). Every step shows OK / WARN / FAIL.
Fix any red items and reload. On success the setup **locks itself** (`storage/app/setup.lock`).

Then **delete** `SETUP_TOKEN`, `ADMIN_PASSWORD` and `SEED_DEMO` from `.env` (this switches the page off) and sign in at `/admin`.

If the *storage link* step warns (some hosts block symlinks), create it in cPanel Terminal:
`ln -s ../storage/app/public public/storage` (run from the project folder), or copy `storage/app/public` to `public/storage`.

## 5. Go live checklist
- Enable the free SSL certificate (cPanel → SSL/TLS Status → Run AutoSSL), and keep `APP_URL` on `https://`.
- Admin → Settings: business details, logo and favicon, shipping, WhatsApp number.
- Delete `setup.php`, `check_sqlite.php`, `test_*.php` if present.
- Never leave `APP_DEBUG=true` on a live site.

## Troubleshooting
- **`Class "Laravel\Pail\PailServiceProvider" not found`** (or Sail / Collision): a cache file built on a development
  computer was uploaded. In File Manager delete `bootstrap/cache/packages.php` and `bootstrap/cache/services.php`
  (keep `.gitignore`) and reload. This version of the app also deletes those stale files by itself.
  Never upload your own `vendor/` or `bootstrap/cache/*.php` from a development machine; use the vendor folder from this zip.
- **Uploaded images show as broken / 404 on `/storage/...` (built-in images under `/images/` work):** the `public/storage`
  link is missing, which is common on shared hosting. This version serves uploads through a built-in fallback route, so no
  symlink is needed. After uploading new files, **delete `bootstrap/cache/routes-v7.php` and `bootstrap/cache/config.php`**
  (or run `/run-setup?token=...&task=update`). For a read-only report of what is wrong (link, APP_URL, https, document root)
  open `/run-setup?token=YOUR_SETUP_TOKEN&task=diagnose`.
- **Images load but are blocked on https (mixed content):** set `APP_URL=https://yourdomain.com` in `.env`, then clear the caches as above.
- **500 error, blank page:** set `APP_DEBUG=true` in `.env` for one reload to see the message, then set it back to `false`. Check `storage/logs/laravel.log`.
- **Images/uploads missing:** see the storage link note in step 4.

## Updating later
Upload the changed files, add `SETUP_TOKEN` back to `.env`, and open:

    https://YOURDOMAIN.com/run-setup?token=YOUR_SETUP_TOKEN&task=update

(runs migrations and clears all caches). Remove `SETUP_TOKEN` again afterwards.

## Security notes
- `/run-setup` answers **404** unless `SETUP_TOKEN` (20+ chars) is set and correct.
- It never prints passwords or keys, and the first-install task locks itself after success.
- Keep `.env` out of any public repository (it is already git-ignored).

## Order emails

Admin → Settings → **Email Settings**: choose SMTP (host, port, encryption, username, password), the From address, and
the admin address(es) that receive new-order alerts. Use **Send test email** to check it. On cPanel, create a mailbox
(e.g. orders@yourdomain.com) and use `mail.yourdomain.com`, port 465 + SSL (or 587 + TLS). The customer is emailed
only if they typed an email at checkout. Mail errors never block an order (see `storage/logs/laravel.log`).

## Online payments (JazzCash, Easypaisa, Card, bank transfer)

Admin → Settings → **Payment Settings**. Each method has a status badge. A method shows at checkout only when it is
**switched on, fully filled in and verified** - changing any key or the sandbox/live mode removes the verified mark.

1. Get a merchant account: JazzCash (Merchant ID, Password, Integrity Salt) and/or Easypaisa (Store ID, Hash Key).
   Card payments go through one of them: your merchant account must have cards enabled by that provider.
2. In the gateway's portal register the **Return URL** shown on the settings page
   (`https://YOURDOMAIN/payment/jazzcash/return` and `.../payment/easypaisa/return`).
3. Enter the **sandbox** keys, mode = Sandbox, Save, then **1. Check settings** and **2. Run Rs. 10 test payment**
   (use the gateway's test account). Sandbox methods are visible only to you while signed in to the admin.
4. Enter the **live** keys, set mode = Live, Save, run the test payment again (a small real payment), then the method is public.
5. Bank / Wallet transfer needs no gateway: add your account details; customers enter their transaction ID and you press
   **Mark as paid** in Orders once the money arrives.

Notes: online orders keep their stock reserved while unpaid (the customer can retry or switch to Cash on Delivery);
order emails for online payments are sent when the payment succeeds. Easypaisa's final browser return is unsigned, so
those orders are flagged "confirm in Easypaisa portal" in the order. After uploading, run `/run-setup?...&task=update`
(it runs the new migration). Secrets are stored encrypted with APP_KEY - do not change APP_KEY afterwards.
