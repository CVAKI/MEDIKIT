<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Connect to the database
    $server = mysqli_connect("localhost", "root", "");
    if (!$server) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Select the database
    mysqli_select_db($server, "medikit");

    // Query to get all doctors
    $result = mysqli_query($server, "SELECT username FROM doctor");
    if (!$result) {
        die("Query failed: " . mysqli_error($server));
    }

    // Create tables for each doctor
    while ($row = mysqli_fetch_assoc($result)) {
        $doctor_name = $row['username'];
        $create_table_query = "CREATE TABLE IF NOT EXISTS `$doctor_name` (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            rating INT(11) NOT NULL,
            date DATE NOT NULL,
            patient_name VARCHAR(50) NOT NULL,
            token VARCHAR(50) NOT NULL
        )";
        if (!mysqli_query($server, $create_table_query)) {
            echo "Error creating table for $doctor_name: " . mysqli_error($server) . "<br>";
        }
    }

    // Close the database connection
    mysqli_close($server);

    // Redirect to doctorsection.php
    header("Location: doctorsection.php");
    exit();
    ?>
</body>
</html>