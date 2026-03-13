# Shop POS Customized User Guide

This guide is based on the original project guide files shipped with the software:

- `readme.md`
- `readme.pdf`
- `quick-getting-started-documentation-to-ultimatePOS.pdf`

It has been updated to reflect the current customized build in this repository.

## 1. Product Identity

- Product name: `Shop POS`
- Branding credit: `Diaba Technologies`
- Footer version label: `V1.1.0`
- Framework base: Laravel 9 / PHP 8

## 2. What Is Different In This Customized Build

This build is not a stock UltimatePOS package. The following customizations are already part of the software:

- SQLite support was added for desktop-style deployment.
- A desktop bootstrap route was added for preconfigured setups.
- First-run now forces business and owner account creation before normal login.
- Branding was changed from the original product identity to `Shop POS`.
- Footer credits now display `Diaba Technologies`.
- The login page, sidebar, and shared branding now use the uploaded business logo when available.
- Additional theme color presets were added.
- Main action buttons now follow the selected color scheme.
- The dashboard layout was restyled.
- Backup and restore were adapted for the SQLite desktop build.
- Core SQLite compatibility fixes were applied across sells, purchases, stock, expenses, reports, settings, and notifications.
- A sample data seeding command was added for live testing and demos.

## 3. System Requirements

Minimum application/runtime requirements from the project:

- PHP `^8.0`
- Composer dependencies already installed
- Writable `storage` and `bootstrap/cache`
- For desktop SQLite mode:
  - `DB_CONNECTION=sqlite`
  - a writable SQLite file path such as `database/database.sqlite`
- `ext-zip` should be enabled for ZIP and `.xlsx` workflows

## 4. Deployment Modes

### A. Desktop / SQLite Mode

Use this when packaging or running the app as a desktop-style single-site deployment.

Recommended `.env` values:

```env
APP_NAME="Shop POS"
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
DESKTOP_AUTO_SETUP=true
BACKUP_DISK=backups
```

Behavior in this mode:

- Opening `/desktop/setup` initializes the application automatically.
- The setup process clears config/cache, runs `migrate:fresh`, then `db:seed`.
- After initialization, the user is redirected to the business/owner registration flow.
- The SQLite database file is created automatically if it does not already exist.

### B. Standard Install Flow

If you are not using the desktop bootstrap path:

- The installer can write `.env` automatically.
- SQLite is available as a database option.
- After install, the app redirects into first-run business registration instead of stopping at a separate success page.

## 5. First-Time Setup

On a fresh system:

1. Open the application.
2. If desktop auto setup is enabled, complete initialization from `/desktop/setup`.
3. Fill in the business registration form at `/business/register`.
4. Create the owner/administrator account.
5. After the first user is created, normal login and dashboard access become available.

Important behavior:

- If the app is installed but no users exist, login routes redirect to the business registration flow.
- This protects the first-run onboarding path and prevents a dead-end login screen.

## 6. Branding And Appearance

This build uses custom branding behavior:

- `Shop POS` is the visible application name.
- Footer credit reads `Diaba Technologies`.
- Footer display version is `V1.1.0`.
- The sidebar and login page use the uploaded business logo first.
- If no business logo is stored, the bundled Diaba fallback assets are used.

### Available Theme Presets

The Business Settings screen includes these theme presets:

- Blue Tide
- Royal Pulse
- Forest Ledger
- Crimson Trade
- Amber Market
- Copper Shift
- Skyline

Theme presets affect:

- Sidebar accents
- Main action buttons
- Selected dashboard accents

## 7. Dashboard Notes

The dashboard in this build was redesigned and optimized:

- top section layout was customized
- lower widgets load progressively to reduce first-paint overhead
- styling is aligned with the selected theme color

This is mainly a UI and loading-flow improvement. Core business numbers still come from the original dashboard logic.

## 8. Sidebar Recovery Tools

The bottom of the sidebar includes a `Recovery Tools` section with:

- `Create Backup`
- `Restore`

### Backup

- Uses the built-in backup manager
- Creates ZIP archives through the existing Laravel backup package
- Stores backups on the configured `backups` disk
- Current local storage path is `storage/app/backups`

### Restore

In this desktop SQLite build, restore is scoped to practical business data recovery:

- SQLite database
- `public/uploads`
- `custom_views` if present

Restore does not replace application source code or `.env`.

## 9. Imports

Import-related changes in this build:

- false ZIP-extension warnings on import pages were removed
- ZIP support was also enabled in the local XAMPP PHP runtime for `.xlsx` and archive workflows

If import fails in another environment, confirm that the PHP ZIP extension is enabled there as well.

## 10. Core Modules Confirmed Working In This Build

The following modules were smoke-tested with live sample data and returned normal page responses:

- Dashboard
- Products
- Contacts
- Purchases
- Purchase Orders
- Purchase Requisitions
- Sales
- Sales Orders
- Quotations
- Stock Transfers
- Stock Adjustments
- Expenses
- Settings
- Main Reports
- Payment Account routes
- Notifications

In addition, their main AJAX/DataTable feeds were checked against SQLite and patched where needed.

## 11. Sample Data For Testing

A sample-data command was added for demos and validation:

```bash
php artisan pos:seedLiveSample --business=2
```

What it seeds:

- products
- contacts
- purchase requisition
- purchase order
- purchases
- sales order
- sales
- quotation
- stock transfer
- stock adjustment
- expense

The command writes a marker to business common settings so it does not keep duplicating records on repeated runs.

Use sample data only for testing, demos, training, or QA. Do not seed demo data into a live production database unless that is intentional.

## 12. Daily Operating Flow

Recommended basic flow for a normal user:

1. Set up business information and upload your logo in Settings.
2. Choose a preferred color scheme in Business Settings.
3. Create products and contacts.
4. Record purchases and expenses.
5. Process sales from Sell/POS flows.
6. Use stock transfer and stock adjustment modules when moving or correcting inventory.
7. Review reports and dashboard summaries.
8. Create regular backups from the sidebar recovery tools.

## 13. Desktop Build Notes

For a desktop-oriented deployment, the most important settings are:

- SQLite database
- writable `database/database.sqlite`
- `DESKTOP_AUTO_SETUP=true`
- regular backups to `storage/app/backups`

This model is suitable for a single local deployment or a packaged desktop runtime where the app is preconfigured before the end user launches it.

## 14. Known Scope Of Restore

Restore in this build is intended for operational recovery, not full application rollback.

It restores:

- database content
- uploaded files
- custom view overrides

It does not automatically restore:

- source-code changes outside the archive scope
- the active `.env`
- third-party dependencies

## 15. Administrator Notes

- Keep the SQLite file writable.
- Keep `storage` writable.
- Run backups before major changes.
- Use the sample-data command only in test/demo environments.
- If you update the uploaded business logo, the login page and sidebar branding should reflect it automatically.

## 16. Original Reference Files

The original bundled references are still available in the project root:

- `readme.md`
- `readme.pdf`
- `quick-getting-started-documentation-to-ultimatePOS.pdf`

This customized guide should be treated as the current reference for this repository build.

## 17. Current UI Screenshots

### Login Screen

![Login screen](screenshots/login-screen.png)

### Dashboard

![Dashboard home](screenshots/dashboard-home.png)

### Product List

![Products list](screenshots/products-list.png)

### Business Settings

![Business settings](screenshots/business-settings.png)

### Backup Manager

![Backup manager](screenshots/backup-manager.png)
