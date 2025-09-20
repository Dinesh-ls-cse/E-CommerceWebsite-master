<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

$result = $conn->query("SELECT offer FROM video_calls ORDER BY created_at DESC LIMIT 1");
$row = $result->fetch_assoc();

echo json_encode($row);
?>
