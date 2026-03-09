<?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hospital_id = $_POST['hospital_id'];
    $status = $_POST['status'];

    // Update the status in the hospital table
    $updateQuery = "UPDATE hospital SET Status = ? WHERE hospital_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("si", $status, $hospital_id);

    if ($stmt->execute()) {
        echo "Status updated successfully";
    } else {
        echo "Error updating status";
    }

    // Close the statement and connection
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
