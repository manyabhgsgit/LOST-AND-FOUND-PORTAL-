# Lost & Found (XAMPP/Apache, PHP + MySQL)

## Quick Start (Windows + XAMPP)
- Move this folder `essentials/` into your XAMPP `htdocs` as `htdocs/lostfound`.
- Start Apache and MySQL from XAMPP Control Panel.
- Create database and tables:
  - Open `http://localhost/phpmyadmin/`
  - Create DB named `lostfound` (utf8mb4_general_ci)
  - Import `db/schema.sql`
- Visit `http://localhost/lostfound/` in your browser.

## Pages (max 6)
- Home `index.php`
- Login Portal `portal.php` (choose: Missing Report or Found Help)
- Missing Report Step `missing.php` (collect person/item & contact info)
- Missing Details `missing_details.php` (description, last seen, reward, photos)
- Found Help `found.php` (where/when/how found & contact)
- Thank You `thankyou.php`

## Demo Login
- Email: demo@example.com
- Password: demo123

You can change or disable auth in `includes/auth.php`.

## Configuration
- Default MySQL user is `root` with empty password on XAMPP.
- Adjust DB settings in `includes/db.php` if different.

## Notes
- Bright theme; high contrast; white position numbers.
- File uploads go to `uploads/` (ensure folder is writable).
- CSRF tokens and server-side validation included.




