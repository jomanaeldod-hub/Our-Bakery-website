<?php
// Receives JSON from JavaScript, validates it again on the server, then saves it.
require_once __DIR__ . "/../config.php";
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Use the POST method."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid JSON data."]);
    exit;
}

$occasion = trim($data["occasion"] ?? "");
$size = trim($data["size"] ?? "");
$flavor = trim($data["flavor"] ?? "");
$date = trim($data["date"] ?? "");
$name = trim($data["name"] ?? "");
$phone = trim($data["phone"] ?? "");
$method = trim($data["method"] ?? "");
$design = trim($data["design"] ?? "");

$allowedOccasions = ["Birthday", "Graduation", "Wedding", "Other"];
$allowedSizes = ["Small (6–8 people)", "Medium (10–15 people)", "Large (20+ people)"];
$allowedFlavors = ["Chocolate", "Vanilla", "Red Velvet"];
$allowedMethods = ["Delivery", "Pickup"];

if (!in_array($occasion, $allowedOccasions, true) ||
    !in_array($size, $allowedSizes, true) ||
    !in_array($flavor, $allowedFlavors, true) ||
    !in_array($method, $allowedMethods, true) ||
    !preg_match("/^[\\p{L}][\\p{L} '\\-]{1,59}$/u", $name) ||
    !preg_match('/^01[0-9]{9}$/', $phone) ||
    strlen($design) < 3 || strlen($design) > 1000) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Please check your information. Name, phone number, and selections must be valid."]);
    exit;
}

$dateObject = DateTime::createFromFormat("Y-m-d", $date);
$todayPlusTwoDays = new DateTime("+2 days");
if (!$dateObject || $dateObject->format("Y-m-d") !== $date || $date < date("Y-m-d", strtotime("+2 days"))) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Choose a date at least 48 hours from now."]);
    exit;
}

try {
    $sql = "INSERT INTO cake_requests
        (occasion, cake_size, flavor, date_needed, customer_name, phone, delivery_method, design)
        VALUES (:occasion, :cake_size, :flavor, :date_needed, :customer_name, :phone, :delivery_method, :design)";
    $statement = $pdo->prepare($sql);
    $statement->execute([
        ":occasion" => $occasion, ":cake_size" => $size, ":flavor" => $flavor,
        ":date_needed" => $date, ":customer_name" => $name, ":phone" => $phone,
        ":delivery_method" => $method, ":design" => $design
    ]);
    echo json_encode(["success" => true, "message" => "Thank you, $name! Your cake request has been saved."]);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "The request could not be saved. Please try again."]);
}
