<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medikit</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }
        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        .video-background video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .content {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
            z-index: 1;
        }
        .content h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .content form {
            display: flex;
            flex-direction: column;
        }
        .content label {
            margin-bottom: 5px;
            color: #555;
        }
        .content input[type="text"],
        .content input[type="password"],
        .content input[type="email"] {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        .content input[type="text"]:focus,
        .content input[type="password"]:focus,
        .content input[type="email"]:focus {
            border-color: #9b59b6;
        }
        .content input[type="submit"] {
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            cursor: pointer;
            transition: background 0.3s;
        }
        .content input[type="submit"]:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
        }
        .home-button {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: background 0.3s;
        }
        .home-button:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="video-background">
        <video autoplay muted loop id="bg-video">
            <source src="tiles/gif/heading.mp4" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>
    </div>
    <button class="home-button" onclick="location.href='chose.php'">Home</button>
    <div class="content">
        <?php
        $server = mysqli_connect("localhost", "root", "");
        if (!$server) {
            die("Connection failed: " . mysqli_connect_error());
        }

        mysqli_query($server, "CREATE DATABASE IF NOT EXISTS medikit");
        mysqli_select_db($server, "medikit");
        mysqli_query($server, "CREATE TABLE IF NOT EXISTS patient (phone_number INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(30) NOT NULL, password VARCHAR(30) NOT NULL, email VARCHAR(50) NOT NULL)");

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $phone_number = $_POST['phone_number'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $email = $_POST['email'];

            // Check if email or phone number already exists
            $check_query = "SELECT * FROM patient WHERE email='$email' OR phone_number='$phone_number'";
            $check_result = mysqli_query($server, $check_query);

            if (mysqli_num_rows($check_result) > 0) {
                echo "<script>alert('Account with this email or phone number already exists.');</script>";
            } else {
                mysqli_query($server, "INSERT INTO patient (phone_number, username, password, email) VALUES ('$phone_number', '$username', '$password', '$email')");
                header("Location: signinpatient.php");
                exit();
            }
        }

        mysqli_close($server);
        ?>

        <h2>Register Patient</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
            <label for="phone_number">Phone Number:</label>
            <input type="text" id="phone_number" name="phone_number" required><br>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br><br>
            <input type="submit" value="Submit"><br>
        </form>
        <form method="get" action="signinpatient.php">
            <input type="submit" value="Sign In">
        </form>
    </div>
</body>
</html>