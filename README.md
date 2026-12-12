<div align="center">
  <h1>Scented Candle</h1>
  <p>A server-rendered PHP and MySQL storefront for browsing scented candles, maintaining a member list, and posting comments.</p>
</div>

## Project Overview

This project demonstrates a small, database-backed shopping experience built with procedural PHP. Visitors can browse products and editorial content; members can register, sign in, manage a product list, post comments, and edit profile details.

The current application does not implement checkout, payment processing, or a JSON/REST API. The list is not an order or completed purchase.

## Features

- Homepage with editorial content, navigation, and a FlexSlider carousel.
- Product catalog loaded from MySQL, with product comments displayed below it.
- Member registration, sign-in, session-based navigation, and sign-out.
- Member profile editing.
- Per-member product list with quantity increments and item deletion.
- Comment submission from the list page.

## Technology

- PHP with the `mysqli` extension.
- MySQL; the schema and local demo fixtures are in `database/`.
- HTML, CSS, and JavaScript, with jQuery 3.2.1, FlexSlider 2.6.4, and Font Awesome 4.7.0.
- PHP's built-in development server for local use.

## Request and Data Flow

```mermaid
flowchart LR
    Browser --> Routes["public/ PHP pages"]
    Browser --> Assets["public/assets static files"]
    Routes --> Partials["app/views/partials"]
    Routes --> DbConfig["app/config/database.php"]
    DbConfig --> MySQL[("MySQL project2")]
    Routes -->|HTML response| Browser
```

Each PHP page handles its own request and rendering. Shared navigation and footer fragments live in `app/views/partials/`; database connections are created by the shared configuration function and use process environment variables. Forms submit directly to PHP pages, which query or update the MySQL tables and render HTML. There is no separate API or service layer.

## Run Locally

Prerequisites: PHP with `mysqli`, MySQL, and the MySQL command-line client.

1. Copy `.env.example` to `.env` and set `DB_HOST`, `DB_USER`, and `DB_PASSWORD` for a dedicated local MySQL account. Keep `DB_NAME=project2`; the schema creates and selects that database.

2. Load those variables into the shell running PHP:

   ```sh
   set -a
   source .env
   set +a
   ```

3. Import the schema and synthetic demo data. The MySQL client prompts for the database user's password:

   ```sh
   mysql --host="$DB_HOST" --user="$DB_USER" --password < database/schema.sql
   mysql --host="$DB_HOST" --user="$DB_USER" --password < database/seed.sql
   ```

4. Start the server from the repository root:

   ```sh
   php -S 127.0.0.1:8000 -t public
   ```

5. Open <http://127.0.0.1:8000>. The synthetic seed includes the local demo account `demo_member` with password `demo-only`; use it only in an isolated local database.

The PHP process must inherit the environment variables. PHP does not load `.env` files automatically. Never use a production or shared database for this demo.

## Structure

```text
app/
  config/database.php
  views/partials/
database/
  schema.sql
  seed.sql
docs/
  manual-smoke-test.md
  portfolio/screenshots/
public/
  index.php
  account/profile.php
  auth/{login,logout,register}.php
  catalog/products.php
  list/{add,index}.php
  assets/{css,images,js,vendor}/
```

## Design Decisions and Tradeoffs

- The existing procedural PHP model is retained rather than introducing a framework or ORM. This keeps the original request flow visible, but leaves request handling, SQL, and HTML closely coupled.
- A shared connection factory removes per-page credentials while preserving the existing `mysqli` query flow. Credentials are supplied by the process environment; `.env.example` is only a template.
- Product image records store filenames because the existing database column is limited to 20 characters. The catalog page resolves those filenames under `public/assets/images/pages/`.
- The SQL schema and seed data are separate. The seed contains synthetic member, list, and comment records; its demo password is intentionally for local demonstration only.

## Verification

There is no automated test suite or CI configuration. Use `docs/manual-smoke-test.md` for the manual workflow. PHP syntax can be checked with:

```sh
find app public -name '*.php' -print0 | xargs -0 -n1 php -l
```

Database-backed workflows require a disposable local MySQL database and should be tested with the synthetic seed only. A successful PHP lint does not verify login, registration, list updates, profile edits, or comments.

## Known Limitations

- Passwords are stored and compared as plaintext, and the demo application exposes the synthetic password in its member flow.
- Several queries interpolate request or session values instead of using prepared statements; database content is not consistently escaped before HTML output.
- Server-side authorization and CSRF protections are incomplete. Do not expose this project to untrusted users or the public internet.
- Product additions accept product values from the request, and comments are read as one site-wide list rather than being associated with a product.
- Earlier Git history contains database credentials and personal-data samples from the original SQL dump. Current seed data is synthetic, but the history has not been rewritten; treat old credentials as exposed and rotate them if they were valid.
- The codebase has no automated regression suite. Database workflows still require manual verification.

## Screenshots

### Homepage

![Homepage](docs/portfolio/screenshots/index_1.jpg)

### Product Catalog

![Product catalog](docs/portfolio/screenshots/products.jpg)

### Member List

![Member list](docs/portfolio/screenshots/list_1.jpg)

More existing captures are available in [`docs/portfolio/screenshots/`](docs/portfolio/screenshots/).
