<?php
include 'db_connection.php';

$product_name = mysqli_real_escape_string($conn, $_GET['product_name']);
$sql = "SELECT * FROM product_reviews WHERE product_name = '$product_name' ORDER BY review_date DESC";

$result = $conn->query($sql);
$reviews = [];

while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

echo json_encode($reviews);
$conn->close();
?>
