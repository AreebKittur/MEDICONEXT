<?php
session_start(); // Start the session to check if the user is logged in

// Check if the user is logged in (session variable "uid" exists)
if (!isset($_SESSION["uid"])) {
    // If the user is not logged in, redirect them to the login page
    header("Location: userlogin.php");
    exit();
}

// Include TCPDF
require_once(__DIR__ . '/TCPDF-main/tcpdf.php'); // Ensure this path is correct

// Get the medical record ID
if (isset($_GET['mr_id'])) {
    $mr_id = $_GET['mr_id'];

    // Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "mediconext");

    // Check the connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch medical record details from the database
    $sql = "SELECT * FROM medical_record WHERE mr_id = '$mr_id'";
    $result = mysqli_query($conn, $sql);

    // Check if the record exists
    if (mysqli_num_rows($result) > 0) {
        $record = mysqli_fetch_assoc($result);
    } else {
        echo "Record not found!";
        exit();
    }

    // Fetch user details based on the logged-in user (u_id from session)
    $user_id = $_SESSION["uid"];
    $user_sql = "SELECT * FROM user WHERE U_id = '$user_id'";
    $user_result = mysqli_query($conn, $user_sql);

    // Fetch user data
    if (mysqli_num_rows($user_result) > 0) {
        $user = mysqli_fetch_assoc($user_result);
    } else {
        echo "User not found!";
        exit();
    }

    // Fetch doctor details related to the medical record
    $doctor_sql = "SELECT * FROM doctor WHERE doctor_id = '" . $record['doctor_id'] . "'";
    $doctor_result = mysqli_query($conn, $doctor_sql);

    if (mysqli_num_rows($doctor_result) > 0) {
        $doctor = mysqli_fetch_assoc($doctor_result);
    } else {
        echo "Doctor details not found!";
        exit();
    }

    // Close the database connection
    mysqli_close($conn);

    // Create new TCPDF instance
    $pdf = new TCPDF('P', 'mm', 'A4'); // 'A4' size for single page PDF

    // Set PDF properties
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Mediconext');
    $pdf->SetTitle('Medical Record Report');
    $pdf->SetSubject('Medical Record Details');

    // Add a page to the PDF
    $pdf->AddPage();

    // Set title font and color (medical theme)
    $pdf->SetFont('helvetica', 'B', 24); // Bold and large font for the title
    $pdf->SetTextColor(0, 204, 102); // Healthcare blue color for the title
    $pdf->Cell(0, 20, 'MEDICONEXT', 0, 1, 'C'); // Centered title

    // Set font for slogan and color (soothing grey)
    $pdf->SetFont('helvetica', 'I', 14); // Italics for the slogan
    $pdf->SetTextColor(0, 204, 102); // Grey color for the slogan
    $pdf->Cell(0, 10, 'Transforming Healthcare, One Connection at a Time', 0, 1, 'C'); // Centered slogan

    $pdf->Ln(10); // Add space between slogan and the content

    // Set the content font and color
    $pdf->SetFont('helvetica', '', 12);
    $pdf->SetTextColor(0, 0, 0); // Black for the content

    // Add user details section with a clear, bold heading
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'USER DETAILS:', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(0, 10, 'Name: ' . $user['Name'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Gender: ' . $user['gender'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Date of Birth: ' . $user['dob'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Contact No: ' . $user['contact_no'], 0, 1, 'L');

    // Add some space before the medical record section
    $pdf->Ln(10);

    // Add doctor details section
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'DOCTOR DETAILS:', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(0, 10, 'Doctor Name: ' . $doctor['doctor_name'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Specialization: ' . $doctor['specialization'], 0, 1, 'L');

    // Add the upload date (not in bold)
    $pdf->SetFont('helvetica', '', 12); // Set font to regular for the upload date
    $pdf->Cell(0, 10, 'UPLOADED DATE: ' . $record['upload_date'], 0, 1, 'L');
    $pdf->Ln(5); // Add some space before the next section   

    // Add record ID (Newly added part)
    $pdf->SetFont('helvetica', 'B', 12); // Bold for Record ID
    $pdf->Cell(0, 10, 'RECORD ID: ' . $record['mr_id'], 0, 1, 'L'); // Display record ID

    // Add some space before the prescription section
    $pdf->Ln(10);

    // Prescription Box Styling (rounded with light background)
    $pdf->SetFillColor(242, 248, 242); // Very light green background for the details box
    $pdf->SetDrawColor(0, 204, 102); // Green border color
    $pdf->SetLineWidth(1); // Border thickness

    // Add some padding inside the box
    $pdf->SetXY(15, $pdf->GetY()); // Set starting position of the box

    // Rounded Box for Prescription Details
    $pdf->SetFont('helvetica', 'B', 14); // Bold for section title
    $pdf->Cell(0, 10, 'PRESCRIPTION DETAILS:', 0, 1, 'L', 1); // Section title
    $pdf->Ln(5); // Add some space between section title and content

    // Set the position for the prescription content
    $pdf->SetXY(15, $pdf->GetY()); // Adjust position for the content
    $pdf->SetFont('helvetica', '', 10); // Reduced font size for the content to fit in
    $pdf->SetTextColor(0, 0, 0); // Black color for text

    // Adjust the size of the prescription box to fit within the page
    // Reduce the height and increase the width to fit within the page
    $pdf->MultiCell(180, 80, $record['record_details'], 1, 'L', 1, 1, '', '', true); // Multiline with border and background

    // Output the PDF as a download
    $filename = 'MEDICAL_RECORD_' . $record['mr_id'] . '.pdf'; // Ensure the filename is safe
    $pdf->Output($filename, 'D'); // 'D' forces download
}
?>
