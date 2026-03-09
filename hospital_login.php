<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mediconext");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    
    $sql = "SELECT * FROM hospital WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        // Store hospital details in session
        $_SESSION["hospital_id"] = $row["hospital_id"];
        $_SESSION["hospital_name"] = $row["hospital_name"];
        $_SESSION["email"] = $row["email"];

        // Success message and redirection
        $message = "✅ Login successful! Redirecting to dashboard...";
        $redirect = "hospital_dashboard.php";
    } else {
        $message = "❌ Invalid login credentials! Redirecting back...";
        $redirect = "hospital_login.html";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Status</title>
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
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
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
    <p class="<?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
        <?= $message ?>
    </p>
    <p>You will be redirected in 3 seconds...</p>
</div>

</body>
</html>