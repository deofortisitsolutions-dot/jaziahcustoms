# Authentication and Supplies Inventory Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Add standard session login/logout and an auditable consumable-supplies inventory module to ShiftLedger.

**Architecture:** Use Laravel's native session guard, password hashing, auth middleware, and Blade views. Inventory uses a `supplies` master table plus immutable-style `inventory_movements`; current stock is derived as stock-in quantities minus stock-out quantities, with adjustments represented as signed movement types.

**Tech Stack:** Laravel 12, PHP 8.2+, MySQL, Blade, PHPUnit/Pest-compatible Laravel test runner.

**Spec:** `docs/superpowers/specs/2026-10-29-user-authentication-design.md`

## Global Constraints

- Use the existing Laravel 12 application and database session driver.
- Consumable business supplies only; do not add product-sales inventory.
- Passwords must be stored using Laravel hashing.
- All existing operational routes and inventory routes require authentication.
- Inventory balances must remain auditable through movement rows.

## Review Focus

- Invalid credentials must not authenticate a session — covered by authentication feature tests.
- Guest access to `/payroll` and `/inventory` must redirect to `/login` — covered by route protection tests.
- Stock-out greater than available stock must be rejected without creating a movement — covered by inventory tests.
- Zero and fractional quantities must follow the supply unit's numeric rules — covered by inventory validation tests.
- Deleting or editing a supply with movement history must not erase the audit trail — covered by inventory model/controller tests.

### Task 1: Authentication foundation

**Files:**
- Create: `database/migrations/*_create_users_table.php`
- Create: `app/Models/User.php`
- Create: `app/Http/Controllers/AuthController.php`
- Create: `resources/views/auth/login.blade.php`
- Create: `database/seeders/AdminUserSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `routes/web.php`
- Modify: `.env.example`
- Test: `tests/Feature/AuthenticationTest.php`

**Interfaces:**
- `GET /login` named `login` renders the login form.
- `POST /login` authenticates `email` and `password` and redirects to `dashboard`.
- `POST /logout` invalidates the session and redirects to `login`.
- `AdminUserSeeder` reads `ADMIN_EMAIL` and `ADMIN_PASSWORD`, with local-only documented defaults.

- [ ] Write tests for login page, invalid login, valid login, logout, and guest access to `/payroll`.
- [ ] Run the focused test and verify expected failures from missing auth implementation.
- [ ] Implement the users migration, `User` model, auth controller, login view, routes, and seeder.
- [ ] Add `auth` middleware to existing dashboard, payroll, employee, attendance, sales, expenses, and cash routes.
- [ ] Run focused authentication tests and then the full test suite.

### Task 2: Supplies and movement persistence

**Files:**
- Create: `database/migrations/*_create_supplies_table.php`
- Create: `database/migrations/*_create_inventory_movements_table.php`
- Create: `app/Models/Supply.php`
- Create: `app/Models/InventoryMovement.php`
- Test: `tests/Feature/InventoryPersistenceTest.php`

**Interfaces:**
- `Supply` fields: `name`, `sku`, `category`, `unit`, `reorder_level`, `unit_cost`, `active`.
- `InventoryMovement` fields: `supply_id`, `type`, `quantity`, `unit_cost`, `reference`, `notes`, `created_by`.
- Movement types: `stock_in`, `stock_out`, `adjustment_in`, `adjustment_out`.
- `Supply::currentQuantity()` returns the signed movement total.

- [ ] Write tests for signed balance calculation, relationships, decimal quantities, and movement type validation.
- [ ] Run focused persistence tests and verify they fail before migrations/models exist.
- [ ] Implement migrations with foreign keys, indexes, decimals, and timestamps.
- [ ] Implement model relationships, casts, fillable fields, and balance calculation.
- [ ] Run persistence tests and the full suite.

### Task 3: Inventory UI and movement actions

**Files:**
- Create: `app/Http/Controllers/InventoryController.php`
- Create: `resources/views/inventory/index.blade.php`
- Create: `resources/views/inventory/show.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/layouts/app.blade.php`
- Test: `tests/Feature/InventoryTest.php`

**Interfaces:**
- `GET /inventory` named `inventory` lists active supplies, current balances, and low-stock state.
- `POST /inventory/supplies` named `inventory.supplies.store` creates a supply.
- `GET /inventory/{supply}` named `inventory.show` displays movement history and forms.
- `POST /inventory/{supply}/movements` named `inventory.movements.store` records a movement.

- [ ] Write tests for authenticated access, supply creation, stock-in, stock-out, insufficient stock rejection, and low-stock display.
- [ ] Run focused inventory tests and verify expected failures.
- [ ] Implement controller validation and transaction-safe movement creation; reject stock-out above current balance.
- [ ] Implement Blade pages and add an Inventory navigation link.
- [ ] Run focused inventory tests and the full suite.

### Task 4: Seed and final verification

**Files:**
- Modify: `.env.example`
- Modify: `README.md` if present

- [ ] Document migration, seeding, login URL, and admin credential environment variables.
- [ ] Run `php artisan migrate --force` and `php artisan db:seed --class=AdminUserSeeder` against the configured local database.
- [ ] Run `php artisan route:list` and the complete test suite.
- [ ] Verify no unauthenticated route exposes payroll or inventory.
