<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ice = $_POST["ice"];

    $stmt = $conn->prepare("UPDATE video_calls SET ice_candidates=? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("s", $ice);
    $stmt->execute();

    echo "ICE saved";
}
?>
