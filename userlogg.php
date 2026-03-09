<?php
session_start(); 

// Connect to database
$conn = mysqli_connect("localhost", "root", "", "mediconext");

// Get user input
$uid = $_POST['unique_id'];
$pass = $_POST['password'];

// Query to check user
$sql = "SELECT * FROM user WHERE u_id = '$uid' AND password = '$pass'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Check if user exists
if ($user) {
    $_SESSION["uid"] = $uid;

    ?>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Successful</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, #00aaff, #004c6d);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .message-container {
                background-color: #ffffff;
                border-radius: 15px;
                box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
                padding: 40px;
                width: 350px;
                text-align: center;
            }
            .message-container h2 {
                font-size: 2em;
                color: #0077b6;
                margin-bottom: 20px;
                font-weight: bold;
            }
            .message-container p {
                font-size: 1.1em;
                color: #555;
                margin-bottom: 30px;
            }
            .btn {
                background-color: #0077b6;
                color: white;
                font-size: 1em;
                padding: 12px 20px;
                border-radius: 8px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: background-color 0.3s ease;
            }
            .btn:hover {
                background-color: #005f99;
            }
            .icon {
                font-size: 3em;
                color: #0077b6;
                margin-bottom: 20px;
            }
            .message-container .note {
                font-size: 0.9em;
                color: #777;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="message-container">
            <div class="icon">
                <i class="fa fa-check-circle"></i> <!-- Success icon -->
            </div>
            <h2>Login Successful</h2>
            <p>Welcome to Mediconext, <?php echo htmlspecialchars($uid); ?>!</p>
            <p>Redirecting you to your dashboard...</p>
            <a href="userdashboard.php" class="btn">Go to Dashboard</a>
            <p class="note">If not redirected automatically, <a href="userdashboard.php" style="color: #0077b6;">click here</a>.</p>
        </div>
        <script>
            // Redirect after 4 seconds
            setTimeout(function() {
                window.location.href = 'userdashboard.php';
            }, 4000); // Redirect after 4 seconds
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    </body>
    </html>
    <?php
} else {
    ?>
    <!-- Login Failed -->
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Failed</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 0;
                background: linear-gradient(135deg, #f44336, #d32f2f);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .message-container {
                background-color: #ffffff;
                border-radius: 15px;
                box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
                padding: 40px;
                width: 350px;
                text-align: center;
            }
            .message-container h2 {
                font-size: 2em;
                color: #d32f2f;
                margin-bottom: 20px;
                font-weight: bold;
            }
            .message-container p {
                font-size: 1.1em;
                color: #555;
                margin-bottom: 30px;
            }
            .btn {
                background-color: #d32f2f;
                color: white;
                font-size: 1em;
                padding: 12px 20px;
                border-radius: 8px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: background-color 0.3s ease;
            }
            .btn:hover {
                background-color: #b71c1c;
            }
            .icon {
                font-size: 3em;
                color: #d32f2f;
                margin-bottom: 20px;
            }
            .message-container .note {
                font-size: 0.9em;
                color: #777;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="message-container">
            <div class="icon">
                <i class="fa fa-times-circle"></i> <!-- Error icon -->
            </div>
            <h2>Login Failed</h2>
            <p>Your login attempt was unsuccessful.</p>
            <p>Please check your credentials and try again.</p>
            <a href="userlogin.php" class="btn">Go Back to Login</a>
            <p class="note">If not redirected automatically, <a href="userlogin.php" style="color: #d32f2f;">click here</a>.</p>
        </div>

        <script>
            // Redirect after 4 seconds
            setTimeout(function() {
                window.location.href = 'userlogin.php';
            }, 4000); // Redirect after 4 seconds
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    </body>
    </html>
    <?php
}
$conn->close();
?>