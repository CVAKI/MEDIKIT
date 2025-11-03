<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .content {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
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
        .content input[type="email"],
        .content input[type="password"] {
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        .content input[type="email"]:focus,
        .content input[type="password"]:focus {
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
    <div class="content">
        <h2>Sign In</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
            <input type="submit" value="Sign In">
        </form>
        <form method="get" action="mainpagepatient.php"><br>
            <input type="submit" value="Go Back to Home">
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $server = mysqli_connect("localhost", "root", "", "medikit");
        if (!$server) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $query = "SELECT * FROM patient WHERE email='$email' AND password='$password'";
        $result = mysqli_query($server, $query);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $username = $row['username'];
            echo "<script>alert('Sign in successful!');</script>";
            header("Location: userinterface1.php?username=" . urlencode($username) . "&email=" . urlencode($email));
            exit();
        } else {
            echo "<script>alert('Invalid email or password.');</script>";
        }
        mysqli_close($server);
    }
    ?>
</body>
</html>