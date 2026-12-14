# Multi-Business Monitoring Design

## Intent

Allow one ShiftLedger installation to monitor multiple businesses while isolating operational data by business and allowing authorized owners to view consolidated totals.

## Decisions

- A `businesses` table owns all operational records.
- Users may belong to one or more businesses through a membership table.
- The current business is selected in the authenticated session.
- Owner/admin users with access to multiple businesses can switch business context and use an all-business monitoring view.
- Staff users see only businesses to which they belong.
- Existing payroll, cash, sales, expenses, attendance, employee, supplies, inventory, and audit data will receive a required business ownership key.

## Non-goals

- Separate deployments or databases per business.
- Cross-business payroll processing in one payroll run.
- Anonymous public reporting.

## Acceptance criteria

- A user cannot read or mutate records belonging to an unauthorized business.
- Existing data is assigned to a seeded default business during migration.
- The sidebar provides a business switcher for authorized users.
- The dashboard can show the selected business and an all-business summary for multi-business admins.
