<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

$result = $conn->query("SELECT ice_candidates FROM video_calls ORDER BY created_at DESC LIMIT 1");
$row = $result->fetch_assoc();

error_log("ICE Candidates Sent: " . json_encode($row)); // Debug log
echo json_encode($row);
?>
