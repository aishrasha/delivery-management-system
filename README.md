# Delivery Management System

Laravel implementation based on the uploaded Delivery Management System specification.

## What Is Included

- Dashboard analytics with sales, revenue, order distribution, COD totals, top areas, top outlets, and payment reports.
- Order management board with statuses: unassigned, assigned, in progress, done, and canceled.
- Live tracking summary with driver statuses and a map-style fleet view.
- Driver management with assigned zones, vehicles, COD permissions, COD limits, and balances.
- Zones, vehicles, clients, brands, branches, cashier/COD, reports, settings, and profile module coverage.
- Merchant pricing and driver pricing structures with calculation logs and versioned pricing rules.
- Workflow transition and audit-log tables for admin control and traceability.

## Main Database Tables

- `clients`, `brands`, `branches`: company onboarding, store setup, geography, and operational settings.
- `zones`: service area names, cities, coordinates, and boundary data.
- `drivers`, `vehicles`, `driver_locations`: workforce, fleet assignment, live status, and tracking.
- `orders`, `order_trace_logs`: delivery lifecycle, status history, customer details, payment, COD, and fees.
- `pricing_rules`, `driver_client_rates`, `pricing_calculation_logs`: merchant pricing, driver payout rules, version control, and audit records.
- `cod_clearances`: cashier reconciliation and cash transfer history.
- `system_settings`, `workflow_transitions`, `audit_logs`: global COD thresholds, alerts, status rules, and admin trace logs.
- `users`: Laravel users extended with role and alert preference fields.

## Run Locally

```bash
cd delivery-management-system
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Then open `http://127.0.0.1:8000`.

## Demo Login Seed

The demo admin user is seeded as:

- Email: `admin@deliveryms.test`
- Password: `password`

Authentication screens are not installed yet; the user record is ready for the next step if Laravel Breeze, Jetstream, or custom auth is added.

## Verification

The current project passes:

```bash
php artisan test
```
