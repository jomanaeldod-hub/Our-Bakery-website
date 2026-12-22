<?php
// Returns bakery products as JSON for JavaScript/AJAX.
require_once __DIR__ . "/../config.php";
header("Content-Type: application/json; charset=UTF-8");

try {
    $statement = $pdo->query(
        "SELECT id, name, category, price, badge, image FROM products ORDER BY id"
    );
    echo json_encode(
        $statement->fetchAll(),
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Products query failed: " . $error->getMessage(),
        "check" => "Make sure the our_bakery database contains a products table. Import database.sql if needed."
    ]);
}
