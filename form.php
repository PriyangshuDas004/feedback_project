<!DOCTYPE html>
<html>
<head>
    <title>ইচ্ছা খুশি - Feedback</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* Base reset */
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            height: 100vh;
            overflow-x: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            animation: gradientBG 10s ease infinite;
            position: relative;
        }

        /* Gradient background animation */
        @keyframes gradientBG {
            0% { background: linear-gradient(135deg, #ff9a9e, #fad0c4); }
            25% { background: linear-gradient(135deg, #a18cd1, #fbc2eb); }
            50% { background: linear-gradient(135deg, #f6d365, #fda085); }
            75% { background: linear-gradient(135deg, #667eea, #764ba2); }
            100% { background: linear-gradient(135deg, #ff9a9e, #fad0c4); }
        }

        /* Floating decorative circles */
        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.2;
            animation: floatCircle 20s linear infinite;
        }

        .circle1 { width: 120px; height: 120px; background: #fff; top: 10%; left: 5%; }
        .circle2 { width: 80px; height: 80px; background: #ffd1dc; top: 70%; left: 80%; }
        .circle3 { width: 150px; height: 150px; background: #ffeaa7; top: 50%; left: 40%; }
        .circle4 { width: 100px; height: 100px; background: #81ecec; top: 20%; left: 60%; }

        @keyframes floatCircle {
            0% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-30px) translateX(20px); }
            100% { transform: translateY(0px) translateX(0px); }
        }

        /* Container card */
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            width: 90%;
            max-width: 400px;
            text-align: center;
            z-index: 10;
            position: relative;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo */
        .logo img {
            width: 200px;
            animation: floatLogo 3s ease-in-out infinite, colorGlow 4s ease-in-out infinite alternate;
            filter: drop-shadow(0 8px 15px rgba(0,0,0,0.3));
        }

        @keyframes floatLogo {
            0% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-8px) rotate(-2deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            75% { transform: translateY(-8px) rotate(-1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        @keyframes colorGlow {
            0% { filter: drop-shadow(0 0 5px #ff4d4d); }
            25% { filter: drop-shadow(0 0 10px #ff9933); }
            50% { filter: drop-shadow(0 0 15px #ffcc00); }
            75% { filter: drop-shadow(0 0 10px #ff9933); }
            100% { filter: drop-shadow(0 0 5px #ff4d4d); }
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.4rem;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 1rem;
        }

        .stars {
            display: flex;
            justify-content: center;
            flex-direction: row-reverse;
            gap: 5px;
            margin-bottom: 15px;
        }

        .stars input { display: none; }

        .stars label {
            font-size: 28px;
            color: #ccc;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .stars label:hover,
        .stars label:hover ~ label,
        .stars input:checked ~ label {
            color: gold;
            transform: scale(1.3);
            animation: starBounce 0.3s ease;
        }

        @keyframes starBounce {
            0% { transform: scale(1); }
            50% { transform: scale(1.4); }
            100% { transform: scale(1.3); }
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #ff4d4d, #ff1a1a);
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 15px rgba(255,0,0,0.3);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px rgba(255,0,0,0.4);
        }

        .admin-btn {
            margin-top: 15px;
            background: #333;
        }

        /* Mobile Optimization */
        @media (max-width: 480px) {
            .container { padding: 25px; }
            .logo img { width: 150px; }
            h2 { font-size: 1.2rem; }
            .stars label { font-size: 22px; }
            input, textarea { padding: 10px; font-size: 0.95rem; }
            button { font-size: 0.95rem; padding: 10px; }
        }
    </style>
</head>
<body>

<!-- Floating circles -->
<div class="circle circle1"></div>
<div class="circle circle2"></div>
<div class="circle circle3"></div>
<div class="circle circle4"></div>

<div class="container">

    <div class="logo">
        <img src="ichcha_khushi.png" alt="ইচ্ছা খুশি Logo">
    </div>

    <h2>We Value Your Feedback ❤️</h2>

    <form action="submit.php" method="POST">
        <input type="text" name="name" placeholder="Enter your name" required>

        <div class="stars">
            <input type="radio" name="rating" id="star5" value="5">
            <label for="star5">★</label>
            <input type="radio" name="rating" id="star4" value="4">
            <label for="star4">★</label>
            <input type="radio" name="rating" id="star3" value="3">
            <label for="star3">★</label>
            <input type="radio" name="rating" id="star2" value="2">
            <label for="star2">★</label>
            <input type="radio" name="rating" id="star1" value="1" required>
            <label for="star1">★</label>
        </div>

        <textarea name="feedback" rows="4" placeholder="Write your feedback..." required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>

    <a href="admin_login.php">
        <button type="button" class="admin-btn">Admin Login</button>
    </a>

</div>
</body>
</html>