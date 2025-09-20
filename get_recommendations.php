<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $style = mysqli_real_escape_string($conn, $_POST['style']);
    $colors = json_decode($_POST['colors'], true);
    $colorFilter = implode("','", array_map(function($color) use ($conn) {
        return mysqli_real_escape_string($conn, $color);
    }, $colors));

    $sql = "SELECT * FROM product WHERE style = '$style' AND color IN ('$colorFilter')";
    $result = $conn->query($sql);

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    echo json_encode($products);
}

$conn->close();
?>
