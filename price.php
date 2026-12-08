<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Boxes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            background-image: url('assets/bgreg.jpeg'); /* Background image for the entire page */
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 10px;
            box-sizing: border-box;
        }
        .pricing-table {
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 1200px;
            flex-wrap: wrap;
            z-index: 1; /* Ensure the pricing table is above the background image */
        }
        .price-box {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            width: 100%;
            max-width: 300px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
            margin: 10px;
            box-sizing: border-box;
            position: relative; /* Needed for the pseudo-elements */
            opacity: 0.6;
        }
        .price-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('path-to-your-price-box-background-image.jpg'); /* Background image for each price box */
            background-size: cover;
            background-position: center;
            opacity: 0.1; /* Adjust opacity as needed */
            z-index: -1; /* Ensure the background image is behind the content */
        }
        .price-box:hover {
            transform: scale(1.05);
        }
        .price-header {
            background-color: #333;
            color: #fff;
            padding: 10px;
            border-radius: 10px 10px 0 0;
        }
        .price-value {
            font-size: 24px;
            margin: 20px 0;
        }
        .price-details {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
        }
        .price-details li {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .price-details li:last-child {
            border-bottom: none;
        }
        .price-button {
            background-color: #0a7a24;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .price-button:hover {
            background-color: #218838;
        }
        @media (max-width: 768px) {
            body {
                height: auto;
                padding: 20px;
            }
            .price-box {
                width: 100%;
                max-width: none;
            }
        }
        @media (max-width: 480px) {
            .price-box {
                width: 100%;
                max-width: none;
            }
        }
    </style>
</head>
<body>

    <div class="pricing-table">
        <div class="price-box">
            <div class="price-header">
                A5 Size
            </div>
            <div class="price-value">
                (6X8 Inches)
            </div>
            <ul class="price-details">
                <li>₹500 for 1 face</li>
            </ul>
            <a href="https://wa.me/9825711457" class="price-button">whatsapp now</a>
        </div>
        <div class="price-box">
            <div class="price-header">
                A4 Size
            </div>
            <div class="price-value">
                (8X12 Inches)
            </div>
            <ul class="price-details">
                <li> ₹800 for 1 face</li>
                <li> ₹1300 for 2 face</li>
            </ul>
            <a href="https://wa.me/9825711457" class="price-button">whatsapp now</a>
        </div>
        <div class="price-box">
            <div class="price-header">
                A3 Size
            </div>
            <div class="price-value">
                (12X16 Inches)
            </div>
            <ul class="price-details">
                <li> ₹1300 for 1 face</li>
                <li>₹1700 for 2 face</li>
                <li>₹2700 for 3 face</li>
                <li>₹3000 for 4 face</li>
            </ul>
            <a href="https://wa.me/9825711457" class="price-button">whatsapp now</a>
        </div>
    </div>
</body>
</html>



 

