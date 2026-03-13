# Shop POS Operation Guide

This document is the day-to-day operating guide for `Shop POS`. It is intended for owners, administrators, cashiers, and store staff who use the software in daily business operations.

## 1. Purpose Of This Guide

Use this guide to understand how to:

- sign in and move around the system
- set up the basic operating records
- record purchases, sales, expenses, and stock movements
- monitor activity from the dashboard and reports
- run backups and restore business data when necessary

This is an operations guide, not an installation or developer guide.

## 2. Starting The Software

1. Open the application in the browser or desktop runtime.
2. Go to the login screen.
3. Enter your assigned username and password.
4. Click `Login`.

If this is a brand-new deployment and no owner account exists yet, the system will open the business registration flow first.

### Login Screen

![Login screen](screenshots/login-screen.png)

## 3. Main Navigation

The sidebar is the primary navigation area. Most daily work happens from these modules:

- `Dashboard`
- `Products`
- `Contacts`
- `Purchases`
- `Sales`
- `Stock Transfers`
- `Stock Adjustments`
- `Expenses`
- `Reports`
- `Business Settings`

The sidebar footer also includes `Recovery Tools` for backup and restore.

## 4. Dashboard

The dashboard gives a fast overview of business activity. Use it to check:

- total sales
- net figures
- due amounts
- returns
- purchases
- expenses
- alerts and summary tables further down the page

The dashboard is best used as a quick control panel, not as the final accounting report.

### Dashboard Screen

![Dashboard home](screenshots/dashboard-home.png)

## 5. Product Management

Before entering transactions, make sure products exist.

Typical product workflow:

1. Open `Products`.
2. Create categories, brands, units, and tax settings if required.
3. Add products manually or import them.
4. Review product list details before using them in purchases or sales.

Use products to maintain:

- item names
- SKUs
- stock units
- selling prices
- purchase prices
- tax behavior

### Product List Screen

![Products list](screenshots/products-list.png)

## 6. Contacts

Contacts are the people or businesses you buy from or sell to.

Use the `Contacts` module to maintain:

- customers
- suppliers
- walk-in contacts
- mobile numbers and address details
- customer groups if used

Recommended practice:

- create suppliers before recording purchases
- create customers before recording credit sales or detailed invoices

## 7. Purchases

Use `Purchases` when stock is coming into the business.

Purchase workflow:

1. Open `Purchases`.
2. Choose the supplier.
3. Add products and quantities.
4. Confirm rates, tax, discount, and due status.
5. Save the purchase.

Related modules:

- `Purchase Order`
- `Purchase Requisition`
- `Purchase Return`

Use purchase orders and requisitions when the business wants approval or request steps before actual purchase entry.

## 8. Sales And POS

Use `Sales` or POS screens to record customer transactions.

Typical sales workflow:

1. Open the sales or POS module.
2. Select the customer if needed.
3. Add products.
4. Confirm quantity, rate, discount, and tax.
5. Select payment details.
6. Finalize and save.

Related sales functions:

- `Sales Orders`
- `Quotations`
- `Sell Return`
- shipment-oriented sales views where enabled

Use quotations for price offers and sales orders when the business wants pre-sale approval before final sale.

## 9. Stock Transfers

Use stock transfers when moving items between business locations.

Recommended workflow:

1. Open `Stock Transfers`.
2. Select the source location.
3. Select the destination location.
4. Add items and quantities.
5. Save and confirm transfer status as required.

Only use stock transfer for location-to-location movement. Do not use it for stock corrections.

## 10. Stock Adjustments

Use stock adjustments for stock corrections such as:

- damaged goods
- expired goods
- shrinkage
- count corrections after stock checks

Recommended workflow:

1. Open `Stock Adjustments`.
2. Select the location.
3. Add the affected product and quantity.
4. Choose the adjustment reason where applicable.
5. Save the adjustment.

Use this module carefully because it directly changes stock levels.

## 11. Expenses

Use `Expenses` to record operating costs that are not purchases of stock.

Examples:

- transport
- utilities
- maintenance
- petty cash spending
- administrative costs

Good practice:

- create expense categories first
- record expenses regularly instead of batching too late
- attach notes or references when needed

## 12. Reports

Use `Reports` to review business performance and audit activity.

Common report uses:

- compare purchases and sales
- review customer and supplier balances
- inspect stock behavior
- analyze expenses
- monitor returns and due payments

Use reports for verification and follow-up, especially before making management decisions.

## 13. Business Settings

Business settings control the operational identity and behavior of the software.

From `Business Settings`, administrators can manage:

- business details
- logo
- theme color
- date and currency settings
- invoice and tax preferences
- module-related configuration

This build also supports color schemes and uses the uploaded business logo on the sidebar and login page.

### Business Settings Screen

![Business settings](screenshots/business-settings.png)

## 14. Backup And Restore

Always keep recent backups of the business data.

In this build, backup and restore are available from the sidebar `Recovery Tools` section.

### Create Backup

Use `Create Backup`:

- before major changes
- before bulk imports
- before software updates
- before testing risky settings

### Restore

Use `Restore` only when you need to recover previous business data.

In this desktop-oriented build, restore covers:

- the SQLite database
- uploaded files
- custom views where present

### Backup Manager Screen

![Backup manager](screenshots/backup-manager.png)

## 15. Recommended Daily Routine

Suggested daily workflow for an owner or store manager:

1. Log in and review the dashboard.
2. Check stock alerts and due figures.
3. Record purchases and expenses promptly.
4. Process sales and payment activity during the day.
5. Review reports or summaries before close of business.
6. Create a backup at the end of the day or before major changes.

## 16. Recommended Weekly Checks

At least once a week:

- review stock adjustments
- review transfers between locations
- check supplier and customer balances
- confirm expense entries are complete
- export or review reports for management
- confirm backups are present and usable

## 17. Good Operating Practices

- Use the correct module for each transaction type.
- Do not use stock adjustment when a purchase or sale is the real transaction.
- Keep products, contacts, and categories tidy.
- Restrict settings and restore access to trusted administrators.
- Back up before bulk imports or configuration changes.

## 18. Troubleshooting Basics

If a screen looks outdated or styling does not refresh:

- reload the page
- use a hard refresh if needed

If a report or list looks empty:

- check the selected date range
- confirm the transaction was saved in the correct module
- confirm the correct business location or contact filters are selected

If something goes badly wrong with data:

- stop entering more transactions
- create a fresh backup if appropriate
- use the restore tools only after confirming which backup should be restored

## 19. Guide Scope

This guide covers normal operation of the current `Shop POS` build.

For developer, deployment, branding, desktop bootstrap, and customization notes, use the separate technical/customized guide already created for this repository.
