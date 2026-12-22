<?php
// Database connection settings for XAMPP.
$host = "localhost";
$dbname = "our_bakery";
$username = "root";
$password = ""; // Default XAMPP root password is usually empty.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $error) {
    http_response_code(500);
    header("Content-Type: application/json; charset=UTF-8");
    // Detailed message helps identify local XAMPP setup problems during development.
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $error->getMessage(),
        "check" => "Start MySQL in XAMPP, import database.sql in phpMyAdmin, and verify the username/password in config.php."
    ]);
    exit;
}
