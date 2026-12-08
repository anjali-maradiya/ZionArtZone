<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Portfolio</title>
    <style>
        body {
            background-color: #000;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('assets/bgreg.jpeg'); /* Background image for the entire page */
            background-size: cover;
            background-position: center;
        }

        header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background-color: #333;
            position: relative;
        }

        .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 50%;
            overflow: hidden;
            width: 250px;
            height: 250px;
            border: 2px solid black;
            margin-top: 475px;
            z-index: 1;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-container {
            display: flex;
            align-items: center;
            gap: 10px;
            position: absolute;
            right: 20px;
            padding: 150px;
        }

        .menu-container a, #contactButton {
            background-color: #555;
            color: white;
            border: none;
            padding: 10px 20px;
            text-decoration: none;
            cursor: pointer;
            border-radius: 25px;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.3s;
            z-index: 2;
        }

        #contactButton {
            background-color: #e74c3c; /* Highlight color for Contact Us */
        }

        .menu-container a:hover, #contactButton:hover {
            background-color: #666;
            transform: scale(1.05);
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('background.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            margin-bottom: 10px;
        }

        .hero h1 {
            font-size: 4em;
            margin: 0;
            margin-top: 300px;
        }

        .hero h2 {
            font-size: 1.5em;
            margin-bottom: 30px;
        }

        .gallery {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .gallery img {
            max-width: 30%;
            margin-bottom: 20px;
            border: 2px solid #fff;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            background-color: #000;
            /* width: 50%; */
                       
        }
        .spa{
            width: 50%;
            margin:0 auto;
        }

        .social-icons a {
            margin: 0 10px;
        }

        .social-icons img {
            width: 40px;
            height: 40px;
            filter: invert(100%);
        }

        .paintings {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .painting {
            border: 2px solid #fff;
            margin: 10px;
            width: calc(33% - 20px);
            max-width: 300px;
            background-size: cover;
            background-position: center;
            height: 200px;
        }

        .animate-text {
            font-size: 20px;
            opacity: 0.5;
            cursor: pointer;
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
            color: rgb(148, 142, 142);
            font-family: 'Sans Serif';
            padding-left: 200px;
            padding-right: 200px;
        }

        .animate-text.fade-in {
            opacity: 1;
        }

        .animate-text.fade-out {
            opacity: 0;
        }

        .animate-text.scale-up {
            transform: scale(1.2);
        }

        .animate-text.scale-down {
            transform: scale(1);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="assets/zionlogo.png" alt="Zion Art Zone Logo">
        </div>

        <div class="menu-container">
            <a href="intro.php">Artist</a>
            <a href="gift.php">Gift</a>
            <a href="services.php">Services</a>
            <a href="regstration.php">Price</a>
            <a href="tc.php">Terms and Conditions</a>
            <a href="feedback.php">Feedback</a>
            <a href="order.php">Order Now</a>
            <a href="gallary.php">gallary</a>
            <button id="contactButton" onclick="contactUs()">Contact Us</button>
        </div>
    </header>

    <section class="hero">
        <h1>zionartzone</h1>
        <h2>Transforming blank pages into masterpieces with every stroke of creativity</h2>
        <div class="animate-text" id="animateText">Welcome to ZionArtZone, where creativity meets precision. Our art gallery is a curated collection of artistic works that embody the essence of artistic expression and innovation. Each piece in our collection has been carefully selected to represent a wide range of styles, techniques, and mediums, offering a comprehensive view of contemporary art.</div>
    </section>


    <div class="paintings">
        <div class="painting" style="background-image: url('assets/chess.jpeg');"></div>
        <div class="painting" style="background-image: url('assets/colourdra.jpeg');"></div>
        <div class="painting" style="background-image: url('assets/kerelastory.jpeg');"></div>
        <div class="painting" style="background-image: url('assets/wall.jpeg');"></div>
        <div class="painting" style="background-image: url('assets/moneyh.jpeg');"></div>
        <div class="painting" style="background-image: url('assets/majnu.jpeg');"></div>
    </div>

    <div class="spa">
    <div class="social-icons">
        <a href="https://wa.me/9825711457" target="_blank"><img src="assets/wpp.png" alt="WhatsApp"></a>
        <a href="https://instagram.com/zionartzone" target="_blank"><img src="assets/igg.png" alt="Instagram"></a>
        <a href="mailto:zionartzone@gamil.com" target="_blank"><img src="assets/eml.png" alt="Email"></a>
        <a href="https://www.linkedin.com/in/anjali-maradiya-795187275/" target="_blank"><img src="assets/li.png" alt="LinkedIn"></a>
    </div>
    </div>

    <script>
        document.getElementById('animateText').addEventListener('mouseover', function() {
            this.classList.add('scale-up');
            this.classList.remove('scale-down');
            this.classList.add('fade-in');
            this.classList.remove('fade-out');
        });

        document.getElementById('animateText').addEventListener('mouseout', function() {
            this.classList.add('scale-down');
            this.classList.remove('scale-up');
            this.classList.add('fade-out');
            this.classList.remove('fade-in');
        });

        function contactUs() {
            window.location.href = "https://wa.me/9825711457";
        }
    </script>
</body>
</html>




