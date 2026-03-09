<?php
// Start the session
session_start();

$conn = new mysqli("localhost", "root", "", "mediconext");

$user_id = $_GET['user_id'] ?? $_POST['user_id'] ?? '';
$user = $conn->query("SELECT * FROM user WHERE u_id = '$user_id'")->fetch_assoc();
$doctors = $conn->query("SELECT doctor_id, doctor_name FROM doctor");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn->query("INSERT INTO prescriptions (user_id, doctor_id, details) 
                  VALUES ('{$_POST['user_id']}', '{$_POST['doctor_id']}', '{$_POST['prescription']}')");
    echo "Saved!";
}



$doctor_sql = "SELECT doctor_id, doctor_name FROM doctor";
$doctor_result = $conn->query($doctor_sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Prescription - MedicoNext</title>
    <style>
        /* Reset default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Full-page styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e6f7ff; /* MedicoNext Theme */
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full screen */
            width: 100vw; /* Full width */
            padding: 20px;
        }

        /* Navigation Bar */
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
            transition: 0.3s;
            background: rgba(255, 255, 255, 0.2);
        }

        .navbar a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Main Layout */
        .container {
            background: white;
            width: 90%;
            max-width: 1200px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 50px; /* Space between user details and form */
            align-items: flex-start;
            margin-top: 80px; /* Avoid overlap with navbar */
        }

        /* User Details Section */
        .user-details {
            width: 35%; /* User details on the left */
            text-align: left;
            padding-right: 20px;
            border-right: 2px solid #ddd;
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

        /* Prescription Form */
        .prescription-form {
            width: 60%;
        }

        label {
            font-size: 1.2rem;
            display: block;
            text-align: left;
            color: #333;
            font-weight: bold;
            margin-top: 10px;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            border: 2px solid #008080;
            font-size: 1rem;
            outline: none;
            resize: vertical;
            transition: 0.3s;
            background: #ffffff;
            color: #333;
        }

        select:focus, textarea:focus {
            border-color: #00bfa5;
            box-shadow: 0 0 10px rgba(0, 191, 165, 0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #008080;
            border: none;
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0, 128, 128, 0.3);
        }

        button:hover {
            background: #006666;
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0, 128, 128, 0.5);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                gap: 20px;
            }

            .user-details {
                width: 100%;
                border-right: none;
                border-bottom: 2px solid #ddd;
                padding-bottom: 20px;
                text-align: center;
            }

            .prescription-form {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="hospital_dashboard.php">⬅ Back to Dashboard</a>
    </div>

    <!-- Prescription Form -->
    <div class="container">
        <?php if ($user): ?>
            <!-- User Details Section -->
            <div class="user-details">
                <h1>User Details</h1>
                <p><strong>User ID:</strong> <?= htmlspecialchars($user['u_id']) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($user['Name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Contact No:</strong> <?= htmlspecialchars($user['contact_no']) ?></p>
            </div>

            <!-- Prescription Form -->
            <div class="prescription-form">
                <h1>Create Prescription</h1>
                <form method="POST" action="submit_prescription.php">
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['u_id']) ?>">

                    <!-- Select Doctor -->
                    <label for="doctor_id">Select Doctor:</label>
                    <select name="doctor_id" required>
                        <option value="">Select a Doctor</option>
                        <?php while ($doctor = $doctor_result->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($doctor['doctor_id']) ?>">
                                <?= htmlspecialchars($doctor['doctor_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <!-- Prescription Text -->
                    <label for="prescription">Enter Prescription:</label>
                    <textarea name="prescription" rows="5" placeholder="Enter the prescription details here..." required></textarea>

                    <button type="submit">Submit Prescription</button>
                </form>
            </div>
        <?php else: ?>
            <p>No user found with ID: <?= htmlspecialchars($user_id) ?></p>
        <?php endif; ?>
    </div>

</body>
</html>
