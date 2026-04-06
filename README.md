# Tableforge

Restaurant management and point of sale. One Laravel application serves the API and the Vue admin and POS web app.

It covers branches, menus and products, table seating, orders and payments at the POS, reservations, inventory, invoices, daily cash, reports, loyalty, vouchers and gift cards.

## Requirements

- PHP 8.2+ and the extensions listed in `composer.json`.
- Node satisfying `package.json#engines`, Yarn Classic 1.22.22, and Composer.
- A MySQL database.
- Puppeteer's Chrome runtime for PDF and receipt generation.

## Setup

```bash
composer install
yarn install --frozen-lockfile
cp .env.example .env        # then set APP_URL, DB_*, ADMIN_EMAIL and ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
yarn build
```

Set `VITE_STORAGE_ENCRYPTION_KEY` (for example `openssl rand -base64 32`) before `yarn build`.

`--seed` creates the default settings (named after `APP_NAME`), the default currency rate, the main branch, permissions and roles, and the first administrator from `ADMIN_NAME`, `ADMIN_USERNAME`, `ADMIN_EMAIL` and `ADMIN_PASSWORD`. Seeding stops if `ADMIN_EMAIL` or `ADMIN_PASSWORD` is empty. Set `APP_SEED_DEMO_DATA=true` first to add sample data. After signing in, set the country, currency, time zone and branch details in the admin settings.

Seed only once, on an empty database.

## Run

```bash
composer run dev
```

Open the Laravel server address (normally `http://127.0.0.1:8000`), not Vite's address. `composer run dev` starts Laravel, Vite, a queue listener and the scheduler.

Other commands:

```bash
yarn dev:assets          # Vite only, for use with Laravel Herd or another PHP server
yarn icons:build         # Rebuild the shared icon stylesheet
yarn browser:install     # Install Puppeteer's Chrome if the download was skipped
composer run ide-helper  # IDE helper files
```

## Project layout

- `Modules/<Module>/`: each feature is a module with its own backend code, routes, migrations, tests and Vue pages under `resources/assets/js/`.
- `resources/js/app.ts`: the Vue entry point. Shared layout, router and plugins live in `resources/js/app/`.
- `resources/views/app.blade.php`: the HTML shell.
- `tsconfig.paths.json`: import aliases shared by TypeScript, Vite and Vitest.
- `modules_statuses.json`: which modules are switched on. Rebuild the frontend after changing it.
- `public/build/`: generated assets. Never edit by hand.

There is one `package.json` and one Composer install. Module `composer.json` files are merged into the root install.

The HR, Delivery and Accounting modules are not part of this repository. They are switched off in `modules_statuses.json`, and the rest of the app runs without them.

## API and sign-in

The web app calls the API on the same site under `/api`. Set `VITE_API_URL` only if the API runs on a separate host.

Sign-in uses bearer tokens, and one browser can hold several accounts. Passkeys are tied to the site's hostname, so changing the hostname means users sign in again and set up their passkeys again. Never put server secrets in `VITE_*` variables.

## Offline support

The service worker is served at `/sw.js`. It caches static assets and a basic offline page only. API responses, uploaded files and invoices are never cached. It is off during development and controlled by the PWA setting in production.

## Tests and checks

```bash
yarn check:modules
yarn test
yarn lint
yarn format:check
yarn build
composer test
```

Run `yarn build` once on a fresh checkout before running TypeScript-only checks.

The MySQL concurrency tests need a separate database whose name ends in `_test`. See `.env.testing.mysql.example`. SQLite is not a substitute for those.

## Deployment

Build with development JavaScript dependencies installed, then deploy the Laravel app and `public/build/` together. Install PHP packages with `composer install --no-dev --prefer-dist --optimize-autoloader`.

Point the web server at `public/` and send other requests to `public/index.php`. Run a queue worker and Laravel's scheduler. Do not run Vite or `composer run dev` in production.

Keep Node and Puppeteer's Chrome on any server that renders PDFs or receipts. Keep the previous release's assets for a while so open tabs can still load them.
