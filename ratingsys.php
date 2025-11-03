<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating System</title>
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
        .rating-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .rating-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .stars {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .stars input {
            display: none;
        }
        .stars label {
            font-size: 30px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }
        .stars input:checked ~ label,
        .stars input:hover ~ label,
        .stars label:hover ~ label {
            color: #ff7e5f;
        }
        .stars input:checked ~ label:hover,
        .stars input:hover ~ label:hover,
        .stars label:hover ~ label:hover {
            color: #feb47b;
        }
        .submit-button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #fff;
            transition: background 0.3s;
        }
        .submit-button:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
        }
    </style>
</head>
<body>
    <div class="rating-container">
        <h2>Rate doctor</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <div class="stars">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5">&#9733;</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">&#9733;</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">&#9733;</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">&#9733;</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">&#9733;</label>
            </div>
            <input type="submit" class="submit-button" value="Submit">
        </form>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $rating = $_POST['rating'];
            // Connect to the database
            $server = mysqli_connect("localhost", "root", "", "medikit");
            if (!$server) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Insert the rating into the database
            $insert_query = "INSERT INTO ratings (rating) VALUES ('$rating')";
            if (!mysqli_query($server, $insert_query)) {
            // Close the database connection
        
            } else {
                echo "<script>alert('Thank you for your rating!');</script>";
            }

            // Close the database connection
            mysqli_close($server);
        }
        ?>
    </div>
</body>
</html>