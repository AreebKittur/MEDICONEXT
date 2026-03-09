<?php //reg ke php jo index file mai hai
$conn = mysqli_connect("localhost", "root", "", "mediconext") or die("Connection failed: " . mysqli_connect_error());
$fname = $_POST['full-name'];
$email = $_POST['email'];
$pass = $_POST['password'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$contact = $_POST['phone'];
$address = $_POST['address'];
$profile_pic = '';//pic
if (!empty($_FILES['profile_pic']['name'])) {
    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    $profile_pic = uniqid('IMG_') . '_' . $_FILES['profile_pic']['name'];
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/' . $profile_pic);
}
$uid = mt_rand();//uidg
$sql = "INSERT INTO user (U_id, Name, Password, profile_pic, email, gender, dob, contact_no, address) 
        VALUES ('$uid', '$fname', '$pass', '$profile_pic', '$email', '$gender', '$dob', '$contact', '$address')";
if (mysqli_query($conn, $sql)) { 
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Successful</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f7fc;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .container {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                width: 100%;
                max-width: 400px;
                text-align: center;
            }
            h2 {
                color: #28a745;
            }
            .unique-id-box {
                margin: 20px 0;
                padding: 10px;
                background-color: #e9f7ef;
                border: 1px solid #28a745;
                border-radius: 5px;
                font-size: 1.2em;
                color: #333;
                word-break: break-word;
            }
            a {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                font-size: 16px;
            }
            a:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Registration Successful!</h2>
            <p>Your unique ID is:</p>
            <div class="unique-id-box">$uid</div>
            <a href="userlogin.php">Go to Login</a>
        </div>
    </body>
    </html>
    HTML;
} else {
    echo <<<HTML
    <script>
        alert("Registration failed. Please try again.");
        location.href = "register.php";
    </script>
    HTML;
}
mysqli_close($conn);
?>
