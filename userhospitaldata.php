<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Section</title>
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
        .header {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            padding: 10px;
            position: absolute;
            top: 0;
            right: 0;
        }
        .back-button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: background 0.3s;
        }
        .back-button:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
        }
        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }
        .button-container button {
            margin: 10px;
            padding: 15px 30px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .button-container button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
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
    <script>
        function takeAppointment(username, email) {
            if (confirm("Do you want to take an appointment?")) {
                window.location.href = "userhospitaldata.php?username=" + username + "&email=" + email + "&take_appointment=true";
            }
        }
    </script>
</head>
<body>
    <div class="header">
        <?php
        if (isset($_GET['email'])) {
            $email = $_GET['email'];
            echo "<button class='back-button' onclick=\"location.href='userinterface1.php?email=" . urlencode($email) . "'\">Back</button>";
        } else {
            echo "<button class='back-button' onclick=\"location.href='userinterface1.php'\">Back</button>";
        }
        ?>
    </div>
    <h1>Doctor Section</h1>
    <div class="button-container">
        <?php
        // Connect to the database
        $server = mysqli_connect("localhost", "root", "", "medikit");
        if (!$server) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Fetch the doctor table
        $query = "SELECT username FROM doctor";
        $result = mysqli_query($server, $query);
        if (!$result) {
            die("Query failed: " . mysqli_error($server));
        }

        // Create buttons for each username
        while ($row = mysqli_fetch_assoc($result)) {
            $username = $row['username'];
            echo "<button onclick=\"takeAppointment('$username', '" . urlencode($email) . "')\">$username</button>";
        }

        // Close the database connection
        mysqli_close($server);
        ?>
    </div>

    <div class="table-container">
        <?php
        if (isset($_GET['username']) && isset($_GET['email'])) {
            $username = $_GET['username'];
            $email = urldecode($_GET['email']);

            // Connect to the database
            $server = mysqli_connect("localhost", "root", "", "medikit");
            if (!$server) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Fetch the user's name based on the email
            $user_query = "SELECT username FROM patient WHERE email='$email'";
            $user_result = mysqli_query($server, $user_query);
            if (!$user_result) {
                die("Query failed: " . mysqli_error($server));
            }
            $user_row = mysqli_fetch_assoc($user_result);
            $patient_name = $user_row['username'];

            if (isset($_GET['take_appointment']) && $_GET['take_appointment'] == 'true') {
                // Get the current date
                $current_date = date('Y-m-d');

                // Check if the email already exists in the table
                $check_email_query = "SELECT * FROM `$username` WHERE patient_name='$email'";
                $check_email_result = mysqli_query($server, $check_email_query);
                if (mysqli_num_rows($check_email_result) > 0) {
                    echo "<script>alert('You have already taken an appointment.');</script>";
                } else {
                    // Check the current number of rows in the table
                    $query = "SELECT COUNT(*) as total_rows FROM `$username`";
                    $result = mysqli_query($server, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($server));
                    }
                    $row = mysqli_fetch_assoc($result);
                    $total_rows = $row['total_rows'];

                    // Check if slots are available
                    if ($total_rows >= 10) {
                        echo "<script>alert('The slot has been filled');</script>";
                    } else {
                        // Check the current max token value
                        $query = "SELECT MAX(token) as max_token FROM `$username`";
                        $result = mysqli_query($server, $query);
                        if (!$result) {
                            die("Query failed: " . mysqli_error($server));
                        }
                        $row = mysqli_fetch_assoc($result);
                        $max_token = $row['max_token'] ? $row['max_token'] + 1 : 1;

                        // Insert the new appointment
                        $insert_query = "INSERT INTO `$username` (date, token, rating, patient_name) VALUES ('$current_date', '$max_token', 0, '$email')";
                        if (!mysqli_query($server, $insert_query)) {
                            die("Insert query failed: " . mysqli_error($server));
                        }
                    }
                }
            }

            // Fetch the appointment data for the selected doctor
            $query = "SELECT date, token, rating, patient_name FROM `$username`";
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

            // Close the database connection
            mysqli_close($server);
        }
        ?>
    </div>
</body>
</html>