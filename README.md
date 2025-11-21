# PHP Auth Demo (Login + Register)

This minimal project implements a login & registration UI (matching the provided image style) with a simple PHP + MySQL backend.

## Setup

1. Copy the project files to your PHP web server root (e.g., XAMPP's htdocs or similar).
2. Edit `db.php` and set your DB credentials.
3. Import the SQL file:
   - `mysql -u root -p < create_table.sql`
   - Or use phpMyAdmin to import `create_table.sql`.
4. Access `index.php` in your browser.

## Notes

- Passwords are hashed using `password_hash`.
- Uses PDO with prepared statements.
- Social icons are decorative (boxicons CDN).
- This is a starter template — adapt for production (CSRF tokens, input sanitation, HTTPS).
