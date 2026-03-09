<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_GET['user_id'] ?? '';
$conn = new mysqli("localhost", "root", "", "mediconext");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$records = [];
if ($user_id) {
    $stmt = $conn->prepare("
        SELECT m.upload_date, m.record_details, u.Name AS patient_name, d.doctor_name 
        FROM medical_record m 
        JOIN user u ON m.u_id = u.U_id 
        LEFT JOIN doctor d ON m.doctor_id = d.doctor_id 
        WHERE m.u_id = ? 
    ");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Records</title>
    <style>
        /* Global reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f9fb;
            color: #333;
            padding: 20px;
        }

        /* Navigation Bar */
        nav {
            background-color: #009688;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        nav a {
            color: white;
            font-size: 1.2rem;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #00796b;
        }

        /* Heading */
        h1 {
            text-align: center;
            color: #009688;
            margin: 40px 0 20px;
            font-size: 2.5rem;
        }

        /* Container for records */
        .records-container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
        }

        .records-container:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .record-item {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .record-item p {
            font-size: 1.1rem;
            color: #444;
        }

        .view-btn {
            background-color: #00bfa5;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .view-btn:hover {
            background-color: #00796b;
            transform: scale(1.05);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            padding-top: 60px;
            transition: opacity 0.3s ease, visibility 0s linear 0.3s;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            width: 80%;
            height: auto;
            max-height: none;
            overflow-y: auto;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .close {
            font-size: 30px;
            font-weight: bold;
            color: #aaa;
            position: absolute;
            top: 15px;
            right: 25px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #009688;
        }

        .prescription-header {
            font-weight: bold;
            font-size: 1.7rem;
            margin-bottom: 20px;
            color: #009688;
            text-align: center;
        }

        .diagnosis-section {
            font-size: 1.3rem;
            font-weight: normal;
            color: #333;
            margin-top: 20px;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: 6px;
            border: 1px solid #ccc;
            line-height: 1.6;
            font-family: 'Courier New', Courier, monospace;
            white-space: pre-line; /* Ensures line breaks are preserved */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .records-container {
                padding: 20px;
            }

            .view-btn {
                padding: 8px 16px;
                font-size: 1rem;
            }

            .modal-content {
                width: 90%;
            }

            .diagnosis-section {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav>
        <a href="hospital_dashboard.php">⬅ Back to Dashboard</a>
    </nav>

    <h1>Past Records</h1>
    <div class="records-container">
        <?php if (!empty($records)): ?>
            <?php foreach ($records as $record): ?>
                <div class="record-item">
                    <p><strong>Date:</strong> <?= htmlspecialchars($record['upload_date']) ?></p>
                    <button class="view-btn" onclick="viewPrescription(
                        '<?= addslashes($record['patient_name']) ?>',
                        '<?= addslashes($record['doctor_name'] ?? 'N/A') ?>',
                        '<?= htmlspecialchars($record['upload_date']) ?>',
                        '<?= addslashes($record['record_details']) ?>'
                    )">View Prescription</button>
                    <hr>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No past records found.</p>
        <?php endif; ?>
    </div>

    <div id="prescriptionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="prescription-header">Patient Prescription</div>
            <div id="fullPrescription" class="diagnosis-section"></div>
        </div>
    </div>

    <script>
        function viewPrescription(patientName, doctorName, date, diagnosis) {
            // Split the diagnosis into paragraphs
            const paragraphs = diagnosis.split(/\n+/); // Split by newline or any other delimiter
            
            // Create the content to be displayed in the modal
            let prescriptionContent = `
                <div><strong>Patient Name:</strong> ${patientName}</div>
                <div><strong>Doctor's Name:</strong> ${doctorName}</div>
                <div><strong>Date:</strong> ${date}</div>
                <br><strong>Diagnosis:</strong><br>
            `;

            // Add each paragraph to the modal content in a decorative format
            paragraphs.forEach(paragraph => {
                prescriptionContent += `<p>${paragraph}</p>`;
            });

            // Set modal content
            document.getElementById('fullPrescription').innerHTML = prescriptionContent;
            document.getElementById('prescriptionModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('prescriptionModal').style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('prescriptionModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>
