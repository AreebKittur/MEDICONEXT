<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "mediconext";

// Create a database connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables for status messages
$status = "";
$message = "";
$redirect_url = "";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL query
    $query = "SELECT * FROM admin WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($password === $row['password']) {  
            $_SESSION['admin_username'] = $row['username'];
            $status = "success";
            $message = "Login Successful! Redirecting to Dashboard...";
            $redirect_url = "admin_dashboard.php";
        } else {
            $status = "error";
            $message = "Incorrect Password or Admin Not Found! Redirecting to Login...";
            $redirect_url = "admin_log.php";
        }
    } else {
        $status = "error";
        $message = "Incorrect Password or Admin Not Found! Redirecting to Login...";
        $redirect_url = "admin_log.php";
    }
}

$conn->close();

if (!empty($status)) {
    echo "<script>setTimeout(function(){ window.location.href = '$redirect_url'; }, 3000);</script>";
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Message - MedicoNext</title>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #f8cdda, #1c92d2);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                text-align: center;
            }

            .message-container {
                background-color: white;
                width: 400px;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                animation: fadeIn 1s ease-in-out;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .success {
                background-color: #d4edda;
                color: #155724;
                border: 3px solid #28a745;
            }

            .error {
                background-color: #f8d7da;
                color: #721c24;
                border: 3px solid #dc3545;
            }

            .redirect-button {
                margin-top: 15px;
                padding: 12px 20px;
                background-color: #008080;
                color: white;
                border: none;
                font-size: 1rem;
                border-radius: 10px;
                cursor: pointer;
                transition: 0.3s;
            }

            .redirect-button:hover {
                background-color: #005959;
            }
        </style>
    </head>
    <body>
        <div class="message-container <?php echo $status; ?>">
            <p><strong><?php echo $message; ?></strong></p>
            <button class="redirect-button" onclick="window.location.href='<?php echo $redirect_url; ?>'">
                Click Here If Not Redirected
            </button>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MedicoNext</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8cdda, #1c92d2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .login-container {
            background-color: white;
            width: 400px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            animation: slideIn 1s ease-in-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #008080;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-top: 10px;
            font-size: 1rem;
            color: #333;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border: 2px solid #00bfa5;
            border-radius: 8px;
            font-size: 1rem;
            transition: 0.3s;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #005959;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #008080;
            border: none;
            color: white;
            font-size: 1.1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #005959;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>

        <form action="" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
