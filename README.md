# HALLTEC Electronic Invoicing

A Laravel application that creates and validates Colombian electronic invoices through the
[Factus](https://developers.factus.com.co/) API in sandbox mode. It handles OAuth against
Factus, reads the numbering ranges, builds the customer and line items from the official
reference tables, validates the invoice before the DIAN, and lets you view or download the
resulting PDF. All calls to Factus run server-side from a single service class.

## Features

- OAuth against Factus with the access token cached (Laravel Cache) and refreshed or
  re-authenticated automatically when it expires.
- Numbering ranges read from the API so the invoice uses a valid range.
- Customer form driven by the official catalogs: identification types, legal organization,
  tributes, municipalities and payment form and method.
- Invoice line items with quantity, price, discount and tax, with totals computed live and
  recomputed authoritatively by Factus.
- Create and validate the invoice before the DIAN, then show the number, CUFE and status.
- View or download the invoice PDF (returned by Factus as base64 and streamed inline).
- List of created invoices with their status and a link to each PDF.
- Form Request validation, clear handling of API errors (validation, exhausted range,
  invalid token), and empty and loading states.
- Guided form: required fields are marked, each field shows its conditions (identification
  length by document type, NIT check digit, email format), and it validates live in Spanish
  while you type. On submit, a summary links to every field that needs fixing, and Factus
  errors are mapped to readable messages.
- Four professional themes (Obsidian & brass, Forest & bronze, Bordeaux & graphite, Midnight
  & indigo), each with a light and dark mode, chosen from a header selector that is remembered;
  built on CSS variables with AA contrast and custom SVG icons and selects.
- Invoice management: a dashboard with totals (issued invoices, total billed, drafts), list
  search, status filter and sorting, CSV export, local drafts (save, edit, duplicate, delete),
  duplicate a validated invoice as a new draft, and local archiving (does not void at the DIAN).
- A required-field progress bar with per-field status (pending or done), keyboard shortcut
  (N for a new invoice), and a custom favicon.
- Subtle, professional motion (staggered reveals, hover and focus transitions, a submit
  spinner and a discreet success tick), using only transform/opacity and respecting
  `prefers-reduced-motion`.
- Spanish, responsive and accessible interface.
- A simple demo login (username and password from environment variables) gates the app.

## Screenshots

Create invoice form, driven by the live numbering ranges and the official catalogs, with a
guided layout and light/dark themes:

![Create invoice](docs/create.png)

The four themes (Obsidian, Forest, Bordeaux, Midnight):

![Themes](docs/palettes.png)

A validated invoice, with its number, CUFE and totals:

![Validated invoice](docs/invoice.png)

Invoice list and demo login:

![Invoice list](docs/invoices.png)

![Login](docs/login.png)

## Stack

- Laravel 13 (PHP 8.3+) with Blade
- Tailwind CSS v4 via Vite
- Factus API (sandbox) for electronic invoicing
- SQLite by default; any Laravel-supported database works
- PHPUnit for tests, Pint for code style

## Configuration

Copy the example environment file and set your own values:

```bash
cp .env.example .env
php artisan key:generate
```

Then fill in the Factus and demo-login variables in `.env`:

```env
FACTUS_BASE_URL=https://api-sandbox.factus.com.co
FACTUS_CLIENT_ID=your_client_id
FACTUS_CLIENT_SECRET=your_client_secret
FACTUS_USERNAME=your_sandbox_email
FACTUS_PASSWORD=your_sandbox_password

DEMO_AUTH_USERNAME=demo
DEMO_AUTH_PASSWORD=change-me
```

Credentials are never committed. `.env` and `.claude/` are git-ignored.

## Running locally

```bash
composer install
npm install && npm run build
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`, sign in with the demo credentials, and create an invoice.
During development you can run `npm run dev` instead of building the assets.

## Billing flow

1. The app requests an access token from Factus and caches it.
2. It reads the numbering ranges (`GET /v2/numbering-ranges`) and uses a valid one.
3. You fill in the customer (using the official catalogs) and the line items.
4. The invoice is created and validated before the DIAN (`POST /v2/bills/validate`).
5. The result shows the number, CUFE and status, with access to the PDF
   (`GET /v2/bills/{number}/download-pdf`).

## Reference data

The small catalogs (identification types, legal organizations, tributes, taxes, payment
forms and methods) live in `config/factus.php`. The large tables, municipalities and
measurement units, are stored as JSON under `resources/catalogs/` exactly as published in
the Factus documentation.

## Tests and style

```bash
php artisan test
vendor/bin/pint
```

The suite covers the totals logic, the `FactusClient` (with `Http::fake`, including token
caching, the 401 retry and API error handling), the payload builder, and the create-invoice
flow.

## Deployment (Railway)

The project ships with a `Dockerfile` (multi-stage: builds the assets, installs
dependencies and serves the app) and a `railway.json` that points Railway at the
Dockerfile and health-checks `/up`.

Steps:

1. On [Railway](https://railway.com), create a project from this repository. Railway
   detects `railway.json` and builds with the Dockerfile.
2. Generate an application key locally and copy the value:

   ```bash
   php artisan key:generate --show
   ```

3. Add these service variables in Railway:

   | Variable | Value |
   | --- | --- |
   | `APP_KEY` | the `base64:...` value from the command above |
   | `APP_URL` | your Railway URL once assigned |
   | `FACTUS_BASE_URL` | `https://api-sandbox.factus.com.co` |
   | `FACTUS_CLIENT_ID` | your Factus client id |
   | `FACTUS_CLIENT_SECRET` | your Factus client secret |
   | `FACTUS_USERNAME` | your Factus sandbox email |
   | `FACTUS_PASSWORD` | your Factus sandbox password |
   | `DEMO_AUTH_USERNAME` | a username for the demo login |
   | `DEMO_AUTH_PASSWORD` | a password for the demo login |

4. Deploy. The container runs the migrations on start and serves on Railway's `$PORT`.

SQLite is used by default, so invoice history resets on each redeploy. Set
`DB_CONNECTION=pgsql` with a Railway Postgres plugin (and its connection variables) for
persistent storage.
