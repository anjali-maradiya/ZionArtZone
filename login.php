<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1c1c1c, #3e3e3e);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            width: 360px;
            padding: 30px;
            text-align: center;
            border: 1px solid #ddd;
        }
        h1 {
            margin-bottom: 20px;
            font-size: 26px;
            color: #333;
            font-family: 'Montserrat', sans-serif;
        }
        input {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #007bff;
            border-radius: 10px;
            font-size: 16px;
            color: #333;
        }
        input:focus {
            border-color: #0056b3;
            outline: none;
        }
        button {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            background: #dc3545; /* Red color */
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        button:hover {
            background: #c82333;
        }
        .error {
            color: #dc3545; /* Red color for errors */
            font-size: 14px;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        .login-footer {
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }
        .login-footer a {
            color: #007bff; /* Blue color for links */
            text-decoration: none;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Login</h1>
        <form action="login.php" method="post">
            <div class="error">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $username = $_POST['username'];
                    $password = $_POST['password'];

                    // Fixed username and password
                    $correct_username = 'admin';
                    $correct_password = 'admin123';

                    if ($username === $correct_username && $password === $correct_password) {
                        // Login successful, redirect to dashboard or another page
                        header("Location: admin_dashboard.php");
                        exit();
                    } else {
                        echo "Invalid username or password.";
                    }
                }
                ?>
            </div>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div class="login-footer">
                <p>&copy; 2024 zionartzone. <a href="#">Privacy Policy</a></p>
            </div>
        </form>
    </div>
</body>
</html>

