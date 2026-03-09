<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "mediconext");


if (!isset($_SESSION['hospital_id'])) {
    die("<script>alert('Error: You must be logged in to view this page.'); window.location='hospital_login.html';</script>");
}

$hospital_id = $_SESSION['hospital_id']; // Get hospital ID from session


$sql = "SELECT doctor_id, doctor_name, specialization, contact_no FROM doctor WHERE hospital_id = '$hospital_id'";
$result = $conn->query($sql);

// Handle doctor deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM doctor WHERE doctor_id = '$delete_id' AND hospital_id = '$hospital_id'";
    if ($conn->query($sql_delete) === TRUE) {
        echo "<script>alert('Doctor deleted successfully!'); window.location='list_of_doctors.php';</script>";
    } else {
        echo "<script>alert('Error deleting doctor: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Doctors - MedicoNext</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #e6f7ff; padding: 20px; }
        .navbar { background-color: #008080; padding: 10px; text-align: center; }
        .navbar a { color: white; text-decoration: none; font-size: 18px; padding: 10px 15px; border-radius: 4px; }
        .navbar a:hover { background-color: #00bfa5; }
        .content-container { max-width: 800px; margin: 40px auto; padding: 30px; background-color: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .content-container h1 { text-align: center; color: #008080; margin-bottom: 20px; font-size: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #008080; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #d0f0f5; }
        .delete-btn { background-color: #e74c3c; color: white; padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; }
        .delete-btn:hover { background-color: #c0392b; }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="hospital_dashboard.php">⬅ Back to Dashboard</a>
    </div>

    <!-- Content Container -->
    <div class="content-container">
        <h1>List of Doctors</h1>
        <p>Below are the doctors registered under your hospital.</p>

        <table>
            <thead>
                <tr>
                    <th>Doctor ID</th>
                    <th>Doctor Name</th>
                    <th>Specialization</th>
                    <th>Contact No</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['doctor_id']}</td>
                                <td>{$row['doctor_name']}</td>
                                <td>{$row['specialization']}</td>
                                <td>{$row['contact_no']}</td>
                                <td><a href='list_of_doctors.php?delete_id={$row['doctor_id']}' class='delete-btn'>Delete</a></td>
                              </tr>";
                    }
                } else {
                    echo '<tr><td colspan="5">No doctors found for your hospital.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>

<?php

?>