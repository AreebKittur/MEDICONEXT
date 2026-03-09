<?php
// Redirect automatically after 3 seconds
header("refresh:3; url=hospital_login.html"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - MedicoNext</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #ffffff, #1f8688); /* Light blue prescription theme background */
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Success message container */
        .success-container {
            max-width: 600px;
            width: 100%;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .success-container:hover {
            transform: scale(1.02);
        }

        .success-container h1 {
            color: #4CAF50; /* Green color for success */
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .success-container p {
            color: #333;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        /* Link to the login page */
        .back-link {
            margin-top: 20px;
            text-align: center;
        }

        .back-link a {
            color: #009688;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .back-link a:hover {
            color: #004d40; /* Darker teal on hover */
        }

    </style>
</head>
<body>

    <div class="success-container">
        <h1>Registration Successful!</h1>
        <p>Congratulations! Your hospital has been successfully registered in the system.</p>

        <p>You will be redirected to the login page shortly...</p>

        <div class="back-link">
            <p>If you are not redirected, <a href="hospital_login.html">click here to login</a></p>
        </div>
    </div>

</body>
</html>
