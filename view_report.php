<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["uid"])) {
    header("Location: userlogin.php");
    exit();
}

// Get the record ID from the query string
if (isset($_GET['mr_id'])) {
    $mr_id = $_GET['mr_id'];

    // Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "mediconext");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch the medical record details from the database
    $sql = "SELECT * FROM medical_record WHERE mr_id = '$mr_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $record = mysqli_fetch_assoc($result);
        $doctor_id = $record['doctor_id']; // Get doctor_id from medical record
    } else {
        echo "Record not found!";
        exit();
    }

    // Fetch user details from the user table
    $user_id = $_SESSION["uid"]; // Get the logged-in user's ID
    $user_sql = "SELECT * FROM user WHERE U_id = '$user_id'";
    $user_result = mysqli_query($conn, $user_sql);

    if (mysqli_num_rows($user_result) > 0) {
        $user = mysqli_fetch_assoc($user_result);
    } else {
        echo "User not found!";
        exit();
    }

    // Fetch doctor details from the doctor table
    $doctor_sql = "SELECT * FROM doctor WHERE doctor_id = '$doctor_id'";
    $doctor_result = mysqli_query($conn, $doctor_sql);

    if (mysqli_num_rows($doctor_result) > 0) {
        $doctor = mysqli_fetch_assoc($doctor_result);
    } else {
        echo "Doctor not found!";
        exit();
    }

    mysqli_close($conn);
} else {
    echo "No record ID provided!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Record</title>
    <style>
        /* General body styling */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
        }

        /* Container for the main content */
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 30px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Header styling */
        h2 {
            text-align: center;
            color: #1e7e34;
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* User Details section */
        .user-details, .doctor-details {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .user-details h3, .doctor-details h3 {
            color: #1e7e34;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .user-details p, .doctor-details p {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
        }

        /* Record Details section */
        .record-details {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .record-details p {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
            width: 48%;
        }

        .record-details p strong {
            width: 100%;
            color: #333;
        }

        /* Prescription box styling */
        .prescription-box {
            background-color: #f9fafb;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            min-height: 250px;
            max-width: 100%;
        }

        /* Button styling */
        .btn {
            display: inline-block;
            background-color: #1e7e34;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: #155d27;
        }

        /* Add space between sections */
        .record-details p {
            margin: 10px 0;
        }

        .user-details p, .doctor-details p {
            margin: 8px 0;
        }

        /* Responsive Design for Smaller Screens */
        @media (max-width: 768px) {
            .container {
                width: 95%;
            }

            h2 {
                font-size: 22px;
            }

            .btn {
                width: 100%;
                padding: 12px;
            }

            .record-details p {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Medical Record Details</h2>

        <!-- User Details First -->
        <div class="user-details">
            <h3>User Details</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['Name']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
            <p><strong>Contact No:</strong> <?php echo htmlspecialchars($user['contact_no']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <!-- Doctor Details -->
        <div class="doctor-details">
            <h3>Doctor Details</h3>
            <p><strong>Doctor Name:</strong> <?php echo htmlspecialchars($doctor['doctor_name']); ?></p>
            <p><strong>Specialization:</strong> <?php echo htmlspecialchars($doctor['specialization']); ?></p>
        </div>

        <!-- Record Details Section -->
        <div class="record-details">
            <p><strong>RECORD ID:</strong> <?php echo htmlspecialchars($record['mr_id']); ?></p>
            <p><strong>UPLOADED ON:</strong> <?php echo htmlspecialchars($record['upload_date']); ?></p>
        </div>

        <!-- Prescription Details Box -->
        <div class="prescription-box">
            <h3><strong>PRESCRIPTION DETAILS:</strong></h3>
            <p><?php echo nl2br(htmlspecialchars($record['record_details'])); ?></p>
        </div>

        <a href="userdashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>
