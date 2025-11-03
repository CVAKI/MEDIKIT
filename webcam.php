<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webcam Access</title>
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
        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            position: absolute;
            bottom: 20px;
        }
        .button-container button {
            margin: 10px;
            padding: 10px 20px;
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
        .webcam-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        video {
            border: 1px solid #ddd;
            width: 640px;
            height: 480px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        video:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
    </style>
    <script>
        let stream;

        function startWebcam() {
            const video = document.querySelector('video');
            if (navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                    .then(function (mediaStream) {
                        stream = mediaStream;
                        video.srcObject = mediaStream;
                    })
                    .catch(function (error) {
                        console.log("Something went wrong!", error);
                    });
            }
        }

        function stopWebcam() {
            const video = document.querySelector('video');
            if (stream) {
                const tracks = stream.getTracks();
                tracks.forEach(track => track.stop());
                video.srcObject = null;
            }
            setTimeout(function() {
                window.location.href = 'ratingsys.php';
            }, 3000); // 3-second delay
        }
    </script>
</head>
<body>
    <div class="webcam-container">
        <video autoplay></video>
    </div>
    <div class="button-container">
        <button onclick="startWebcam()">Call</button>
        <button onclick="stopWebcam()">end</button>
        <button onclick="location.href='doctorsection.php'">Go to Doctor Section</button>
    </div>
</body>
</html>