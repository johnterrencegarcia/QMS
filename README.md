# QMS Prototype

A lightweight PHP + MySQL Queue Management System prototype for XAMPP.

## What is included

- `index.php` - Modern landing page with branch/service selection.
- `customer.php` - Customer ticket creation portal.
- `staff.php` - Staff queue management interface.
- `display.php` - Auto-refresh digital display screen.
- `db.php` - PDO database connection helper.
- `init.sql` - MySQL schema and initial seed data.
- `css/` - External stylesheet folder with modular styles.

## Requirements

- PHP 8.x
- MySQL / MariaDB
- XAMPP or equivalent local PHP development environment
- Browser with JavaScript enabled

## Setup

1. Start Apache and MySQL in XAMPP.
2. Create the database and tables from `init.sql`:

   ```powershell
   mysql -u root -p < init.sql
   ```

3. If your MySQL user has no password, you can omit `-p`.
4. Open the project in your browser:

   - `http://localhost/QMS/index.php`
   - `http://localhost/QMS/customer.php`
   - `http://localhost/QMS/staff.php`
   - `http://localhost/QMS/display.php`

## Database

The prototype uses a small schema with these tables:

- `branches`
- `services`
- `counters`
- `queues`

`init.sql` seeds sample branches, services, counters, and default queue items.

## How to use

### Customer flow

1. Visit `customer.php`.
2. Select a branch and service.
3. Submit to generate a ticket number.
4. The ticket is stored in `queues` and displayed for staff.

### Staff flow

1. Visit `staff.php`.
2. Select a counter and branch.
3. Call, serve, or skip the next ticket.
4. The staff interface updates queue status in the database.

### Display screen

- `display.php` auto-refreshes the queue view for a waiting area display.

## Styling

The project uses external CSS under `css/`.

## Notes

- `db.php` uses PDO with exception handling.
- The app is a prototype, not a production-ready system.
- For production, add authentication, input validation, and stronger security.

## Recommended improvements

- Add user login for staff and admin pages.
- Add ticket history and analytics.
- Use prepared statements everywhere and sanitize inputs.
- Add AJAX-based updates to avoid page reloads.

## Project files

- `index.php`
- `customer.php`
- `staff.php`
- `display.php`
- `db.php`
- `init.sql`
- `css/`
- `README.md`
- `project.md`
