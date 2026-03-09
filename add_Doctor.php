<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: hospital_login.php");
    exit();
}

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture form data
    $d_name = $_POST['doctorName'];
    $speci = $_POST['specialization'];
    $phno = $_POST['contactNo'];
    $h_id = $_POST['hospitalId'];

    // Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "mediconext");

    // Check the connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Insert the doctor into the database
    $sql = mysqli_query($conn, "INSERT INTO doctor (doctor_name, specialization, contact_no, hospital_id) 
                                VALUES ('$d_name', '$speci', '$phno', '$h_id')");

    if ($sql) {
        // Redirect to success page
        header("Location: success.php?message=Doctor%20Added%20Successfully");
        exit();
    } else {
        echo "<script>
                alert('Error adding doctor: " . mysqli_error($conn) . "');
              </script>";
    }

    // Close the connection
    mysqli_close($conn);
}

// Retrieve the hospital ID from the session
$email = $_SESSION["email"];
$conn = mysqli_connect("localhost", "root", "", "mediconext");
$SQL = mysqli_query($conn, "SELECT * FROM hospital WHERE email='$email'");
$res = mysqli_fetch_array($SQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor - MedicoNext</title>
    <style>
        /* Reset default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* Light sky blue background */
            color: #333;
            padding: 20px;
        }

        /* Navigation Bar */
        .navbar {
            background-color: #008080; /* Teal for the hospital theme */
            padding: 10px 20px;
            text-align: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .navbar a:hover {
            background-color: #00bfa5;
        }

        /* Form Container */
        .form-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #00bfa5; /* Soft green border */
        }

        .form-container h1 {
            text-align: center;
            color: #008080;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
        }

        .form-container label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-container input,
        .form-container select {
            margin-bottom: 20px;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #00bfa5; /* Soft green border */
            border-radius: 6px;
            outline: none;
        }

        .form-container input:focus,
        .form-container select:focus {
            border-color: #005959; /* Darker green on focus */
        }

        .form-container button {
            padding: 15px;
            background-color: #00bfa5;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            border-radius: 6px;
        }

        .form-container button:hover {
            background-color: #005959;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="hospital_dashboard.php"> ⬅ Back to Dashboard</a>
    </div>

    <!-- Form Container -->
    <div class="form-container">
        <h1>Add Doctor</h1>

        <form method="POST" action="add_doctor.php">

            <!-- Doctor Name -->
            <label for="doctorName">Doctor Name</label>
            <input type="text" id="doctorName" name="doctorName" placeholder="Enter Doctor Name" required>

            <!-- Specialization -->
            <label for="specialization">Specialization</label>
            <input type="text" id="specialization" name="specialization" placeholder="Enter Specialization" required>

            <!-- Contact Number -->
            <label for="contactNo">Contact Number</label>
            <input type="text" id="contactNo" name="contactNo" placeholder="Enter Contact Number" required>

            <!-- Hospital ID (hidden) -->
            <input type="text" id="hospitalId" name="hospitalId" value="<?php echo $res['0']; ?>" required hidden>

            <!-- Submit Button -->
            <button type="submit">Add Doctor</button>
        </form>
    </div>

</body>
</html>
