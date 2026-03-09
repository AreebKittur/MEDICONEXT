<?php
session_start();
session_unset();  // Unset all session variables
session_destroy();  // Destroy the session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Successful</title>
    <meta http-equiv="refresh" content="3;url=mediconext.html"> <!-- Auto redirect after 3 seconds -->
    <style>
        #logoutSuccessContainer {
            display: block;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            background-color: #ffffff; /* White background */
            color: #2d6a4f; /* Green text */
            padding: 30px 20px; /* Increased padding for more height */
            border-radius: 10px;
            width: 30%;  
            min-width: 250px;
            min-height: 180px; /* Minimum height for the container */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
            border: 2px solid #2d6a4f; /* Green border */
        }

        #logoutSuccessContainer h2, 
        #logoutSuccessContainer p {
            color: #2d6a4f; /* Green text */
        }

        #logoutSuccessContainer button {
            background-color: #2d6a4f; /* Green button */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #logoutSuccessContainer button:hover {
            background-color: #40916c;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div id="logoutSuccessContainer">
    <h2>Logout Successful</h2>
    <p>You have been successfully logged out.</p>
    <p>Redirecting to login page in <span id="countdown">3</span> seconds...</p>
    <button onclick="redirectToLogin()">Go to Login</button>
</div>

<script>
    function redirectToLogin() {
        window.location.href = "mediconext.html";
    }

    // Countdown Timer
    let seconds = 3;
    let countdownElement = document.getElementById("countdown");

    let countdownInterval = setInterval(() => {
        seconds--;
        countdownElement.textContent = seconds;
        if (seconds <= 0) {
            clearInterval(countdownInterval);
        }
    }, 1000);
</script>

</body>
</html>
