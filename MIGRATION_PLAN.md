# Laravel + React Native Migration Plan

## Scope and Safety Rules

Laravel remains the source of truth. The existing Blade storefront, Laravel Admin, Rider web workflow, database, order rules, payment rules, and KHQR configuration must continue working.

This plan is intentionally incremental. No destructive database command is allowed:

- Do not run `php artisan migrate:fresh`.
- Do not run `php artisan db:wipe`.
- Do not delete existing data.
- Do not replace `routes/web.php` or the existing Blade/Admin UI.
- Do not move payment, order, or delivery business rules into React Native.

## 1. Existing Architecture

- Laravel 12 monolith using Blade views and session authentication.
- Eloquent models are under `app/Models`.
- Business services are under `app/Services`.
- Repositories and bindings are registered through `app/Providers/AppServiceProvider.php`.
- Existing web controllers are split into Auth, Frontend, Admin, and Rider areas.
- Frontend uses Blade, Bootstrap, Vite, and assets under `public/`.
- `routes/web.php` contains the working web, checkout, admin, and rider routes.
- `routes/api.php` is currently empty and API routing is not registered in `bootstrap/app.php`.
- No React Native application currently exists in the repository.

## 2. Customer Architecture

Current customer capabilities include products, categories, search, cart, checkout, orders, profile, wishlist, reviews, and payment. Customer authentication currently uses the Laravel `web` guard and browser sessions.

The mobile customer app will be a client only. It will call Laravel JSON APIs and will not access the database directly. Product prices, cart totals, shipping, order totals, ownership, and payment status must be calculated and validated by Laravel.

## 3. Admin Architecture

The existing Laravel Admin Web must remain in place. It currently manages products, categories, banners, customers, riders, orders, payments, and related operations through Blade/admin controllers.

Admin mobile APIs are optional and will only be added if explicitly required. They must use server-side role authorization and must never trust a role supplied by the mobile client.

## 4. Rider Architecture

The existing Rider system uses the `rider` role and Rider controllers/middleware. Existing delivery actions and status transitions must be reused rather than duplicated in API controllers.

Known order statuses are:

- `pending`
- `confirmed`
- `preparing`
- `shipping`
- `delivered`
- `cancelled`

The mobile Rider app will expose only actions supported by the existing model and services. Rider ownership must be checked server-side for every order action.

## 5. Payment Architecture

Existing payment code includes `Payment`, `PaymentService`, payment status/method enums, payment upload, admin verification, and order-payment relationships.

Known payment statuses are:

- `pending`
- `verified`
- `rejected`

Known payment methods are:

- `cod`
- `aba_khqr`
- `acleda_khqr`

The API must reuse these models and services. It must not create a second payment architecture. Payment status must only be changed by Laravel after server-side verification.

## 6. Bakong/KHQR Architecture

`KhqrService` and the existing KHQR encoder generate payment payloads. The current web payment screen displays a QR code, polls the Laravel payment-status endpoint, supports bank app deep links, and supports payment-code copying.

Before exposing KHQR through API, the following must be addressed carefully:

- Persist the generated payload consistently when required by the existing payment schema.
- Define whether API polling calls Bakong directly or reads a trusted reconciliation result.
- Add idempotency and duplicate-transaction protection.
- Verify payment ownership, order, amount, currency, merchant account, transaction reference, and pending state.
- Keep Bakong credentials only in Laravel environment variables.
- Never return secrets or private configuration to React Native.

## 7. Order Flow

The intended shared flow is:

1. Customer authenticates through Laravel API.
2. Customer reads products and categories.
3. Customer adds items to a Laravel-owned cart.
4. Laravel recalculates prices, shipping, and totals.
5. Laravel creates the order transactionally.
6. Laravel creates the payment record when required.
7. Laravel generates KHQR data for KHQR methods.
8. React Native displays the returned QR data.
9. Laravel verifies the payment.
10. React Native polls payment status and navigates after verified status.
11. Admin processes the order.
12. The order is assigned to a rider through existing business rules.
13. Rider delivers the order using existing statuses.

The API must not accept trusted totals, discounts, stock values, payment statuses, or order ownership from the client.

## 8. Delivery Flow

The API will map to the existing rider flow only after inspecting each existing action:

1. Rider login.
2. Rider dashboard/orders.
3. Rider accepts or confirms an available order if supported.
4. Rider starts delivery if assigned to that order.
5. Rider completes delivery.

The implementation must use the existing order/delivery status enums and services. Concurrent rider assignment and ownership checks require focused tests before production use.

## 9. Authentication and Authorization

Current web authentication uses Laravel's `web` session guard. The mobile API should use Laravel Sanctum personal access tokens, added without changing the existing web guard.

Planned API rules:

- Customer tokens access customer-owned resources only.
- Rider tokens access rider endpoints and authorized assigned orders only.
- Admin endpoints require the existing admin role/middleware equivalent with JSON responses.
- Users cannot change their own role through API.
- Blocked users cannot use API endpoints.
- Login, registration, password reset, and payment polling must be rate limited.
- JSON API errors must use HTTP status codes and a consistent response envelope.

## 10. Existing API Routes

There are currently no application API routes. `routes/api.php` is empty and `bootstrap/app.php` does not currently register it.

Planned prefix:

```text
/api/v1
```

No endpoint will be added until its corresponding existing web/service behavior and authorization rules are confirmed.

## 11. Existing Web Routes

The existing web routes cover:

- Storefront products and categories
- Session login, registration, logout, password reset, and role login
- Cart and checkout
- KHQR payment display and payment status
- Orders and payment upload/confirmation
- Customer profile, wishlist, reviews, and attendance
- Admin product, category, banner, customer, rider, order, and payment management
- Rider dashboard, availability, and delivery actions

These routes are part of the regression surface and must remain working.

## 12. File Classification

### GREEN - Keep Unchanged Unless a Regression Requires It

- `routes/web.php`
- `resources/views/**`
- Existing Blade/Admin UI
- Existing migrations and enum definitions
- Existing web-oriented middleware behavior
- Existing Admin and Rider web controllers

### YELLOW - Modify Carefully

- `bootstrap/app.php` to register API routes
- `routes/api.php`
- `composer.json` and `composer.lock` for Sanctum
- `app/Http/Controllers/Api/**`
- `app/Http/Requests/Api/**`
- `app/Http/Resources/**`
- `app/Http/Middleware/**` for JSON/API equivalents
- Reusable services that currently depend on browser sessions or redirects
- `config/auth.php`, `config/sanctum.php`, and `config/cors.php` if required
- Payment reconciliation and ownership checks

### BLUE - New Files and Directories

- `MIGRATION_PLAN.md`
- `app/Http/Controllers/Api/**`
- `app/Http/Requests/Api/**`
- `app/Http/Resources/**`
- API middleware/policies where an existing web middleware cannot return JSON
- `mobile/**` React Native TypeScript application
- API feature and integration tests
- Device-token/push-notification files only if push notifications are approved

### RED - High Risk; Do Not Modify Without a Specific Reason and Tests

- Existing order creation and payment verification rules
- Existing `OrderService`, `PaymentService`, and `KhqrService` behavior
- Existing database migrations and production data
- Admin payment approval behavior
- Existing Rider status transitions
- `routes/web.php` and existing Blade checkout/payment pages
- Authentication behavior used by the existing website

## 13. Files That Need API Additions

Initial API additions should be isolated to:

- `routes/api.php`
- `bootstrap/app.php` route registration
- `app/Http/Controllers/Api/`
- `app/Http/Requests/Api/`
- `app/Http/Resources/`
- API-specific middleware and policies
- API tests under `tests/Feature/Api/`

Existing services should be reused through small, tested adapters. Browser redirects, session-only cart behavior, and request-specific assumptions must not leak into JSON API controllers.

## 14. New Files Required

Phase 2 will likely require Sanctum configuration and API authentication files. Later phases may add product, cart, checkout, order, payment, and rider controllers/resources/requests, plus the separate `mobile/` React Native app.

The exact file list will be produced before each implementation phase and reviewed against the existing code.

## 15. Database Changes Required

Do not redesign the existing database. Potential additions, only if required after API design, include:

- Sanctum personal access tokens table.
- Persistent mobile guest-cart identifier, only if guest mobile carts are required.
- Payment reconciliation/idempotency fields, only if the existing payment schema cannot safely support them.
- Device tokens for push notifications, only if push notifications are requested.

Each database change must be a forward-only migration, reviewed before execution, and tested without resetting existing data.

## 16. Risks and Known Blockers

- Sanctum is not currently installed or configured.
- `routes/api.php` is empty and not registered.
- Current cart behavior is session-based and needs a mobile strategy.
- Existing checkout accepts client-provided shipping fee; API checkout must calculate it server-side.
- KHQR payload persistence and Bakong reconciliation need a clear safe design.
- Payment upload ownership checks must be added to the API path and reviewed for the web path.
- Rider assignment/ownership needs concurrency and authorization tests.
- Existing OTP code is incomplete/inconsistent and should not be copied into the mobile flow without redesign.
- Push notification infrastructure is not currently established.
- Existing `DatabaseSeeder.php` contains a syntax issue and must be fixed only as an isolated maintenance change before relying on seed-based tests.
- Existing tests include obsolete stock assumptions after stock removal.

## 17. Testing Strategy

Before API work:

```bash
php artisan optimize:clear
php artisan route:list
php artisan test
```

For every phase:

- Run PHP syntax checks and focused feature tests.
- Run the existing Laravel test suite.
- Verify web customer login, cart, checkout, orders, and payment.
- Verify Admin login and management pages.
- Verify Rider login, assignment, status changes, and delivery pages.
- Verify KHQR generation and existing payment status behavior.
- Never use `migrate:fresh` or `db:wipe`.

API tests must cover:

- Login/logout/token persistence and blocked users
- Role isolation between customer, rider, and admin
- Product/category pagination and serialization
- Cart ownership and server-side totals
- Checkout validation and transaction behavior
- Order ownership and order detail access
- Payment ownership, amount validation, idempotency, and status transitions
- KHQR payload response without secrets
- Payment polling start/stop states
- Rider authorization and status transitions

React Native checks will include TypeScript type-checking, linting, unit tests, API integration tests, and Android build verification after the mobile app is scaffolded.

## Implementation Phases

### Phase 1 - Inspection and Plan

Complete this document. No business logic changes.

### Phase 2 - API Foundation and Authentication

Add Sanctum and API route registration, then implement login/logout/user endpoints with JSON responses and tests. Existing web authentication must remain unchanged.

### Phase 3 - Customer APIs

Add products, categories, cart, address, checkout, and order APIs by reusing existing services and server-side calculations.

### Phase 4 - Rider APIs

Expose only existing Rider operations with strict role and ownership authorization.

### Phase 5 - Payment and KHQR APIs

Expose safe KHQR data and payment status, then test Bakong/reconciliation behavior before connecting the mobile UI.

### Phase 6 - Order and Delivery Integration

Test the complete customer-admin-rider lifecycle and add only necessary domain safeguards.

### Phase 7 - React Native Customer App

Create a separate TypeScript mobile client for auth, products, cart, checkout, payment, orders, and profile.

### Phase 8 - React Native Rider App

Add Rider screens using the same API and existing statuses.

### Phase 9 - Optional Admin Mobile API/UI

Only implement if explicitly requested. Keep the existing Laravel Admin Web.

### Phase 10 - Full Regression and Integration Testing

Run Laravel web/admin/rider/payment regression tests plus mobile type checks, tests, and Android build.

## Current Phase Result

Phase 1 inspection and planning are complete. Phase 2 API foundation and the first customer API slices are implemented in isolated API files:

- Sanctum token authentication and personal access token migration.
- API login, registration, logout, and current-user endpoints.
- Public product/category endpoints.
- Authenticated user cart endpoints.
- Server-calculated checkout endpoint.
- Authenticated order history/detail endpoints.
- KHQR payload and payment-status endpoints with existing Bakong service reuse.
- A separate Expo TypeScript mobile client under `mobile/` with persistent token storage, product list, cart, orders, and logout.

Validation completed:

- `php artisan route:list --path=api/v1` shows the versioned API routes.
- `php artisan test` passes all 5 existing tests and 13 assertions.
- PHP syntax checks pass for new API/controllers/services.
- `npx tsc --noEmit` passes for the mobile client.
- Expo configuration resolves successfully.

Remaining implementation phases are Rider API/UI, deeper payment/Bakong integration tests, mobile checkout/payment screens, and full end-to-end integration testing. These should continue incrementally and must preserve the existing Laravel Web/Admin/Rider behavior.