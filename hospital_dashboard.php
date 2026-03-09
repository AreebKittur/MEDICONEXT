<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: hospital_login.html");
    exit();
}

$user_email = $_SESSION["email"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard - MedicoNext</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e6f7ff;
            margin: 0;
            padding: 0;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background-color: #008080;
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            margin-left: 10px;
            transition: 0.3s;
        }

        .navbar a:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .navbar .logout-btn {
            background-color: #e74c3c;
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .navbar .logout-btn:hover {
            background-color: #c0392b;
        }

        /* Main Container */
        .container {
            background: white;
            width: 90%;
            max-width: 1200px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-top: 100px;
            text-align: center;
        }

        h1 {
            color: #008080;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 8px;
        }

        /* Search Bar */
        .search-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .search-container input {
            padding: 12px;
            width: 300px;
            border-radius: 8px;
            border: 2px solid #008080;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .search-container input:focus {
            border-color: #00bfa5;
            box-shadow: 0 0 10px rgba(0, 191, 165, 0.5);
        }

        .search-container button {
            padding: 12px 20px;
            background-color: #008080;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
            margin-left: 10px;
        }

        .search-container button:hover {
            background-color: #006666;
            transform: scale(1.05);
        }

        /* Footer */
        footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            font-size: 14px;
            color: #777;
            background-color: #008080;
            width: 100%;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            bottom: 0;
            left: 0;
        }

        footer a {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #00bfa5;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <a href="#">Search User ID</a>
        <a href="add_Doctor.php">Add Doctor</a>
        <a href="list_of_doctors.php">List of Doctors</a>
        <form action="hospital_logout.php" method="post" style="display: inline;">
            <button type="submit" class="logout-btn">Log Out</button>
        </form>
    </div>

    <!-- Dashboard Content -->
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($user_email); ?>!</h1>
        <p>Manage hospital operations efficiently with MedicoNext.</p>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" id="searchUserId" placeholder="Search User ID">
            <button onclick="searchUserId()">Search</button>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 MedicoNext Hospital | <a href="#">Privacy Policy</a> | <a href="#">Help</a></p>
    </footer>

    <script>
        function searchUserId() {
            const userId = document.getElementById('searchUserId').value.trim();
            if (userId === '') {
                alert('Please enter a User ID to search.');
                return;
            }
            window.location.href = `hospital_user_details.php?user_id=${encodeURIComponent(userId)}`;
        }
    </script>

</body>
</html>
