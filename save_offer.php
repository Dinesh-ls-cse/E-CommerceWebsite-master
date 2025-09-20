<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $offer = $_POST["offer"];

    // Remove any previous calls to allow only one active session
    $conn->query("DELETE FROM video_calls");

    $stmt = $conn->prepare("INSERT INTO video_calls (offer) VALUES (?)");
    $stmt->bind_param("s", $offer);
    $stmt->execute();

    echo "Offer saved";
}
?>
