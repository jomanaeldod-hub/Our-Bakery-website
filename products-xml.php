<?php
// Returns the same product information in XML to demonstrate XML/AJAX.
require_once __DIR__ . "/../config.php";
header("Content-Type: application/xml; charset=UTF-8");
$statement = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<categories>\n";
foreach ($statement->fetchAll() as $row) {
    echo "  <category>" . htmlspecialchars($row["category"], ENT_XML1, "UTF-8") . "</category>\n";
}
echo "</categories>";
