<?php
$servername = "localhost";
$username = "root";  // Change if necessary
$password = "";  // Change if necessary
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Include the review function
function renderReviewSection($productName, $productPrice, $productDescription, $productImage) {
    echo '
    <div id="reviewSection"></div>

    <style>
        /* General Styles */
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .product-container {
            display: flex;
            gap: 40px;
            margin: 40px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }

        .product-details {
            flex: 1;
            animation: slideInLeft 1s ease-in-out;
        }

        .product-details h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .product-details p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #555;
        }

        .product-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            animation: slideInRight 1s ease-in-out;
        }

        .product-image img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .product-image img:hover {
            transform: scale(1.05);
        }

        .buy-now-button {
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .buy-now-button:hover {
            background-color: #0056b3;
        }

        .review-section {
            margin-top: 40px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1.5s ease-in-out;
        }

        .review-section h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 20px;
        }

        .review-form input, .review-form textarea, .review-form select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .review-form input:focus, .review-form textarea:focus, .review-form select:focus {
            border-color: #007bff;
            outline: none;
        }

        .review-form button {
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .review-form button:hover {
            background-color: #0056b3;
        }

        .review-card {
            background-color: #f9f9f9;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.5s ease-in-out;
        }

        .review-card .name {
            font-weight: bold;
            font-size: 1.2rem;
            color: #333;
        }

        .star-rating {
            color: #ffc107;
            font-size: 1.2rem;
        }

        .hidden {
            display: none;
        }

        .rate-button {
            margin: 10px 0;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .rate-button:hover {
            background-color: #218838;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInLeft {
            from { transform: translateX(-100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideInRight {
            from { transform: translateX(100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>

    <script>
        function review() {
            const reviewHTML = `
                <div class="product-container">
                    <div class="product-details" id="productDetails">
                        <h1>' . $productName . '</h1>
                        <p><strong>Price:</strong> ' . $productPrice . '</p>
                        <p>' . $productDescription . '</p>
                    </div>
                   <div class="product-image">
                        <img src="' . $productImage . '" alt="Product Image">
                        <button class="buy-now-button" 
                            onclick="buyNow(\'' . $productName . '\', \'' . $productPrice . '\', \'' . $productImage . '\')">
                            Buy Now
                        </button>
                    </div>

                </div>

                <div class="review-section">
                    <h2>Product Reviews</h2>

                    <!-- Rate Product Button -->
                    <button class="rate-button" onclick="enableReviewForm()">Rate Product</button>

                    <!-- Review Form (Initially Hidden) -->
                   <form action="save_review.php" method="POST" class="review-form hidden" id="reviewForm">
                        <input type="hidden" name="product_name" value="' . $productName . '">
                        <input type="text" id="name" name="name" placeholder="Your Name" required>
                        <textarea id="comment" name="comment" placeholder="Your Comment" rows="4" required></textarea>
                        <select id="rating" name="rating" required>
                            <option value="">Select Rating</option>
                            <option value="1">1 Star</option>
                            <option value="2">2 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="5">5 Stars</option>
                        </select>
                        <button type="submit" id="submitReviewButton">Submit Review</button>
                    </form>
                    

                    <!-- Review List -->
                    <div id="reviewList"></div>
                </div>
            `;
            document.getElementById("reviewSection").innerHTML = reviewHTML;

            displayReviews();
        }

        // Enable the review form when clicking "Rate Product"
        function enableReviewForm() {
            const form = document.getElementById("reviewForm");
            form.classList.remove("hidden");
        }

        // Handle review submission
        function submitReview(event) {
            event.preventDefault();

            const name = document.getElementById("name").value;
            const comment = document.getElementById("comment").value;
            const rating = document.getElementById("rating").value;

            if (!name || !comment || !rating) {
                alert("Please fill all fields");
                return;
            }

            // Hide the form after submission
            disableReviewForm();
            event.target.reset();
        }

        // Hide the review form after submission
        function disableReviewForm() {
            const form = document.getElementById("reviewForm");
            form.classList.add("hidden");
        }

        // Add and display a new review
       window.onload = function displayReviews() {
        fetch("fetch_review.php") // Corrected the URL typo
            .then(response => response.json())
            .then(reviews => {
                const reviewList = document.getElementById("reviewList");
                reviewList.innerHTML = ""; // Clear existing reviews

                reviews.forEach(review => {
                    const reviewCard = document.createElement("div");
                    reviewCard.className = "review-card";

                    reviewCard.innerHTML = `
                        <p class="name">${review.name}</p>
                        <p class="comment">${review.comment}</p>
                        <p class="star-rating">${"★".repeat(review.rating)}${"☆".repeat(5 - review.rating)}</p>
                    `;

                    reviewList.appendChild(reviewCard); // Append reviews to the list
                });
            })
            .catch(error => console.error("Error fetching reviews:", error));  
        };

        
        // Buy Now Functionality
        function buyNow(productName, productPrice, productImage) {
            // Store product details in session storage
            sessionStorage.setItem("productName", productName);
            sessionStorage.setItem("productPrice", productPrice);
            sessionStorage.setItem("productImage", productImage);

            // Redirect to checkout page
            window.location.href = "checkout.html";
        }

        window.onload = review();
    </script>
    ';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $action = $_POST['action'];

    if ($action == "add") {
        $sql = "SELECT * FROM products WHERE item_name = '$item_name'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $image_url = $row['image_url'];
            $description = $row['description'];

            // Render the review section with actual product image and description
            renderReviewSection($item_name, "₹$price", $description, $image_url);
        } else {
            echo "Product not available for temporavery";
        }
    } elseif ($action == "delete") {
        $sql = "DELETE FROM cart WHERE item_name = '$item_name'";

        if ($conn->query($sql) === TRUE) {
            echo '
            <div class="notification-container">
                <div class="notification">
                    <p>Item removed from cart!</p>
                    <a href="index.html" class="home-button">Home</a>
                </div>
            </div>
        
            <style>
                /* Container for the notification */
                .notification-container {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    background-color: rgba(0, 0, 0, 0.1);
                    animation: fadeIn 1s ease-out;
                }
        
                /* Notification styling */
                .notification {
                    padding: 20px;
                    background-color: #f44336; /* Red color */
                    color: white;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    animation: slideIn 0.8s ease-out;
                }
        
                .notification p {
                    font-size: 1.5rem;
                    margin: 0 0 20px;
                    animation: bounce 1s infinite;
                }
        
                /* Home button styling */
                .home-button {
                    display: inline-block;
                    padding: 10px 20px;
                    color: white;
                    background-color: #4caf50; /* Green color */
                    border: none;
                    border-radius: 5px;
                    text-decoration: none;
                    font-size: 1rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                }
        
                .home-button:hover {
                    background-color: #388e3c;
                    transform: scale(1.05);
                }
        
                /* Animations */
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
        
                @keyframes slideIn {
                    from { transform: translateY(-50px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
        
                @keyframes bounce {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-10px); }
                }
            </style>
            ';
        } else {
            echo "Error: " . $conn->error;
        }
        
    }
}

$conn->close();
?>