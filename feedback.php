

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Zion Art Zone</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            color: #fff;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #111;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .logo {
            display: block;
            margin: 0 auto 20px auto;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        h1 {
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin-bottom: 10px;
            font-weight: bold;
            text-align: left;
            width: 100%;
            max-width: 400px;
        }

        input,
        textarea {
            padding: 10px;
            margin-bottom: 20px;
            border: none;
            border-radius: 10px;
            background-color: #222;
            color: #fff;
            width: 100%;
            max-width: 400px;
        }

        textarea {
            resize: none;
            height: 150px;
        }

        button {
            padding: 15px;
            border: none;
            border-radius: 10px;
            background-color: #333;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            max-width: 400px;
        }

        button:hover {
            background-color: #555;
        }

        .curve {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 200px;
            background: #333;
            border-radius: 0 0 50% 50%;
            z-index: -1;
        }
    </style>
</head>

<body>
    <div class="curve"></div>
    <div class="container">
        <img src="assets/zionlogo.png" alt="Zion Art Zone Logo" class="logo">
        <h1> Provide Feedback </h1>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>
</body>

</html>
<?php
// Database configuration
$host = 'localhost'; 
$db = 'zionartzone'; 
$user = 'root'; 
$pass = ''; 

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

    

// Set parameters and execute

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
$email = $_POST['email'];
$feedback = $_POST['message']; // Assuming you used 'message' in the textarea name

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO feedback (name, email, feedback) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $feedback);


if ($stmt->execute()) {
    echo "<script>alert('Your response has been saved successfully !'); window.location.href='home.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
// Close connections
$stmt->close();
}



$conn->close();
?>

