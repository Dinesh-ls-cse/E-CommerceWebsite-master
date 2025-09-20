<?php
$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $answer = $_POST["answer"];

    $stmt = $conn->prepare("UPDATE video_calls SET answer=? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("s", $answer);
    $stmt->execute();

    echo "Answer saved";
}
?>
