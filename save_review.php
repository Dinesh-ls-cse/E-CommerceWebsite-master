<?php
$servername = "localhost";
$username = "root"; // Update with your credentials
$password = "";
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the form
$productName = mysqli_real_escape_string($conn, $_POST['product_name']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$comment = mysqli_real_escape_string($conn, $_POST['comment']);
$rating = intval($_POST['rating']);

// Insert the review into the database
$sql = "INSERT INTO reviews (product_name, name, comment, rating) 
        VALUES ('$productName', '$name', '$comment', $rating)";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Review Successfully Saved..!'); window.location.href='first.html';</script>";
    
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
