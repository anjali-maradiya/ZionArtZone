<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Services - Zion Art Zone</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #fff;
            
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #111;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
            position: relative;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .service {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #222;
            border-radius: 10px;
        }

        .service-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
            color: #fff;
        }

        .service-info {
            max-width: 700px;
        }

        .service-info h2 {
            margin: 0;
            font-size: 20px;
            color: #fff;
        }

        .service-info p {
            margin: 5px 0 0;
            color: #ddd;
        }

        .curve {
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: #000000;
            border-radius: 50% 50% 0 0;
            z-index: -1;
        }

        .service-icon span {
            font-size: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>What We Do!?</h1>

        <div class="service">
            <div class="service-icon">
                <span>✋</span>
            </div>
            <div class="service-info">
                <h2>100% Handmade</h2>
                <p>Each sketch is meticulously crafted by hand, ensuring that every piece is unique and of the highest quality.</p>
            </div>
        </div>

        <div class="service">
            <div class="service-icon">
                <span>💲</span>
            </div>
            <div class="service-info">
                <h2>Affordable</h2>
                <p>We believe in providing high-quality art at affordable prices, making personalized sketches accessible to everyone.</p>
            </div>
        </div>

        <div class="service">
            <div class="service-icon">
                <span>📦</span>
            </div>
            <div class="service-info">
                <h2>Safe Delivery</h2>
                <p>Our sketches are securely packaged to ensure they arrive in perfect condition, no matter where you are.</p>
            </div>
        </div>

        <div class="service">
            <div class="service-icon">
                <span>🌍</span>
            </div>
            <div class="service-info">
                <h2>Worldwide Delivery</h2>
                <p>No matter where you are in the world, we offer delivery services to bring your personalized art to your doorstep.</p>
            </div>
        </div>

        <div class="curve"></div>
    </div>
</body>

</html>
