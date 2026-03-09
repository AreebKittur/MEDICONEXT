<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $h_name = $_POST['hospitalName'];
    $pass = $_POST['password'];
    $email = $_POST['email'];
    $phno = $_POST['contact'];
    $addr = $_POST['address'];
    $city = $_POST['city'];
    $country = $_POST['country'];
    $status = "active";

    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "mediconext");

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Insert data into hospital table
    $sql = mysqli_query($conn, "INSERT INTO hospital VALUES (null, '$h_name', '$pass', '$email', '$phno', '$addr', '$city', '$country', '$status')");

    if ($sql) {
        // Redirect to success page if registration is successful
        header("Location: hospital_success.php");
        exit(); // Don't forget to exit to prevent further script execution
    } else {
        // Redirect back to registration page if registration fails
        header("Location: hospitalRegistration.php");
        exit(); // Prevent further execution
    }

    // Close the connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Registration - MedicoNext</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #ffffff, #1f8688); /* Light blue prescription theme background */
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Form Container */
        .form-container {
            max-width: 850px;
            width: 100%;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .form-container:hover {
            transform: scale(1.02);
        }

        .form-container h1 {
            text-align: center;
            color: #009688; /* Teal color */
            margin-bottom: 25px;
            font-size: 2rem;
            text-transform: uppercase;
        }

        /* Flexbox layout for left and right */
        .content {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .left-box,
        .right-box {
            flex: 1;
        }

        .form-container label {
            display: block;
            margin-bottom: 10px;
            font-size: 1.1rem;
            color: #333;
        }

        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container input[type="password"],
        .form-container input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #00bfa5; /* Prescription green border */
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            background: #f1f8f6; /* Light prescription background */
        }

        /* Focus styles */
        .form-container input[type="text"]:focus,
        .form-container input[type="email"]:focus,
        .form-container input[type="password"]:focus,
        .form-container input[type="tel"]:focus {
            border-color: #00897b; /* Darker green on focus */
            background: #e3f2f1; /* Lighter background on focus */
        }

        /* Submit Button */
        .form-container button {
            padding: 15px 30px;
            background-color: #009688; /* Teal button */
            color: white;
            font-size: 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%; /* Button takes the full width of the container */
            margin-top: 20px; /* Add some margin above the button */
            transition: background 0.3s ease;
        }

        .form-container button:hover {
            background-color: #00796b; /* Darker teal on hover */
        }

        /* Link to login page */
        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: #009688; /* Teal for the link */
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #004d40; /* Darker teal on hover */
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .content {
                flex-direction: column;
            }

            .form-container h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Hospital Registration</h1>

        <form method="POST">
            <div class="content">
                <!-- Left Box (Form Fields) -->
                <div class="left-box">
                    <label for="hospitalName">Hospital Name</label>
                    <input type="text" id="hospitalName" name="hospitalName" placeholder="Enter Hospital Name" required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter Email" required>

                    <label for="contact">Contact No.</label>
                    <input type="tel" id="contact" name="contact" placeholder="Enter Contact Number" required>
                </div>

                <!-- Right Box (Additional Info) -->
                <div class="right-box">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter Hospital Address" required>

                    <label for="city">City</label>
                    <input type="text" id="city" name="city" placeholder="Enter City" required>

                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" placeholder="Enter Country" required>
                </div>
            </div>

            <!-- Register Button (Full-width) -->
            <button type="submit">Register Hospital</button>
        </form>

        <!-- Link to login page -->
        <div class="login-link">
            <p>Already have an account? <a href="hospital_login.html">Login here</a></p>
        </div>
    </div>

</body>
</html>
