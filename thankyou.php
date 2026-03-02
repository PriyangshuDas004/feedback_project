<!DOCTYPE html>
<html>
<head>
    <title>Thank You - ইচ্ছা খুশি</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            background: white;
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            text-align: center;
            width: 370px;
            animation: fadeIn 1s ease-in-out;
            position: relative;
        }

        /* Logo Section */
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }

        .logo img {
            width: 200px;
            height: auto;
            animation: floatLogo 3s ease-in-out infinite, colorGlow 4s ease-in-out infinite alternate;
            filter: drop-shadow(0 8px 15px rgba(0,0,0,0.3));
        }

        /* Floating Animation */
        @keyframes floatLogo {
            0% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-8px) rotate(-2deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            75% { transform: translateY(-8px) rotate(-1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* Glow Color Animation */
        @keyframes colorGlow {
            0% { filter: drop-shadow(0 0 5px #ff4d4d); }
            25% { filter: drop-shadow(0 0 10px #ff9933); }
            50% { filter: drop-shadow(0 0 15px #ffcc00); }
            75% { filter: drop-shadow(0 0 10px #ff9933); }
            100% { filter: drop-shadow(0 0 5px #ff4d4d); }
        }

        /* Fade In Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message {
            margin-top: 15px;
            font-size: 19px;
            color: #444;
            line-height: 1.6;
            animation: fadeIn 2s ease forwards;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: linear-gradient(45deg, #ff4d4d, #ff1a1a);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 8px 15px rgba(255, 0, 0, 0.3);
            animation: floatBtn 2s ease-in-out infinite alternate;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 20px rgba(255, 0, 0, 0.5);
        }

        /* Button Floating Animation */
        @keyframes floatBtn {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-6px); }
        }

    </style>
</head>
<body>

<div class="container">

    <div class="logo">
         <img src="ichcha_khushi.png" alt="ইচ্ছা খুশি Logo">
    </div>

    <div class="message">
        🎉 <strong>Thank you for your feedback!</strong><br>
        We truly appreciate your support.
    </div>

    <a href="form.php" class="btn">Submit Another Response</a>

</div>

</body>
</html>