# Our Bakery — Phase II (Organized Code Version)

This version keeps the original bakery design and styling. The original CSS declarations and responsive media queries are preserved; no new colors, fonts, spacing, layout, or visual effects were introduced.

All HTML pages and JavaScript are formatted with readable indentation and line breaks so the code is easier to study in VS Code. Phase II PHP, JSON, XML, database, and documentation files are retained.

## Run locally
1. Put this folder inside `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Import `database.sql` using phpMyAdmin.
4. Open `http://localhost/Our_Bakery_Phase_II_Organized/index.html`.

The original CSS already contains responsive breakpoints and the mobile navigation styling. The mobile navigation button is present on each page and the JavaScript toggles its menu.


## Test the database connection
After starting Apache and MySQL and importing `database.sql`, open:
`http://localhost/Our_Bakery_Phase_II_Organized/api/test-connection.php`

A successful response reports `success: true` and the number of products. If it fails, read the displayed error. The database settings are in `config.php`; the default XAMPP settings are username `root` and an empty password. Open the website through the `http://localhost/...` address, not by double-clicking `index.html`.
