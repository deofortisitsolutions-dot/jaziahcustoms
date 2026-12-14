# User Authentication Design

## Intent

Add secure user login to ShiftLedger so payroll, inventory, and operational pages are not publicly accessible, and add auditable tracking for consumable business supplies.

## Goals

- Provide login and logout routes and views.
- Store users with hashed passwords using Laravel's standard `User` model.
- Require authentication for dashboard, payroll, attendance, sales, expenses, cash, and employee routes.
- Add a simple role field for future authorization, with an administrator seed account.
- Preserve the existing session-based database configuration.
- Track consumable supplies through stock-in, stock-out, and adjustment movements.
- Show current quantities, movement history, and low-stock warnings.

## Non-goals

- Employee self-service payslip access or downloadable payslip PDFs.
- Product sales inventory or customer-facing product catalogs.
- Public registration, password reset, email verification, or granular permissions.

## Approach

Use Laravel's built-in session authentication primitives with a small custom login controller and Blade view. This avoids adding an authentication package while keeping standard password hashing and middleware behavior. A `role` column defaults to `admin`; authorization rules can be expanded when employee self-service is introduced.

## Planned changes

- Add `users` migration and `User` model.
- Add login form, authentication controller, and logout action.
- Add `auth` middleware to the existing application routes.
- Add administrator seeder using environment-configurable credentials with safe local defaults.
- Add feature tests for guest redirect, valid login, invalid login, logout, and protected payroll access.
- Add supplies and inventory movements migrations, models, controller actions, routes, and Blade views.
- Validate stock-out quantities cannot exceed available stock and calculate balances from movements.
- Add feature tests for inventory CRUD, movement balance updates, low-stock display, and protected inventory access.

## Acceptance criteria

- Guests visiting `/payroll` are redirected to `/login`.
- Valid credentials log in and redirect to the dashboard.
- Invalid credentials do not create an authenticated session.
- Logout invalidates the session and returns to `/login`.
- The database migration and tests pass.
- Inventory quantities are auditable from movement records and low-stock supplies are visible.
