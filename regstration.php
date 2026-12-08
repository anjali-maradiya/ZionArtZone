<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZionArtZone Registration</title>

    <style>    
        body {
            font-family: 'Poppins', sans-serif;
            background: url('assets/bgreg.jpeg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }
        .container {
            background-color: rgba(0, 0, 0, 0.85);
            padding: 40px;
            padding-right:80px;
            border-radius: 20px;
            width: 380px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.7);
            text-align: left;
        }
        h1 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #f0f0f0;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-align: center;
        }
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        label {
            font-size: 14px;
            color: #bbb;
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="tel"] {
            width: 100%;
            padding: 14px 20px;
            border-radius: 10px;
            border: 1px solid #444;
            background-color: #222;
            color: #fff;
            font-size: 16px;
            transition: border 0.3s ease;
            
        }
        input[type="text"]:focus, input[type="tel"]:focus {
            border-color: #777;
        }
        .submit-btn {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 14px;
            width: 425px;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .submit-btn:hover {
            background-color: #555;
            box-shadow: 0px 2px 8px rgba(255, 255, 255, 0.1);
        }
        .submit-btn:focus {
            outline: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Register Now</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact Number</label>
                <input type="tel" id="contact" name="contact" placeholder="Enter your contact number" required>
            </div>
            <button type="submit" name="submit" class="submit-btn">Submit</button>
        </form>
    </div>

</body>
</html>
<?php
// Database connection settings
$host = 'localhost'; 
$dbname = 'zionartzone'; 
$username = 'root'; 
$password = ''; 

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['fullname'];
    $mobile = $_POST['contact'];

    // Simple query to insert data
    $sql = "INSERT INTO users (username, contact) VALUES ('$user', '$mobile')";

    if ($conn->query($sql) === TRUE) {
        
        header("Location: price.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>








