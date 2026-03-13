# SQLite/Desktop Port Notes

## Current status

- The installer now accepts `DB_CONNECTION=sqlite`.
- Relative SQLite paths such as `database/database.sqlite` are resolved correctly.
- The full schema and default seeders were verified with:
  - `php artisan migrate:fresh --seed --force`
  - `DB_CONNECTION=sqlite`
  - `DB_DATABASE=database/database.sqlite`

## What is already done

- MySQL-only migration DDL was guarded or replaced so the database can be built on SQLite.
- The install flow no longer requires MySQL host/user/password when SQLite is selected.
- The install/update flow no longer runs the MySQL-only `SET default_storage_engine=INNODB` statement on SQLite.

## Remaining runtime blockers

The app still contains many MySQL-specific reporting and search expressions. These are separate from the schema work and still need to be ported before the whole product is SQLite-safe.

Main hotspots:

- `app/Utils/TransactionUtil.php`
- `app/Utils/CashRegisterUtil.php`
- `app/Utils/ContactUtil.php`
- `app/Utils/Util.php`
- `app/Http/Controllers/ReportController.php`
- `app/Http/Controllers/TransactionPaymentController.php`
- `app/Http/Controllers/ContactController.php`
- `app/Contact.php`

Common MySQL-only patterns still present:

- `IF(...)`
- `DATE_FORMAT(...)`
- `DATE_ADD(...)`
- `DATEDIFF(...)`
- `CONCAT(...)`
- `GROUP_CONCAT(...)`
- complex `whereRaw(...)` and `havingRaw(...)`

## Recommended next phase

1. Port reporting/summary queries to SQLite-compatible SQL or query-builder expressions.
2. Add a small driver abstraction for date formatting and conditional aggregates.
3. After query parity is stable, wrap the app in a desktop shell that runs a local PHP server and uses the SQLite file above.
