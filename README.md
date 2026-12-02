# GoldRateAPI.in

A live gold, silver and platinum rate API product for India, built in core PHP and MySQL.

- **Two rate types:** `spot` (Bullion Spot Rate) and `mcx` (MCX Exchange Rate). All rates **exclude GST**.
- **Source:** the master API at `api.2ndcode.com/metal-rate`. Two client keys are registered there: the spot key has the Lalji switch ON, the MCX key has it OFF. The master's code is never changed.
- **Fully automatic:** mobile OTP sign-up creates a free API key instantly (1,000 hits/month). It also includes:
  - a dashboard with usage, keys, domain lock and a code generator (PHP, JS, Python, Flutter, cURL and widget)
  - Razorpay upgrades
  - an admin panel

## Install (Hostinger)

1. Upload all files to the domain's `public_html`.
2. Create a MySQL database and user in hPanel. Then import `database.sql` with phpMyAdmin.
3. Copy `config.sample.php` to `config.php` and fill in:
   - `db`: the database name, user and password
   - `upstream.key_spot`: the master API key with Lalji ON
   - `upstream.key_mcx`: the master API key with Lalji OFF
   - `sms`: MSG91 `authkey` and `template_id`, **or** `provider => 'http'` with your SMS URL (use the `{mobile}` and `{otp}` placeholders)
   - `admin.password_hash`: generate it with `php -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"`
   - `razorpay`: leave this blank until the gateway is approved. Until then, the Upgrade buttons open WhatsApp.
4. Make sure `storage/cache` and `storage/logs` are writable (755).
5. Enable SSL for the domain. `.htaccess` forces HTTPS, removes `www` and removes `.php` from URLs.
6. Submit `https://goldrateapi.in/sitemap.xml` in Google Search Console.

## Razorpay (when approved)

- Put `key_id` and `key_secret` in `config.php`.
- Webhook URL: `https://goldrateapi.in/api/pay/webhook.php`. Events: `payment.captured` and `order.paid`. Put the webhook secret in `config.php`.

## API

```
GET https://goldrateapi.in/api/v1/rates?type=spot|mcx|both
Header: X-API-Key: gra_xxxxxxxx
```

Plans and limits live in the `plans` table, so you can change prices and limits there without touching the code.

## Structure

```
index.php, live-gold-rate.php, pricing.php, docs.php     public SEO pages
login.php / signup.php                                    OTP login + auto key
dashboard/                                                user dashboard
admin/                                                    admin panel (/admin)
api/v1/rates.php                                          the paid product endpoint
api/demo.php                                              live board on own pages only
api/pay/                                                  Razorpay create / verify / webhook
widget.js                                                 embeddable website widget
includes/                                                 core (config, db, rates, auth, layout)
storage/                                                  cache + logs (not web accessible)
```
