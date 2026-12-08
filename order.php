<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Sketches - ZionArtZone</title>
    <style>
        body {
            background-color: #000;
            color: #fff;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('assets/bgreg.jpeg'); /* Background image for the entire page */
            background-size: cover;
            background-position: center;
        }
        .container {
            width: 90%;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-size: 2.5em;
            letter-spacing: 2px;
            margin-bottom: 30px;
            color: black;
        }
        .sketch-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .sketch-item {
            background-color: #1c1c1c;
            padding: 15px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .sketch-item:hover {
            transform: translateY(-5px);
        }
        .sketch-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .sketch-info {
            margin-bottom: 10px;
            font-size: 1.2em;
        }
        .price {
            font-size: 1.5em;
            color: #ccc;
            margin-bottom: 15px;
        }
        .order-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .order-btn {
            flex-grow: 1;
        }
        .order-btn button {
            background-color: #fff;
            color: #000;
            padding: 12px 24px;
            font-size: 1.1em;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            border-radius: 25px; /* Added curved button */
            margin-right: 10px;
            box-shadow: 0px 4px 15px rgba(255, 255, 255, 0.2);
        }
        .order-btn button:hover {
            background-color: #444;
            box-shadow: 0px 6px 20px rgba(255, 255, 255, 0.3);
        }
        .frame-size {
            flex-grow: 1;
        }
        .frame-size select {
            padding: 10px;
            background-color: #fff;
            color: #000;
            border: none;
            font-size: 1em;
            cursor: pointer;
            border-radius: 20px; /* Added curve to dropdown */
        }
        .bill-prompt {
            background-color: #1c1c1c;
            color: #fff;
            border-radius: 15px;
            padding: 20px;
            width: 300px;
            text-align: left;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.2);
            display: none;
            z-index: 1000;
        }
        .bill-prompt h2 {
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        .bill-prompt p {
            margin: 10px 0;
            font-size: 1.2em;
        }
        .payment-method {
            margin: 15px 0;
            text-align: center;
        }
        .payment-method select {
            padding: 10px;
            background-color: #fff;
            color: #000;
            border: none;
            font-size: 1em;
            cursor: pointer;
            width: 100%;
            border-radius: 20px; /* Added curve to dropdown */
        }
        .confirm-btn, .close-btn {
            background-color: #fff;
            color: #000;
            padding: 12px 24px;
            font-size: 1.1em;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            border-radius: 25px; /* Added curved buttons */
            margin: 10px auto 0;
            width: 100%;
            box-shadow: 0px 4px 15px rgba(255, 255, 255, 0.2);
        }
        .confirm-btn:hover, .close-btn:hover {
            background-color: #444;
            box-shadow: 0px 6px 20px rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>!!Order Your Sketch!!</h1>

        <div class="sketch-gallery">
            <div class="sketch-item">
                <img src='assets/moneyh.jpeg' alt="Portrait Sketch" class="sketch-image">
                <div class="sketch-info">Portrait Sketch</div>
                <div class="price"> 800/- </div>
                <div class="order-section">
                    <div class="frame-size">
                        <select id="size-portrait">
                            <option value="A4">A4 - ₹200</option>
                            <option value="A3">A3 - ₹400</option>
                            <option value="A2">A2 - ₹500</option>
                            <option value="A1">A1 - ₹700</option>
                        </select>
                    </div>
                    <div class="order-btn">
                        <button onclick="orderSketch('Portrait', 800, 'size-portrait')">Order Now</button>
                    </div>
                </div>
            </div>

            <div class="sketch-item">
                <img src="assets/majnu.jpeg" alt="Landscape Sketch" class="sketch-image">
                <div class="sketch-info">Landscape Sketch</div>
                <div class="price"> 1000/- </div>
                <div class="order-section">
                    <div class="frame-size">
                        <select id="size-landscape">
                            <option value="A4">A4 - ₹200</option>
                            <option value="A3">A3 - ₹400</option>
                            <option value="A2">A2 - ₹500</option>
                            <option value="A1">A1 - ₹700</option>
                        </select>
                    </div>
                    <div class="order-btn">
                        <button onclick="orderSketch('Landscape', 1000, 'size-landscape')">Order Now</button>
                    </div>
                </div>
            </div>

            <div class="sketch-item">
                <img src="assets/chess.jpeg" alt="Custom Sketch" class="sketch-image">
                <div class="sketch-info">Custom Sketch</div>
                <div class="price">2000/- </div>
                <div class="order-section">
                    <div class="frame-size">
                        <select id="size-custom">
                            <option value="A4">A4 - ₹200</option>
                            <option value="A3">A3 - ₹400</option>
                            <option value="A2">A2 - ₹500</option>
                            <option value="A1">A1 - ₹700</option>
                        </select>
                    </div>
                    <div class="order-btn">
                        <button onclick="orderSketch('Custom', 2000, 'size-custom')">Order Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bill Prompt -->
<div id="billPrompt" class="bill-prompt" style="display:none;">
    <h2>Bill Details</h2>
    <form id="orderForm" method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
        <p id="sketchType">Sketch: </p>
        <p id="sketchPrice">Sketch Price: ₹</p>
        <p id="frameCharge">Framing Charge: ₹</p>
        <p id="gstAmount">GST (18%): ₹</p>
        <p id="totalBill">Total Bill: ₹</p>
        <div class="payment-method">
            <select id="paymentMethod" name="paymentMethod">
                <option value="COD">Cash on Delivery (COD)</option>
                <option value="GPay">GPay</option>
            </select>
        </div>
        <input type="hidden" name="sketchType" id="hiddenSketchType">
        <input type="hidden" name="sketchPrice" id="hiddenSketchPrice">
        <input type="hidden" name="frameCharge" id="hiddenFrameCharge">
        <input type="hidden" name="gstAmount" id="hiddenGstAmount">
        <input type="hidden" name="totalBill" id="hiddenTotalBill">
        <button type="submit" class="confirm-btn">Confirm Order</button>
        <button type="button" class="close-btn" onclick="closeBillPrompt()">Close</button>
    </form>
</div>


    <script>
        const framingCharges = {
            "A4": 200,
            "A3": 400,
            "A2": 500,
            "A1": 700
        };

        function orderSketch(type, price, sizeId) {
    const size = document.getElementById(sizeId).value;
    const frameCharge = framingCharges[size];
    const gst = (price + frameCharge) * 0.18;
    const total = price + frameCharge + gst;

    document.getElementById('sketchType').textContent = `Sketch: ${type}`;
    document.getElementById('sketchPrice').textContent = `Sketch Price: ₹${price}`;
    document.getElementById('frameCharge').textContent = `Framing Charge: ₹${frameCharge}`;
    document.getElementById('gstAmount').textContent = `GST (18%): ₹${gst.toFixed(2)}`;
    document.getElementById('totalBill').textContent = `Total Bill: ₹${total.toFixed(2)}`;

    // Set hidden inputs
    document.getElementById('hiddenSketchType').value = type;
    document.getElementById('hiddenSketchPrice').value = price;
    document.getElementById('hiddenFrameCharge').value = frameCharge;
    document.getElementById('hiddenGstAmount').value = gst.toFixed(2);
    document.getElementById('hiddenTotalBill').value = total.toFixed(2);

    document.getElementById('billPrompt').style.display = 'block';
}


        function confirmOrder() {
            const paymentMethod = document.getElementById('paymentMethod').value;
            alert(`Order confirmed! Payment method: ${paymentMethod}`);
            closeBillPrompt();
        }

        function closeBillPrompt() {
            document.getElementById('billPrompt').style.display = 'none';
        }
    </script>
</body>
</html>




<?php
// Database connection
$host = 'localhost'; // or your host
$db = 'zionartzone';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// Retrieve form data
$sketchType = $_POST['sketchType'];
$sketchPrice = $_POST['sketchPrice'];
$frameCharge = $_POST['frameCharge'];
$gstAmount = $_POST['gstAmount'];
$totalBill = $_POST['totalBill'];


// Prepare and bind
$stmt = $conn->prepare("INSERT INTO orders (sketch_type, sketch_price, framing_charge, gst, total_bill) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sdddd", $sketchType, $sketchPrice, $frameCharge, $gstAmount, $totalBill);

// Execute the statement
if ($stmt->execute()) {
    echo "<script>alert('Your order has been successfully added!'); window.location.href='feedback.php';</script>";
}  else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
}
// Close the connection

$conn->close();

?>