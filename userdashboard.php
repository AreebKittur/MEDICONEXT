<?php //start php
session_start();
if (!isset($_SESSION["uid"])) {
    header("Location: userlogin.php");
    exit();
}
$uid = $_SESSION["uid"];
$conn = mysqli_connect("localhost", "root", "", "mediconext");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM user WHERE U_id = '$uid'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found!";
    exit();
}
$recent_record_sql = "SELECT * FROM medical_record WHERE U_id = '$uid' ORDER BY mr_id DESC LIMIT 1";
$recent_record_result = mysqli_query($conn, $recent_record_sql);
$medical_records_sql = "SELECT * FROM medical_record WHERE U_id = '$uid' ORDER BY mr_id DESC";
$medical_records_result = mysqli_query($conn, $medical_records_sql);
mysqli_close($conn);
$recent_record = mysqli_fetch_assoc($recent_record_result);  //phpkhatam
?> 


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediconext Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your existing CSS styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .navbar {
            background-color: #0077b6;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar .logo {
            font-size: 1.5em;
            font-weight: bold;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }
        .navbar ul li {
            margin: 0 15px;
        }
        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 1em;
        }
        .navbar ul li a:hover {
            text-decoration: underline;
        }
        .content {
            margin: 20px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .welcome {
            font-size: 1.8em;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .profile-pic {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0077b6;
        }
        .user-id {
            font-size: 0.9em;
            color: #555;
        }
        .summary-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background-color: #0077b6;
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            flex: 1;
            text-align: center;
        }
        .card h3 {
            margin-bottom: 10px;
            font-size: 1.2em;
        }
        .reports {
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #0077b6;
            color: white;
        }
        /* Extend the record_details column */
        table td:nth-child(2), th:nth-child(2) { 
            width: 50%; /* Adjust the width as needed */
            word-wrap: break-word; /* Ensures the text wraps correctly if it's too long */
        }
        .btn {
            background-color: #0077b6;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #005f99;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Mediconext</div>
        <ul>
            <li><a href="logout.php">Logout</a></li> <!-- Link to logout -->
        </ul>
    </div>

    <div class="content">
        <div class="welcome">
            <!-- Display user profile picture and name -->
            <img src="uploads/<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.jpg'; ?>" alt="Profile Picture" class="profile-pic">
            <div>
                Welcome, <?php echo htmlspecialchars($user['Name']); ?><br>
                <span class="user-id">
                    UID: <?php echo htmlspecialchars($user['u_id']); ?>
                </span>
            </div>
        </div>

        <div class="summary-cards">
            <div class="card">
                <h3>Total Reports</h3>
                <p><?php echo mysqli_num_rows($medical_records_result); ?></p>
            </div>
            <div class="card">
                <h3>Recent Activity</h3>
                <?php
                // Check if a recent record exists and display its details
                if ($recent_record) {
                    echo "<p>Recently Uploaded: " . htmlspecialchars($recent_record['record_details']) . "</p>";
                    echo "<p>Uploaded on: " . htmlspecialchars($recent_record['upload_date']) . "</p>";
                } else {
                    echo "<p>No recent activity.</p>";
                }
                ?>
            </div>
        </div>

        <div class="reports">
            <h2>My Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>mr_id</th>
                        <th>record_details</th>
                        <th>upload_date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Reset the result pointer and loop through all medical records for the logged-in user
                    mysqli_data_seek($medical_records_result, 0);
                    while ($record = mysqli_fetch_assoc($medical_records_result)) {
                        echo "<tr>
                                <td>{$record['mr_id']}</td>
                                <td>" . htmlspecialchars($record['record_details']) . "</td>
                                <td>{$record['upload_date']}</td>
                                <td>
                                    <a href='view_report.php?mr_id={$record['mr_id']}' class='btn'>View</a>
                                    <a href='download_report.php?mr_id={$record['mr_id']}' class='btn'>Download as PDF</a>
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="smart-card">
            <h2>Download Smart Card</h2>
            <a href="generate_smart_card.php" class="btn">Download</a>
        </div>
    </div>
</body>
</html>
