<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            color: #333;
        }
        .dashboard-container {
            width: 90%;
            margin: auto;
            border-radius: 15px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            border-bottom: 5px solid #f39c12;
        }
        header h1 {
            margin: 0;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
        }
        nav ul li {
            display: inline;
            margin-right: 20px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        main {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #333;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .edit-btn, .delete-btn, .fetch-btn {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }
        .fetch-btn {
            background-color: #2ecc71;
        }
        .fetch-btn:hover {
            background-color: #27ae60;
        }
        .edit-btn:hover {
            background-color: #2980b9;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        .section-heading {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgb(0,0,0); 
            background-color: rgba(0,0,0,0.4); 
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; 
            padding: 20px;
            border: 1px solid #888;
            width: 80%; 
        }
        .button-container {
            text-align: center;
            margin: 20px 0;
        }
        .insert-btn {
            background-color: #2ecc71;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .insert-btn:hover {
            background-color: #27ae60;
        }
        .feedback-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .feedback-form input, .feedback-form textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .feedback-form button {
            width: calc(100% - 20px);
            padding: 10px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .feedback-form button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="#usersTable">Manage Users</a></li>
                    
                    <li><a href="#galleryTable">Manage Gallery</a></li>
                    <li><a href="#billsTable">Manage Bills</a></li>
                    <li><a href="#feedbackTable">Feedback</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <h2>Registered Users</h2>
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

// Fetch data from users table
$sql = "SELECT id, username, contact,register FROM users";
$result = $conn->query($sql);
?>
            <table id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Mobile</th>
                        <th>Last Registration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Example data -->
                    <?php
        if ($result->num_rows > 0) {
            // Output data for each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["username"] . "</td>
                        <td>" . $row["contact"] . "</td>
                        <td>" . $row["register"] . "</td>
                         <td>
                            <button class='edit-btn' onclick='openModal(" . $row["id"] . ", \"" . $row["username"] . "\", \"" . $row["contact"] . "\")'>Edit</button>
                    <form action='' method='post' onsubmit='return confirm(\"Are you sure you want to delete this record?\");'>
                        <input type='hidden' name='id' value='".$row['id']."'>
                        <input class='delete-btn' type='submit' name='delete' value='Delete'>
                    </form>
                  </td>
                        
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No records found</td></tr>";
        }
        ?>
         <!-- Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span onclick="closeModal()" style="cursor:pointer; float:right;">&times;</span>
            <h2>Update User</h2>
            <form id="updateForm" method="POST">
                <input type="hidden" name="id" id="userId">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" required>
                <br>
                <label for="mobile">Mobile Number:</label>
                <input type="text" name="mobile" id="mobile" required>
                <br>
                <input type="submit" name="update" value="Update">
            </form>
        </div>
    </div>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    
    $stmt = $conn->prepare("DELETE FROM users WHERE ID=?"); // Replace with your actual table name
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Handle update request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $update_id = $_POST['id'];
    $update_username = $_POST['username'];
    $update_mobile = $_POST['mobile'];
    $stmt = $conn->prepare("UPDATE users SET username=?, contact=? WHERE id=?"); // Replace with your actual table name
    $stmt->bind_param("ssi", $update_username, $update_mobile, $update_id);
    $stmt->execute();
    $stmt->close();
    
}
?>
    <script>
        function openModal(id, username, mobile) {
            document.getElementById("userId").value = id;
            document.getElementById("username").value = username;
            document.getElementById("mobile").value = mobile;
            document.getElementById("myModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById("myModal")) {
                closeModal();
            }
        }
    </script>
                    
                </tbody>
            </table>

            
            
    <?php
  

// Initialize the image array if not set
if (!isset($_SESSION['images'])) {
    $_SESSION['images'] = [];
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $uploadDir = 'uploads/'; // Ensure this directory exists and is writable
    $uploadFile = $uploadDir . basename($file['name']);

    // Move uploaded file to the desired directory
    if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
        // Store the image path in session
        $_SESSION['images'][] = $uploadFile;
    } else {
        $error = "Failed to upload image.";
    }
}

// Handle delete action
if (isset($_POST['delete'])) {
    $imageToDelete = $_POST['delete'];
    if (($key = array_search($imageToDelete, $_SESSION['images'])) !== false) {
        unlink($imageToDelete); // Remove file from server
        unset($_SESSION['images'][$key]); // Remove from session
        $_SESSION['images'] = array_values($_SESSION['images']); // Reindex array
    }
}
?>


    <style>
        img {
            width: 200px; /* Adjust size as needed */
        }
    </style>



<?php if (isset($error)): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<h2>Upload More Images</h2>
<table border="1">
    <thead>
        <tr>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($_SESSION['images'])): ?>
            <?php foreach ($_SESSION['images'] as $image): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($image) ?>" alt="Image"></td>
                    <td>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="delete" value="<?= htmlspecialchars($image) ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="2">No images uploaded for current session !</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="button-container">
    
<form action="" method="POST" enctype="multipart/form-data">
    
    <input type="file"   name="image" accept="image/*" required>
    <button type="submit" class="insert-btn">Upload Image</button>

</form>
            
    </div>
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

                // Fetch data from users table
                $sql = "SELECT id,sketch_type,sketch_price,framing_charge,gst,total_bill,created_at FROM orders";
                $result = $conn->query($sql);
                ?>
                
            <h2 class="section-heading">View Orders</h2>
            <table id="billsTable">
                <thead>
                    <tr>
                        <th>Bill ID</th>
                        <th>Sketch Type</th>
                        <th>Sketch Price</th>
                        <th>Framing Charge</th>
                        <th>GST</th>
                        <th>Total Bill</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Example data -->
                    <?php
                        if ($result->num_rows > 0) {
                            // Output data for each row
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . $row["id"] . "</td>
                                        <td>" . $row["sketch_type"] . "</td>
                                        <td>" . $row["sketch_price"] . "</td>
                                        <td>" . $row["framing_charge"] . "</td>
                                        <td>" . $row["gst"] . "</td>
                                        <td>" . $row["total_bill"] . "</td>
                                        <td>" . $row["created_at"] . "</td>

                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No records found</td></tr>";
                        }
                        ?>
                    
                    
                </tbody>
            </table>

            <h2 class="section-heading">Feedback</h2>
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

                // Fetch data from users table
                $sql = "SELECT id,name,email,feedback FROM feedback";
                $result = $conn->query($sql);
                ?>
            <table id="feedbackTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    

                <?php
        if ($result->num_rows > 0) {
            // Output data for each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["name"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td>" . $row["feedback"] . "</td>
                
                        
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No records found</td></tr>";
        }
        ?>
                </tbody>
            </table>
        </main>
    </div>

</body>
</html>

