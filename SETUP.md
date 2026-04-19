# Meridian Crypto Tracker — Setup Guide

A Laravel 12 mini-capstone with live price tracking (CoinGecko), queued emails, PDF reports with QR codes, role-based access, and a modern crypto dashboard with charts.

## Prerequisites

- **PHP 8.2+** with the `gd` extension enabled (required by `simple-qrcode`)
- **Composer**
- **Node.js** (for Breeze asset build)
- **MySQL** (via XAMPP) or SQLite
- A database created in phpMyAdmin called `meridian_tracker` (if using MySQL)

## Step 1 — Create the Laravel 12 project

```bash
composer create-project laravel/laravel meridian-tracker "^12.0"
cd meridian-tracker
```

## Step 2 — Configure `.env`

Edit `.env`:

```env
APP_NAME="Meridian Tracker"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=meridian_tracker
DB_USERNAME=root
DB_PASSWORD=

# Queue driver — required so emails dispatch to a queue worker
QUEUE_CONNECTION=database

# Mail: log driver prints emails to storage/logs/laravel.log
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@meridian.test"
MAIL_FROM_NAME="Meridian Tracker"
```

## Step 3 — Install packages

```bash
composer require spatie/laravel-permission
composer require barryvdh/laravel-dompdf
composer require simplesoftwareio/simple-qrcode "~4"
composer require laravel/breeze --dev
```

If the QR package errors about `ext-gd`, open `C:\xampp\php\php.ini`, find `;extension=gd` and remove the `;`, save, restart your terminal.

## Step 4 — Install Breeze (auth scaffolding)

```bash
php artisan breeze:install blade --no-interaction
```

This will automatically install and compile npm assets.

## Step 5 — Publish Spatie permissions config

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

## Step 6 — Copy project files

Extract `meridian-crypto-tracker.zip` and copy everything from the extracted `crypto-tracker/` folder into your `meridian-tracker/` project folder, **overwriting when prompted**.

## Step 7 — Generate key and link storage

```bash
php artisan key:generate
php artisan storage:link
```

## Step 8 — Create the queue tables

Laravel 12 ships with the `jobs` table migration already in the default skeleton, but we need to confirm it's there and add the `failed_jobs` migration:

```bash
php artisan queue:table
php artisan queue:failed-table
```

If those say "already exists", that's fine — skip to the next step.

## Step 9 — Migrate & seed

```bash
php artisan migrate:fresh --seed
```

You should see output about creating roles, 10 coins (with CoinGecko IDs), and 3 demo users.

## Step 10 — Fetch live prices for the first time

```bash
php artisan coins:update-prices
```

This hits CoinGecko, populates real prices, 24h changes, market caps, volumes, and 7-day sparklines. You should see `✓ Updated 10 coin(s) from CoinGecko.` If it fails, you either don't have internet or the CoinGecko API is rate-limited (rare, but wait a minute and retry).

## Step 11 — Run the app (three terminals)

You now need **three terminals** running in parallel:

**Terminal 1 — Web server:**
```bash
php artisan serve
```

**Terminal 2 — Queue worker** (processes the emails):
```bash
php artisan queue:work
```

**Terminal 3 — Scheduler** (runs `coins:update-prices` every 2 minutes):
```bash
php artisan schedule:work
```

> On Windows, if you don't want a third terminal running all the time, you can skip the scheduler and just click the **"Refresh Prices"** button on the dashboard when you want fresh data.

Open http://localhost:8000 and log in.

## Demo Accounts

| Role   | Email                | Password  |
|--------|----------------------|-----------|
| Admin  | admin@example.com    | password  |
| Trader | trader@example.com   | password  |
| Viewer | viewer@example.com   | password  |

Log in as `trader@example.com` — it's pre-seeded with 5 sample transactions so the dashboard has real data immediately.

## Feature walkthrough for demos

### Live price tracking
- **Terminal 3** (`schedule:work`) runs `coins:update-prices` every 2 minutes in the background
- On the dashboard, click **"Refresh Prices"** for on-demand updates — it calls `/prices/refresh`, which fires the same `PriceUpdater` service
- Each update snapshots prices into `price_histories`, powering the portfolio-value chart
- The ticker tape at the top shows all 10 coins with live prices + 24h % change

### Queued emails
1. Open `storage/logs/laravel.log` in your editor
2. Log in as trader → create a buy transaction (any size)
3. Watch Terminal 2 — you'll see the job process in real time:
   ```
   2026-04-19 14:32:01 App\Mail\TransactionRecorded .... RUNNING
   2026-04-19 14:32:02 App\Mail\TransactionRecorded .... DONE
   ```
4. Check `laravel.log` — the transaction confirmation email is there
5. If the transaction total is ≥ $10,000, a **second** email (large transaction alert) also fires
6. Register a new user to see the welcome email queue/process

### PDF with QR code
- Dashboard → **"Export PDF"** button → open the downloaded file → scroll to the bottom → scan the QR with your phone. It encodes the user's wallet address.
- Transactions page → click **"PDF"** on any row → individual receipt with its own verification QR.

### Role-based access
- Log in as Viewer → the "New Transaction" button is hidden, you can't delete anything
- Log in as Admin → visit `/admin/users` to change anyone's role

### Reporting
- `/reports/portfolio` — HTML version
- `/reports/portfolio/pdf` — downloadable PDF with QR

### Coin detail page with chart
- Click any coin symbol in the holdings table or markets page
- See a 7-day interactive price chart (uses locally collected history, or falls back to CoinGecko's sparkline on first load)

## Demonstrating all requirements in one recording

1. **Boot terminals** — serve + queue:work + schedule:work
2. **Register new account** → terminal 2 processes welcome email → show in laravel.log
3. **Log in as trader** → show dashboard with charts, ticker, sparklines, counters animating
4. **Click Refresh Prices** → watch toast + data update
5. **Create large transaction** ($15,000+) → terminal 2 processes both emails → show both in log
6. **Export PDF** → open → show portfolio table + QR code
7. **Log in as admin** → `/admin/users` → change trader's role
8. **Log in as viewer** → show restricted UI (no new-tx button)

## Troubleshooting

- **"Class not found" errors** → `composer dump-autoload`
- **Coin logos 404** → you skipped `php artisan storage:link`
- **"CoinGecko API unreachable"** → you're offline, or behind a strict firewall. Prices stay at seeded values; everything else works.
- **Emails not appearing** → make sure `queue:work` is running in a separate terminal. Without it, jobs sit in the `jobs` table forever.
- **Code change didn't take effect** → after editing controllers/models/mailables, restart `queue:work` (Ctrl+C, rerun). Worker keeps code in memory.
- **Permission cache errors after reseeding** → `php artisan permission:cache-reset`
- **QR not showing in PDF** → verify `ext-gd` is enabled: `php -m | findstr gd`
- **"CSRF token mismatch" on Refresh button** → hard-reload the page (Ctrl+F5) to get a fresh session cookie
