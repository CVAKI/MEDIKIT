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