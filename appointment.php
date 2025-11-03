<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            justify-content: center;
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
        .table-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            animation: fadeIn 1s ease-in-out;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px;
            background-color: #e0f7fa; /* Light blue background */
            border-radius: 10px; /* Rounded edges */
            overflow: hidden; /* Ensure rounded corners */
            animation: fadeIn 1s ease-in-out;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        tr:hover {
            background-color: #b2ebf2; /* Hover effect */
        }
        .button-container {
            margin-top: 20px;
        }
        .button-container button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: background 0.3s;
        }
        .button-container button:hover {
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
        <h2>Appointment Details</h2>
        <?php
        if (isset($_GET['email'])) {
            $email = urldecode($_GET['email']);
            echo "<p>Email: $email</p>";
        } else {
            echo "<p>No email provided.</p>";
        }
        ?>
    </div>
    <div class="table-container">
        <?php
        if (isset($email)) {
            // Connect to the database
            $server = mysqli_connect("localhost", "root", "", "medikit");
            if (!$server) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Fetch the username corresponding to the email from the doctor table
            $query = "SELECT username FROM doctor WHERE email='$email'";
            $result = mysqli_query($server, $query);
            if (!$result) {
                die("Query failed: " . mysqli_error($server));
            }

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $username = $row['username'];

                // Check if a table with the username exists
                $check_table_query = "SHOW TABLES LIKE '$username'";
                $check_table_result = mysqli_query($server, $check_table_query);
                if (mysqli_num_rows($check_table_result) > 0) {
                    // Fetch the appointment data from the table with the username
                    $query = "SELECT * FROM `$username`";
                    $result = mysqli_query($server, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($server));
                    }

                    // Display the appointment data in a table
                    echo "<table>";
                    echo "<tr><th>Date</th><th>Token</th><th>Rating</th><th>Patient Name</th></tr>";
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr><td>" . $row['date'] . "</td><td>" . $row['token'] . "</td><td>" . $row['rating'] . "</td><td>" . $row['patient_name'] . "</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>No appointments found for this user.</p>";
                }
            } else {
                echo "<p>No doctor found with this email.</p>";
            }

            // Close the database connection
            mysqli_close($server);
        }
        ?>
    </div>
    <div class="button-container">
        <?php
        if (isset($email)) {
            echo "<button onclick=\"location.href='webcam.php?email=" . urlencode($email) . "'\">Go to Webcam</button>";
        }
        ?>
    </div>
</body>
</html>