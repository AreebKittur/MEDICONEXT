<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

// Get the success message from URL parameters
$message = isset($_GET['message']) ? $_GET['message'] : 'Operation successful!';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - MedicoNext</title>
    <style>
        /* Reset default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #e0f7fa; /* Light blue background */
            color: #333;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .success-container {
            background-color: #ffffff;
            padding: 50px;
            border-radius: 10px;
            border: 5px solid #00bfa5; /* Border added here */
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 80%;
            max-width: 700px;
            animation: fadeIn 1s ease-in-out;
        }

        .success-container h1 {
            color: #00bfa5;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .success-container p {
            font-size: 1.2rem;
            color: #444;
            margin-bottom: 30px;
        }

        .success-container a {
            display: inline-block;
            padding: 12px 24px;
            background-color: #00bfa5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }

        .success-container a:hover {
            background-color: #00796b;
        }

        /* Fade In Animation */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>
<body>

    <!-- Success Message Container -->
    <div class="success-container">
        <h1>Success</h1>
        <p><?php echo htmlspecialchars($message); ?></p>
        <a href="hospital_dashboard.php">Back to Dashboard</a>
    </div>

</body>
</html>
