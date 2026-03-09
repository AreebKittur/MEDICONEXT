<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mediconext");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $doctor_id = $_POST['doctor_id'];
    $prescription = $_POST['prescription'];

    $sql = "SELECT hospital_id, doctor_name FROM doctor WHERE doctor_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $doctor_data = $result->fetch_assoc();
        $hospital_id = $doctor_data['hospital_id'];
        $doctor_name = $doctor_data['doctor_name'];

        $insert_sql = "INSERT INTO medical_record (record_details, upload_date, u_id, hospital_id, doctor_id) 
                       VALUES (?, NOW(), ?, ?, ?)";
        $stmt_insert = $conn->prepare($insert_sql);
        $stmt_insert->bind_param("ssss", $prescription, $user_id, $hospital_id, $doctor_id);
        $stmt_insert->execute();

        if ($stmt_insert->affected_rows > 0) {
            // Redirect with user_id and doctor_name in the URL for the success message
            header("Location: prescription_success.php?user_id=$user_id&doctor_name=" . urlencode($doctor_name));
            exit();
        } else {
            echo "<p>Error submitting prescription. Please try again.</p>";
        }
    } else {
        echo "<p>Error: Hospital information not found for the selected doctor.</p>";
    }
}

$conn->close();
?>
