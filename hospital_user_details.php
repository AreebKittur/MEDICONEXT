<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: hospital_login.html");
    exit();
}

$user_email = $_SESSION["email"];
$user_id = $_GET['user_id'] ?? '';  

$conn = new mysqli("localhost", "root", "", "mediconext");


// Fetch user details
$user_details = null;
if ($user_id) {
    $result = $conn->query("SELECT * FROM user WHERE u_id = '$user_id'");
    $user_details = $result->fetch_assoc();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #e6f7ff;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            width: 100vw;
            padding: 20px;
        }

        .navbar {
            background: #008080;
            padding: 15px;
            width: 100%;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
        }

        .container {
            background: white;
            width: 90%;
            max-width: 1000px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 80px;
            position: relative;
        }

        .user-info {
            flex: 1;
            text-align: left;
        }

        .user-info h1 {
            color: #008080;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .user-info p {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 8px;
        }

        .profile-section {
            flex: 0.5;
            text-align: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .profile-picture img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #008080;
            box-shadow: 0 5px 15px rgba(0, 128, 128, 0.3);
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 30px;
            font-size: 1.1rem;
            background-color: #008080;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 128, 128, 0.3);
        }

        .btn:hover {
            background-color: #006666;
            transform: scale(1.05);
        }

        .create-btn {
            margin-top: 20px;  /* Added space between image and button */
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #008080;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        footer a {
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="hospital_dashboard.php">⬅ Back to Dashboard</a>
    </div>

    <div class="container">
        <?php if ($user_details): ?>
            <div class="user-info">
                <h1>User Details</h1>
                <p><strong>User ID:</strong> <?= htmlspecialchars($user_details['u_id']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($user_details['Name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user_details['email']) ?></p>
                <p><strong>Contact No:</strong> <?= htmlspecialchars($user_details['contact_no']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($user_details['address']) ?></p>
                
                <button class="btn" id="viewRecordsBtn">View Records</button>
            </div>

            <div class="profile-section">
                <div class="profile-picture">
                    <?php
                    // Check if the user has a profile picture and fetch it from uploads folder
                    $profilePicture = !empty($user_details['profile_pic']) && file_exists('uploads/' . $user_details['profile_pic']) 
                                      ? $user_details['profile_pic'] 
                                      : 'default-avatar.png'; // Fallback to default if no profile image exists
                    ?>
                    <img src="uploads/<?= htmlspecialchars($profilePicture) ?>" alt="User Photo">
                </div>
                <button class="btn create-btn" id="createRecordBtn">Create Record</button>
            </div>
        <?php else: ?>
            <p>No user found with ID: <?= htmlspecialchars($user_id) ?></p>
        <?php endif; ?>
    </div>

    <script>
        document.getElementById('viewRecordsBtn').addEventListener('click', () => {
            window.location.href = `hospital_view_records.php?user_id=<?= $user_id ?>`;
        });

        document.getElementById('createRecordBtn').addEventListener('click', () => {
            window.location.href = `prescription.php?user_id=<?= $user_id ?>`;
        });
    </script>

    <footer>
        <p>&copy; 2025 MedicoNext Hospital | <a href="#">Privacy Policy</a> | <a href="#">Help</a></p>
    </footer>

</body>
</html>
