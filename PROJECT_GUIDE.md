# Our Bakery — Phase II implementation guide

## What is included
This project keeps the original bakery design and adds the Phase II items listed on the CNC111 cover sheet:
- PHP server-side endpoints.
- MySQL database with `products` and `cake_requests` tables.
- JSON/AJAX product loading and cake-request submission.
- XML/AJAX category loading and XML parsing in JavaScript.
- Client-side and server-side validation, including regular expressions.
- Responsive layout and a working mobile navigation menu.

## Run it locally (XAMPP)
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the whole `Our_Bakery_Phase_II` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database.sql`, and import it. It creates the `our_bakery` database and its two tables.
6. If your MySQL username/password is not `root` / blank, edit those two values in `config.php`.
7. Open `http://localhost/Our_Bakery_Phase_II/index.html`.

Do not open the HTML files by double-clicking them. PHP endpoints need Apache, and the database endpoints need MySQL.

## Where each requirement is implemented

| Requirement | File and location | What it does |
|---|---|---|
| Responsive CSS | `style.css`, at the end in the “Phase II responsive fixes” section | Prevents horizontal overflow and adjusts the header, navigation, hero, product grid, form, and cart for narrow screens. |
| Mobile navigation | Every HTML page: `.mobile-menu` button and `nav#nav`; `app.js` mobile-menu click listener; `style.css` mobile media query | The ☰ button opens/closes the links on phones. The `aria-expanded` value tells assistive technology whether it is open. |
| JSON | `api/products.php` | Reads product rows from MySQL and sends them as JSON. |
| JSON/AJAX request | `app.js`, fetch call to `api/products.php` | JavaScript requests the product data without reloading the page and redraws the menu. |
| XML | `api/products-xml.php` | Reads the product categories and returns XML. |
| XML/AJAX parsing | `app.js`, fetch call to `api/products-xml.php` | Downloads XML as text, parses it with `DOMParser`, and checks the returned categories. |
| PHP server side | `config.php` and files in `api/` | Connects to MySQL, reads data, validates submissions, and saves requests. |
| Database | `database.sql` | Creates the database and tables, then inserts the eight bakery products. |
| Client validation | `custom.html`, form attributes; `app.js`, cake form submit handler | Uses required fields, phone pattern, date minimum, and a clear message before sending data. |
| Server validation | `api/save-cake-request.php` | Checks allowed selections, validates the name and phone with regular expressions, checks the date, then saves the request using a prepared SQL statement. |

## Database tables
- `products`: product name, category, price, badge, and image URL.
- `cake_requests`: the customer's occasion, cake size, flavor, requested date, name, phone, delivery method, cake design, and submission time.

The shopping cart remains in the browser's `localStorage`, as it did in Phase I. The cake requests are now saved in MySQL. Checkout is still marked “coming soon”; payment processing was not specified by the cover sheet and has not been invented.

## Documentation

### Stakeholders
- Customer/website visitor: browses products, uses the cart, and submits a custom cake request.
- Bakery staff/administrator: maintains product information and reviews submitted cake requests (database access is available for the course demonstration).
- Project developer: maintains the website, code, and database.

### Functional requirements
1. The visitor can browse bakery products and see their names, categories, and prices.
2. The visitor can filter products by category.
3. The visitor can add products to the cart, change quantities, remove products, and clear the cart.
4. The cart displays the item count and subtotal.
5. The visitor can submit a custom cake request.
6. The system validates the request in the browser and again on the PHP server.
7. The system saves valid cake requests in the database.
8. The browser retrieves products as JSON and retrieves categories as XML using AJAX.

### Non-functional requirements
1. The pages should be readable and usable on desktop and mobile screens.
2. The interface should provide clear validation and status messages.
3. HTML, CSS, JavaScript, PHP, and database responsibilities should be separated into files.
4. Server-side database operations should use prepared statements.
5. The pages should use semantic HTML and accessible labels/ARIA attributes where appropriate.
6. The website should work in a modern browser with JavaScript enabled and be served through a PHP-enabled local server.

### Simple use-case diagram
```mermaid
flowchart LR
    Customer([Customer])
    Staff([Bakery staff])
    Browse([Browse and filter products])
    Cart([Manage shopping cart])
    Request([Submit custom cake request])
    Validate([Validate request])
    Save([Save request in database])
    Review([Review cake requests])
    Customer --> Browse
    Customer --> Cart
    Customer --> Request
    Request --> Validate
    Validate --> Save
    Staff --> Review
    Review --> Save
```

### Simple cake-request sequence
```mermaid
sequenceDiagram
    actor Customer
    participant Browser
    participant PHP as PHP endpoint
    participant DB as MySQL database
    Customer->>Browser: Fill and submit cake form
    Browser->>Browser: Check required fields and date
    Browser->>PHP: Send JSON using fetch()
    PHP->>PHP: Validate values and regular expressions
    PHP->>DB: Insert valid request
    DB-->>PHP: Confirm insert
    PHP-->>Browser: Return JSON success message
    Browser-->>Customer: Display confirmation
```

## Important notes for the course discussion
- JSON and XML are both demonstrated through AJAX requests.
- PHP and MySQL must be running for database-backed features to work.
- The product list has a small in-JavaScript fallback so the menu can still appear if the database has not been connected yet; the PHP/MySQL version loads the database records when available.
- This is a classroom project, not a production ordering/payment system.
