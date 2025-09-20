<!DOCTYPE html>
<html>
<head>
    <title>Style Advisor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            margin: 0;
        }

        h2 {
            text-align: center;
            color: #333;
        }
        
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: auto;
            animation: fadeIn 1s ease-out;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        /* Radio Button Container */
        .radio-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Button Styles with Animation */
        button {
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #218838;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Recommendations Section with Fade-In Animation */
        #recommendations {
            margin-top: 30px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 30px auto;
            text-align: center;
            opacity: 0;
            animation: fadeIn 1s forwards;
        }

        /* Image Zoom Effect */
        img {
            max-width: 70%;
            border-radius: 10px;
            margin-top: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        img:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Keyframe Animation */
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <h2>Find Your Style:</h2>
    <form id="styleQuiz" onsubmit="showRecommendations(event)">
        <label>Choose Your Preferred Style:</label>
        <select id="style" required>
            <option value="">Select Style</option>
            <option value="casual">Casual</option>
            <option value="formal">Formal</option>
            <option value="party">Party</option>
            
        </select>

        <label>Favorite Color:</label>
        <div class="radio-group">
            <div class="radio-item">
                <input type="radio" id="color-red" name="color" value="red" required>
                <label for="color-red">Red</label>
            </div>

            <div class="radio-item">
                <input type="radio" id="color-blue" name="color" value="blue">
                <label for="color-blue">Blue</label>
            </div>

            <div class="radio-item">
                <input type="radio" id="color-green" name="color" value="green">
                <label for="color-green">Green</label>
            </div>

            <div class="radio-item">
                <input type="radio" id="color-black" name="color" value="black">
                <label for="color-black">Black</label>
            </div>
        </div>

        <button type="submit">Get Recommendations</button>
    </form>

    <div id="recommendations"></div>

    <script>
        async function showRecommendations(event) {
            event.preventDefault();
            const style = document.getElementById('style').value;
            const colors = Array.from(document.querySelectorAll('input[name="color"]:checked')).map(el => el.value);

            const response = await fetch('get_recommendations.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `style=${style}&colors=${JSON.stringify(colors)}`
            });

            const products = await response.json();
            let recommendations = `<h3>Recommended Products:</h3>`;

            if (products.length > 0) {
                products.forEach(product => {
                    recommendations += `
                        <div>
                            <h4>${product.product_name}</h4>
                            <img src="${product.image_url}" alt="${product.product_name}"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/300x400.png?text=Image+Not+Found';">
                            <p>Price: ₹${product.price}</p>
                            <p>${product.description}</p>
                        </div>
                    `;
                });
            } else {
                recommendations += '<p>No products match your selection. Try different options.</p>';
            }

            document.getElementById('recommendations').innerHTML = recommendations;
        }
    </script>
</body>
</html>
