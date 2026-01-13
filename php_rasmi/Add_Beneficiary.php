<?php
session_start();
include "db.php";

// التأكد من تسجيل الدخول
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $full_name = $_POST['full_name'];
    $national_id = $_POST['national_id'];
    $address = $_POST['address'];

    // التحقق إذا الرقم الوطني موجود مسبقًا
    $check_query = "SELECT * FROM beneficiaries WHERE national_id='$national_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "This National ID is already registered!";
    } else {
        // إدخال البيانات في الجدول
        $query = "INSERT INTO beneficiaries (full_name, national_id, address)
                  VALUES ('$full_name', '$national_id', '$address')";

        if (mysqli_query($conn, $query)) {
            $success = "Beneficiary added successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Beneficiary - Aid System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px 60px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        input {
            width: 80%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1em;
        }

        button {
            width: 85%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        .message {
            margin: 15px 0;
            font-size: 0.95em;
        }

        .success { color: green; }
        .error { color: red; }

        a.btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            text-decoration: none;
            color: #fff;
            background: #777;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        a.btn-back:hover {
            background: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Beneficiary</h2>

    <?php 
        if(isset($success)) echo "<div class='message success'>$success</div>";
        if(isset($error)) echo "<div class='message error'>$error</div>";
    ?>

    <form method="post">
        <input type="text" name="full_name" required placeholder="Full Name"><br>
        <input type="text" name="national_id" required placeholder="National ID"><br>
        <input type="text" name="address" placeholder="Address"><br>
        <button name="add">Add Beneficiary</button>
    </form>

    <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
</div>

</body>
</html>
