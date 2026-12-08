<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Introduction</title>
    <style>
        body {
            margin: 0;
            font-family: fangsong
            background-color: #000;
            color: black;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-image: url('assets/bgreg.jpeg'); /* Background image for the entire page */
            background-size: cover;
            background-position: center;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            text-align: center;
        }

        .artist-photo {
            border: 5px solid #fff;
            border-radius: 50%;
            width: 200px;
            height: 200px;
            background-size: cover;
            background-position: center;
            margin: 20px auto;
            animation: fadeIn 2s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        h1 {
            animation: slideIn 2s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .intro-text {
            margin: 20px 0;
            line-height: 1.6;
            animation: fadeInText 2s ease-in-out;
        }

        @keyframes fadeInText {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .paintings {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .painting {
            border: 2px solid #fff;
            width: calc(33% - 20px);
            max-width: 300px;
            background-size: cover;
            background-position: center;
            height: 200px;
            animation: fadeInScale 2s ease-in-out;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 768px) {
            .painting {
                width: calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .painting {
                width: calc(100% - 20px);
            }
        }

        .social-icons {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            background-color: black;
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
    <div class="container">
        <div class="artist-photo" style="background-image: url('assets/anjali.jpeg');"></div>
        <h1>Anjali Maradiya</h1>
        <div class="intro-text">
            <p>Hello! I'm Anjali, a passionate sketch artist with a love for capturing the beauty of the world through my pencil strokes. Over the past few years, I've dedicated myself to honing my craft, creating a diverse portfolio of sketches that range from intricate portraits to expressive landscapes. Each piece is a reflection of my unique perspective and artistic vision. As a final year BCA student, I balance my academic pursuits with my artistic ambitions, always seeking new ways to merge technology and creativity. I’m excited to share my journey and my art with you, and I hope my sketches resonate with you as much as they do with me.</p>
        </div>
        <div class="paintings">
            <div class="painting" style="background-image: url('assets/chess.jpeg');"></div>
            <div class="painting" style="background-image: url('assets/colourdra.jpeg');"></div>
            <div class="painting" style="background-image: url('assets/kerelastory.jpeg');"></div>
            <div class="painting" style="background-image: url('assets/wall.jpeg');"></div>
            <div class="painting" style="background-image: url('assets/moneyh.jpeg');"></div>
            <div class="painting" style="background-image: url('assets/majnu.jpeg');"></div>
        </div>
        <div class="social-icons">
            <a href="https://wa.me/9825711457" target="_blank"><img src="assets/wpp.png" alt="WhatsApp"></a>
            <a href="https://instagram.com/zionartzone" target="_blank"><img src="assets/igg.png" alt="Instagram"></a>
            <a href="mailto:zionartzone@gamil.com" target="_blank"><img src="assets/eml.png" alt="Email"></a>
            <a href="https://www.linkedin.com/in/anjali-maradiya-795187275/" target="_blank"><img src="assets/li.png" alt="LinkedIn"></a>
        </div>
    </div>
</body>
</html>

