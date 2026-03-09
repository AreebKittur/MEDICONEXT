<?php
session_start();
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

$message = "✅ You have successfully logged out. Redirecting to landing page...";
$redirect = "mediconext.html";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .message-container {
            text-align: center;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .message {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
    <script>
        setTimeout(function() {
            window.location.href = "<?= $redirect ?>";
        }, 3000); // Redirect after 3 seconds
    </script>
</head>
<body>

<div class="message-container">
    <p class="message"><?= $message ?></p>
    <p>You will be redirected in 3 seconds...</p>
</div>

</body>
</html>
