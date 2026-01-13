<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aid System</title>
    <style>
        /* إعدادات عامة للجسم */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8; /* خلفية هادئة */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* صندوق المحتوى */
        .container {
            background: #ffffff;
            padding: 40px 60px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
        }

        /* أزرار التسجيل والدخول */
        a {
            display: inline-block;
            margin: 10px 20px;
            padding: 12px 30px;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        /* نص صغير أسفل */
        .footer {
            margin-top: 20px;
            font-size: 0.9em;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Aid Distribution System</h2>

        <a href="register.php">Register</a>
        <a href="login.php">Login</a>

        <div class="footer">Helping communities efficiently</div>
    </div>

</body>
</html>
