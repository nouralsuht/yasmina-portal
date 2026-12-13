# Yasmina Property Insurance Portal

Agents compare home insurance quotes, issue policies and follow payments through Yasmina staging. Managers can review policies across the agency and see each agent's issued count, paid count and paid premium total.

**Laravel 12 · Vue 3 · JavaScript · CSS · MySQL**

[Setup](#run-locally) · [Demo accounts](#demo-accounts) · [API](#rest-api) · [Tests](#tests-and-continuous-integration)

## Run locally

Start in the repository root after cloning. Install MySQL 8 (or MariaDB via XAMPP), PHP 8.2+ with PDO MySQL and the standard Laravel extensions, Composer 2, and Node.js 22.18+ (22.x) or 24.12+ with npm. You need Yasmina staging credentials to request quotes and issue policies.

Start MySQL. Use a local account that can create databases and tables. The defaults are 127.0.0.1:3306 and root with a blank password for local XAMPP. If your settings differ, copy backend/.env.example to backend/.env and edit DB_HOST, DB_PORT, DB_USERNAME and DB_PASSWORD before running setup. Use a fresh database for the demo.

Run these three commands in a fresh checkout:

~~~sh
composer --working-dir=backend install
php backend/setup.php
npm --prefix frontend ci
~~~

Setup copies backend/.env.example if backend/.env is missing. On first run, accept Laravel's prompt to create yasmina_portal if needed. Setup runs migrations, seeds the demo accounts and generates the app key. It also creates yasmina_portal_testing. If an app key already exists, setup skips initialization and only prepares the test database.

In backend/.env, fill in YASMINA_CLIENT_ID and YASMINA_CLIENT_SECRET using the credentials provided separately. Keep the staging URL and return URL from the example. The policyID placeholder lets the payment page return the Yasmina policy number. Keep credentials out of Git.

Start Laravel in the same terminal:

~~~sh
php backend/artisan serve --host=127.0.0.1 --port=8000
~~~

In a second terminal at the repository root, start Vue:

~~~sh
npm --prefix frontend run dev -- --port 5173 --strictPort
~~~

Open [http://localhost:5173](http://localhost:5173). Vite proxies /api to Laravel on port 8000. Use this exact frontend origin and stay in the same tab for checkout so the session survives the return.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Agent | agent1@example.com | YasminaDemo123! |
| Agent | agent2@example.com | YasminaDemo123! |
| Manager | manager@example.com | YasminaDemo123! |

Use invented customer details and the test card from the Yasmina documentation. For the document flow, select Medgulf or Takaful Al Rajhi. After payment, open the policy details and click Refresh. Documents can take about 20 seconds to arrive. Walaa's staging system may not return documents.

## REST API

All routes except login require a Sanctum bearer token. Agents can list, view and refresh their own policies. Managers can access all policies.

| Method | Path | Purpose |
| --- | --- | --- |
| POST | /api/login | Sign in with email and password |
| GET | /api/user | Restore the signed-in user |
| POST | /api/logout | Revoke the current token |
| GET | /api/property/prices | Compare quotes using property_cost, contents_cost or both |
| GET | /api/property/address-from-short | Look up short_address |
| POST | /api/policies | Issue and store a policy |
| GET | /api/policies | List newest first, with page, search, status and manager-only agent_id filters |
| GET | /api/policies/{policy} | View details by local policy ID |
| POST | /api/policies/{yasminaPolicyId}/refresh-payment | Sync payment status and document links using the Yasmina ID |
| GET | /api/reports/policies | View totals by agent (managers only) |

## Design decisions

- Laravel 12 and Sanctum handle authentication and enforce permissions even when a request comes directly to the API.
- YasminaClient keeps external calls and credentials on the server. It caches the access token and retries once after a 401. Only checkout opens the external payment page.
- Form Requests validate input. API Resources select the fields returned to Vue. Local policy records support filtering, pagination and reporting without repeated external calls.
- MySQL stores users, policies and payment updates. A separate test database lets the tests rebuild tables without touching the portal data.
- Vue 3 Composition API and Vue Router keep comparison, issuance and policy details on separate pages. A shared Axios module centralizes HTTP calls.
- Vue refs handle the small amount of shared state. Session storage keeps the sign-in token and selected quote across reloads in one tab. The customer form is not persisted.

### How JavaScript and CSS improve the interface

- JavaScript keeps the selected offer available when the agent goes back to compare prices. The payment page shows the verification result and offers a retry if payment is pending.
- CSS Grid places the quote inputs side by side on wider screens and stacks them on phones. Flexbox aligns the offer buttons even when benefit lists have different lengths.
- The shared stylesheet uses navy and teal variables. Payment badges include text so users can read the status without relying on color.

## Tests and continuous integration

> [!IMPORTANT]
> Reserve **yasmina_portal_testing** for automated tests only. Laravel rebuilds its tables. The portal uses **yasmina_portal**. Both use the MySQL connection settings from backend/.env.

After setup, run this from the backend directory:

~~~sh
php artisan test
~~~

The eight portal feature tests use Http::fake() and the dedicated MySQL test database. They cover token reuse, price ordering, policy storage, validation errors, upstream failures, signed-out requests, policy ownership and manager-only reporting. They do not need live staging credentials.

GitHub Actions starts a temporary MySQL 8 service and runs the Laravel tests and the Vue production build on pushes and pull requests.

## Limitations and next steps

Payment status is checked on return and on manual refresh. I would add scheduled refreshes for unpaid policies and browser tests for checkout and mobile layouts first. Supporting document uploads, Arabic/RTL support and Docker Compose are also future improvements.

## Development notes

I spent approximately 20 hours on the project. I used ChatGPT and its integrated coding tools to help implement features, debug issues, write tests, improve CSS and JavaScript, review code, and prepare setup instructions and documentation.
