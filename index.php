<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Option</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('../tiles/img/log.jpeg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .navbar {
            width: 100%;
            background: rgba(0, 0, 0, 0.5);
            position: fixed;
            background: url('../tiles/img/nav1.jpeg') no-repeat center center fixed;
            top: 0;
            left: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
            z-index: 1000;
        }
        .navbar img {
            height: 50px;
        }
        .button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 100px; /* Adjusted for navbar height */
        }
        .button-container button {
            margin: 10px;
            padding: 15px 30px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 50px; /* Oval shape */
            background: linear-gradient(135deg, #ff7e5f, #feb47b); /* Gradient color */
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s, color 0.3s;
        }
        .button-container button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #feb47b, #ff7e5f); /* Reverse gradient on hover */
        }
        .button-container button:active {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <img src="../tiles/img/logo.png" alt="Logo">
    </div>
    <div class="button-container">
        <button onclick="location.href='mainpagepatient.php'">Patient</button>
        <button onclick="location.href='mainpagedocter.php'">Doctor</button>
    </div>
</body>
</html>