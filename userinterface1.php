<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Interface</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }
        .header {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 10px;
            background: dark blue;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .logo {
            width: 70px; /* Increased size */
            height: 70px; /* Increased size */
        }
        .buttons {
            margin-left: 20px;
        }
        .buttons button {
            margin-left: 10px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: background 0.3s;
        }
        .buttons button:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
        }
        .switches {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .switch {
            width: 250px;
            height: 250px;
            margin: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 1s ease-in-out;
        }
        .switch:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .user-info {
            margin-top: 20px;
            color: #fff;
            font-size: 18px;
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
    <div class="header">
        <img src="../tiles/img/logo.png" alt="Logo" class="logo">
        <div class="buttons">
            <?php
            session_start();
            if (isset($_GET['email'])) {
                $email = $_GET['email'];
                echo "<button onclick=\"location.href='patient_details.php?email=" . urlencode($email) . "'\">Patient Details</button>";
                echo "<button onclick=\"location.href='chose.php?email=" . urlencode($email) . "'\">Logout</button>";
            } else {
                echo "<button onclick=\"location.href='patient_details.php'\">Patient Details</button>";
                echo "<button onclick=\"location.href='chose.php'\">Logout</button>";
            }
            ?>
        </div>
    </div>
    <div class="switches">
        <?php
        if (isset($email)) {
            echo "<div class=\"switch\" onclick=\"location.href='userhospitaldata.php?email=" . urlencode($email) . "'\">Hospital</div>";
            echo "<div class=\"switch\" onclick=\"location.href='appointment.php?email=" . urlencode($email) . "'\">Appointment</div>";
        } else {
            echo "<div class=\"switch\" onclick=\"location.href='userhospitaldata.php'\">Hospital</div>";
            echo "<div class=\"switch\" onclick=\"location.href='appointment.php'\">Appointment</div>";
        }
        ?>
    </div>
    <div class="user-info">
        <?php
        if (isset($email)) {
            echo "<p>Welcome, $email</p>";
        } else {
            echo "<p>No user information available.</p>";
        }
        ?>
    </div>
</body>
</html>