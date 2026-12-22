<?php
// Open this file in the browser to test the PHP-to-MySQL connection.
require_once __DIR__ . "/../config.php";
header("Content-Type: application/json; charset=UTF-8");

try {
    $statement = $pdo->query("SELECT COUNT(*) AS product_count FROM products");
    $result = $statement->fetch();
    echo json_encode([
        "success" => true,
        "message" => "PHP is connected to MySQL successfully.",
        "database" => "our_bakery",
        "product_count" => (int) $result["product_count"]
    ], JSON_PRETTY_PRINT);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "The database connection works, but the products table could not be read: " . $error->getMessage(),
        "check" => "Import database.sql in phpMyAdmin."
    ], JSON_PRETTY_PRINT);
}
