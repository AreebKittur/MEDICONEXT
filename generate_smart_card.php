<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["uid"])) {
    header("Location: userlogin.php");
    exit();
}

// Get the logged-in user's unique ID from the session
$uid = $_SESSION["uid"];

// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "mediconext");

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user information from the database using the session's UID
$sql = "SELECT * FROM user WHERE U_id = '$uid'";
$result = mysqli_query($conn, $sql);

// Check if the user exists
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found!";
    exit();
}

// Include TCPDF library
require_once('C:/xampp/htdocs/mediconext/TCPDF-main/tcpdf.php');

// Define the directory for saving smart cards
$folder = 'C:/xampp/htdocs/mediconext/smart_card/';
if (!is_dir($folder)) {
    mkdir($folder, 0777, true); // Create the folder if it doesn't exist
}

// Define the file path
$filename = $folder . $user['U_id'] . '_smart_card.pdf';

// Ensure the output buffer is clean before generating the PDF
if (ob_get_length()) {
    ob_end_clean();
}

// Create TCPDF instance
$pdf = new TCPDF();
$pdf->AddPage();

// Set title and font
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(190, 10, "Mediconext", 0, 1, 'C');
$pdf->Ln(10);

// Convert the profile picture to base64
$imagePath = !empty($user['profile_pic']) 
    ? 'C:/xampp/htdocs/mediconext/uploads/' . $user['profile_pic'] 
    : 'C:/xampp/htdocs/mediconext/uploads/default.jpg';

if (file_exists($imagePath)) {
    $imageData = base64_encode(file_get_contents($imagePath));
    $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
    $profilePicBase64 = 'data:image/' . $imageType . ';base64,' . $imageData;
} else {
    $profilePicBase64 = 'C:/xampp/htdocs/mediconext/uploads/default.jpg';
}

// Add CSS-like styling for the smart card
$html = '
<style>
    .smart-card {
        width: 380px;
        height: 230px;
        border: 3px solid #007bff;
        border-radius: 20px;
        padding: 25px;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f6f9;
    }
    .card-header {
        text-align: center;
        font-weight: bold;
        color: #fff;
        background-color: #007bff;
        padding: 12px;
        border-radius: 15px;
        margin-bottom: 20px;
    }
    .card-body {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .profile-pic {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #007bff;
    }
    .user-info {
        margin-left: 20px;
        font-size: 14px;
        color: #333;
    }
    .user-info p {
        margin: 7px 0;
    }
    .user-info strong {
        color: #007bff;
        font-weight: bold;
    }
</style>

<div class="smart-card">
    <div class="card-header">Mediconext Smart Card</div>
    <div class="card-body">
        <img src="' . $profilePicBase64 . '" alt="Profile Picture" class="profile-pic" />
        <div class="user-info">
            <p><strong>UID:</strong> ' . $user['u_id'] . '</p>
            <p><strong>Name:</strong> ' . $user['Name'] . '</p>
            <p><strong>Email:</strong> ' . $user['email'] . '</p>
            <p><strong>Gender:</strong> ' . $user['gender'] . '</p>
            <p><strong>DOB:</strong> ' . $user['dob'] . '</p>
            <p><strong>Contact:</strong> ' . $user['contact_no'] . '</p>
            <p><strong>Address:</strong> ' . $user['address'] . '</p>
        </div>
    </div>
</div>
';

// Output the HTML content to the PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Save the PDF to the specified folder
$pdf->Output($filename, 'F'); // Save to file

// Verify file creation
if (!file_exists($filename)) {
    die("Failed to save the PDF to $filename.");
}

// Close the database connection
mysqli_close($conn);

// Force download of the PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Content-Length: ' . filesize($filename));

// Read and output the file
readfile($filename);
exit();
?>
