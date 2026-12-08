<?php
// Define the uploads directory
$uploadDir = 'uploads/';

// Ensure the uploads directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true); // Create the directory if it doesn't exist
}

// Get all image files from the uploads directory
$images = glob($uploadDir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sketch Gallery - ZionArtZone</title>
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
        .gallery-container {
            width: 90%;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        .gallery-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .gallery-header h1 {
            font-size: 2.5em;
            letter-spacing: 1px;
            margin: 0;
            text-transform: uppercase;
            font-weight: 300;
            color: white;
            border-bottom: 2px solid #fff;
            display: inline-block;
            padding-bottom: 10px;
        }
        .gallery-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at bottom left, #000000 0%, #000 100%);
            border-radius: 0 0 80% 80% / 0 0 40% 40%;
            z-index: -1;
            transform: scale(1.1);
        }
        .sketch-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .sketch-item {
            background-color: #1c1c1c;
            padding: 15px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .sketch-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
        }
        .sketch-image {
            width: 100%;
            height: auto; /* Adjust for proper aspect ratio */
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.3);
        }
        .social-icons {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .social-icons a {
            margin: 0 10px;
        }
        .social-icons img {
            width: 40px;
            height: 40px;
            filter: invert(100%);
            transition: transform 0.3s ease;
        }
        .social-icons img:hover {
            transform: scale(1.2);
        }
    </style>
</head>
<body>
    <div class="gallery-container">
        <div class="gallery-background"></div>
        <div class="gallery-header">
            <h1>Explore Our Art</h1>
        </div>
        <div class="sketch-gallery">
            <?php if (!empty($images)): ?>
                <?php foreach ($images as $image): ?>
                    <div class="sketch-item">
                        <img src="<?= htmlspecialchars($image) ?>" alt="Sketch" class="sketch-image">
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No images uploaded yet.</p>
            <?php endif; ?>
        </div>
        <div class="social-icons">
            <a href="https://wa.me/9825711457" target="_blank"><img src="assets/wpp.png" alt="WhatsApp"></a>
            <a href="https://instagram.com/zionartzone" target="_blank"><img src="assets/igg.png" alt="Instagram"></a>
            <a href="mailto:zionartzone@gmail.com" target="_blank"><img src="assets/eml.png" alt="Email"></a>
            <a href="https://www.linkedin.com/in/anjali-maradiya-795187275/" target="_blank"><img src="assets/li.png" alt="LinkedIn"></a>
        </div>
    </div>
</body>
</html>
