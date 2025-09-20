<?php
header('Content-Type: application/json'); // Force JSON output
$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

$result = $conn->query("SELECT answer FROM video_calls ORDER BY created_at DESC LIMIT 1");
if ($result) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch answer"]);
}
?>
