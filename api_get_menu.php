<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');

// Database Configuration
$host = "localhost";
$user = "root";
$pass = "";
$db   = "biteswift_db";

// Connection
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database Connection Failed: " . $conn->connect_error
    ]);
    exit();
}

// Fetch Items
$sql = "SELECT id, title, category, description, price, image FROM menu_items ORDER BY id DESC";
$result = $conn->query($sql);

$menu_items = array();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['price'] = (float)$row['price'];
        $menu_items[] = $row;
    }
}

// JSON Output
echo json_encode([
    "status" => "success",
    "count" => count($menu_items),
    "items" => $menu_items
], JSON_PRETTY_PRINT);

$conn->close();
?>