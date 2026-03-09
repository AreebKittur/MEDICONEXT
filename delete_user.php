<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    echo "Unauthorized access!";
    exit();
}

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mediconext";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']); // Ensure it's an integer

    // Delete related records from medical_record
    $deleteMedicalRecords = "DELETE FROM medical_record WHERE u_id = ?";
    $stmt1 = $conn->prepare($deleteMedicalRecords);
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();
    $stmt1->close();

    // Now delete the user
    $deleteUser = "DELETE FROM user WHERE u_id = ?";
    $stmt2 = $conn->prepare($deleteUser);
    $stmt2->bind_param("i", $user_id);
    if ($stmt2->execute()) {
        echo "User deleted successfully";
    } else {
        echo "Error deleting user: " . $conn->error;
    }
    $stmt2->close();
}

$conn->close();
?>
