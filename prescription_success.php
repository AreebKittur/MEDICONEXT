<?php
// Retrieve the user ID and doctor name from the URL query parameters
$user_id = $_GET['user_id'] ?? 'Unknown';
$doctor_name = $_GET['doctor_name'] ?? 'Unknown';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - MedicoNext</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f7ff;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #008080;
            font-size: 2rem;
            margin-bottom: 20px;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            background: #008080;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            border-radius: 8px;
            transition: 0.3s;
        }
        a:hover {
            background: #006666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Prescription Successfully Submitted!</h1>
        <p>The prescription for <strong>User ID: <?= htmlspecialchars($user_id) ?></strong> has been recorded under <strong>Doctor: <?= htmlspecialchars($doctor_name) ?></strong>.</p>
        <p>You can review the details on the user dashboard. </p>
        <a href="hospital_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
