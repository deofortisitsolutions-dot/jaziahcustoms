# Admin Template Implementation Plan

> **For agentic workers:** Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Refresh the admin template with the polished navy-and-blue direction authorized by the user.

**Architecture:** Retain Laravel Blade and the existing controllers and forms. Extract shared presentation into local CSS, a small navigation script, and an SVG icon component. Use existing dashboard totals and series without adding sample metrics or database changes.

**Tech Stack:** Laravel 12, Blade, plain CSS, vanilla JavaScript.

**Spec:** User selected “Go ahead with a polished navy-and-blue design (Recommended)” and delegated design choices and implementation.

## Global Constraints
- No new frontend dependencies or changes to financial calculations.
- Preserve routes, authorization, CSRF forms, and existing business context.
- Keep assets local and support reduced motion and keyboard navigation.
- This folder has no Git repository; implement in the current workspace without a worktree or commits.

## Review Focus
- Mobile navigation must open, close, and restore keyboard focus without hiding desktop navigation.
- Narrow screens and wide ledgers must scroll inside their table containers.
- Zero activity and negative net result must remain accurate and legible.
- Long business and account names must fit the shared layout.
- Existing modal forms, searches, pagination, and sign-out must remain usable.

### Task 1: Shared admin shell
**Files:** `resources/views/layouts/app.blade.php`, `resources/views/components/icon.blade.php`, `public/css/admin.css`, `public/js/admin.js`.
- [x] Replace text navigation symbols with reusable inline SVGs, refine the sidebar/topbar/account section, and add an accessible mobile drawer.
- [x] Create shared typography, cards, form, table, dialog, focus, status, and responsive styles. Preserve existing class names.
- [x] Verify Blade compilation. Browser interaction checks unavailable: browser access host and native pipe are absent.

### Task 2: Overview and consolidated businesses
**Files:** `resources/views/dashboard/owner.blade.php`, `resources/views/dashboard/all-businesses.blade.php`.
- [x] Redesign metric cards, seven-day chart, meaningful empty state, quick links, and operational guidance using existing values.
- [x] Add a matching page header and scrollable table to consolidated monitoring.
- [x] Render populated, empty, negative, and very small amount dashboard states without changing the database.

### Task 3: Verify and deliver
- [x] Compile all Blade templates and lint modified PHP/JavaScript.
- [x] Smoke-render all 11 shared-layout GET screens with an authenticated local account; all HTTP 200.
- [x] Review desktop/mobile layout and keyboard logic statically with an independent reviewer. Live appearance, drawer/modal interaction, and scrolling checks remain unavailable.
- [x] Report the changes and verification limitations.

Presentation changes are reversible and low impact; use render and interaction checks instead of adding tests that mirror markup. No changes to application business logic are planned.

## Execution record
- Ruling: Work directly in the supplied workspace because it has no Git repository; no worktree, commits, or Git-dependent execution scripts apply.
- Ruling: Respect the user's delegated design choices and execute inline without further approval gates.
- Ruling: Use temporary read-only render checks and syntax validation for these presentation changes; do not add an implementation-mirroring test suite.
- Task 1 complete: shared shell and local assets render across all admin screens; JavaScript syntax check passed.
- Task 2 complete: empty, positive, negative, and 0.01/0.02-amount dashboard scenarios render correctly. No application data modified.
- Task 3 complete with verification limits: Blade cache generation and PHP lint passed for 90 compiled views; all 11 authenticated screens passed HTTP and shared-layout checks. `php artisan test` is unavailable; direct PHPUnit reports no tests executed.
- Independent review found narrow-grid overflow and focus loss on mobile-to-desktop resizing. Applied explicit zero-minimum grid tracks and children, and moved focus from hidden mobile controls to a visible sidebar link.
- Live browser QA unavailable because Computer Use reports no browser access host or native pipe. No live visual/interaction pass is claimed.
