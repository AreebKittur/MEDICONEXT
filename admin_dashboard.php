<?php
session_start();
if (!isset($_SESSION['admin_username'])) {  // Use admin_username instead of admin_id
    header("Location: admin_log.php");  // Redirect to login if not logged in
    exit();
}



// Database connection settings
$servername = "localhost";
$username = "root";  // Database username
$password = "";      // Database password (empty for local)
$dbname = "mediconext";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data for users
$userQuery = "SELECT u_id, Name, dob, contact_no FROM user"; 
$userResult = $conn->query($userQuery);

// Fetch data for hospitals
$hospitalQuery = "SELECT hospital_id, hospital_name, Status FROM hospital"; 
$hospitalResult = $conn->query($hospitalQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* General body styles */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4fdfb;
            color: #333;
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark-mode {
            background-color: #121212;
            color: #f4fdfb;
        }

        .header {
            background: #2d6a4f;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        body.dark-mode .header {
            background-color: #333;
        }

        .header .logout {
            background-color: #d62828;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        body.dark-mode .header .logout {
            background-color: #9e2525;
        }

        .header .moon {
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        body.dark-mode .header .moon {
            color: #f4fdfb;
        }

        .header .moon:hover {
            transform: scale(1.1);
        }

        /* Tab styling */
        .tabs {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .tabs button {
            padding: 12px 25px;
            background-color: #52b788;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        body.dark-mode .tabs button {
            background-color: #338a63;
        }

        .tabs button.active, .tabs button:hover {
            background-color: #40916c;
        }

        body.dark-mode .tabs button.active, body.dark-mode .tabs button:hover {
            background-color: #52b788;
        }

        .container {
            display: flex;
            justify-content: center;
            margin: 30px;
            gap: 20px;
        }

        .table-container {
            width: 45%;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        body.dark-mode .table-container {
            background: #333;
            color: #f4fdfb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        body.dark-mode th, body.dark-mode td {
            border-color: #555;
        }

        th {
            background: #d8f3dc;
        }

        body.dark-mode th {
            background: #2d6a4f;
        }

        button.approved {
            background-color: #2d6a4f;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
        }

        body.dark-mode button.approved {
            background-color: #40916c;
        }

        button.disapproved {
            background-color: #d62828;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
        }

        body.dark-mode button.disapproved {
            background-color: #9e2525;
        }

        /* Delete button styling */
        button.delete {
            background-color: #d62828;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        body.dark-mode button.delete {
            background-color: #9e2525;
        }

        button.delete:hover {
            background-color: #a72a2a;
            transform: scale(1.1);
        }

        body.dark-mode button.delete:hover {
            background-color: #b83d3d;
        }

        .hidden {
            display: none;
        }

        .search-bar {
            margin-bottom: 20px;
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        body.dark-mode .search-bar {
            background-color: #444;
            border-color: #555;
            color: #f4fdfb;
        }

        #logoutSuccessContainer {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    background-color: #ffffff; /* White background */
    color: #2d6a4f; /* Green text */
    padding: 30px 20px; /* Increased padding for more height */
    border-radius: 10px;
    width: 30%;  
    min-width: 250px;
    min-height: 180px; /* Minimum height for the container */
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    animation: fadeIn 0.5s ease-in-out;
    border: 2px solid #2d6a4f; /* Green border */
}

#logoutSuccessContainer h2, 
#logoutSuccessContainer p {
    color: #2d6a4f; /* Green text */
}

#logoutSuccessContainer button {
    background-color: #2d6a4f; /* Green button */
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#logoutSuccessContainer button:hover {
    background-color: #40916c;
    transform: scale(1.05);
}



        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header">
        <span>Admin Dashboard</span>
        <div>
            <span class="moon" onclick="toggleDarkMode()">🌙</span>
            <button class="logout" onclick="window.location.href='admin_logout.php'">Logout</button>

        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="tabs">
        <button class="active" onclick="showTable('users')">Users</button>
        <button onclick="showTable('hospitals')">Hospitals</button>
    </div>

    <!-- Content Section -->
    <div class="container">
        <!-- Users Tab -->
        <div id="usersTable" class="table-container">
            <h2>Users</h2>
            <input type="text" id="userSearch" class="search-bar" placeholder="Search Users" oninput="searchTable('users')" />
            <table>
                <thead>
                    <tr><th>User ID</th><th>Name</th><th>Date of Birth</th><th>Contact No</th><th>Action</th></tr>
                </thead>
                <tbody id="usersData">
                    <?php
                    if ($userResult->num_rows > 0) {
                        while($user = $userResult->fetch_assoc()) {
                            echo "<tr id='user_" . $user['u_id'] . "'><td>" . $user['u_id'] . "</td><td>" . $user['Name'] . "</td><td>" . $user['dob'] . "</td><td>" . $user['contact_no'] . "</td><td><button class='delete' onclick='deleteUser(" . $user['u_id'] . ")'>Delete</button></td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Hospitals Tab -->
        <div id="hospitalsTable" class="table-container hidden">
            <h2>Hospitals</h2>
            <input type="text" id="hospitalSearch" class="search-bar" placeholder="Search Hospitals" oninput="searchTable('hospitals')" />
            <table>
                <thead>
                    <tr><th>Hospital ID</th><th>Hospital Name</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody id="hospitalsData">
                    <?php
                    if ($hospitalResult->num_rows > 0) {
                        while($hospital = $hospitalResult->fetch_assoc()) {
                            echo "<tr><td>" . $hospital['hospital_id'] . "</td><td>" . $hospital['hospital_name'] . "</td><td id='status_" . $hospital['hospital_id'] . "'>" . $hospital['Status'] . "</td><td>
                            <button class='approved' onclick='approveHospital(" . $hospital['hospital_id'] . ")'>Approve</button>
                            <button class='disapproved' onclick='disapproveHospital(" . $hospital['hospital_id'] . ")'>Disapprove</button>
                            </td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No hospitals found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Logout Success Container -->
    <div id="logoutSuccessContainer">
        <h2>Logout Successful!</h2>
        <p>You have been logged out successfully.</p>
        <button>Redirecting...</button>
    </div>

    <script>
       function showTable(tableName) {
    document.getElementById('usersTable').classList.add('hidden');
    document.getElementById('hospitalsTable').classList.add('hidden');
    document.getElementById(tableName + 'Table').classList.remove('hidden');
    document.querySelectorAll('.tabs button').forEach(button => button.classList.remove('active'));
    document.querySelector(`.tabs button[onclick="showTable('${tableName}')"]`).classList.add('active');
}

function deleteUser(userId) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "delete_user.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.querySelector(`#user_${userId}`).remove();
        } else {
            alert("Error deleting user");
        }
    };
    xhr.send("user_id=" + userId);
}
function deleteUser(userId) {
    if (confirm("Are you sure you want to delete this user?")) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "delete_user.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.querySelector(`#user_${userId}`).remove();
                alert("User deleted successfully!");
            } else {
                alert("Error deleting user.");
            }
        };
        xhr.send("user_id=" + userId);
    }
}
function approveHospital(hospitalId) {
    if (confirm("Are you sure you want to approve this hospital?")) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "update_hospital_status.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('status_' + hospitalId).innerHTML = 'Active';
                alert("Hospital approved successfully!");
            } else {
                alert("Error approving hospital");
            }
        };
        xhr.send("hospital_id=" + hospitalId + "&status=Active");
    }
}

function disapproveHospital(hospitalId) {
    if (confirm("Are you sure you want to disapprove this hospital?")) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "update_hospital_status.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('status_' + hospitalId).innerHTML = 'Inactive';
                alert("Hospital disapproved successfully!");
            } else {
                alert("Error disapproving hospital");
            }
        };
        xhr.send("hospital_id=" + hospitalId + "&status=Inactive");
    }
}



function updateHospitalStatus(hospitalId, status) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_hospital_status.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (xhr.status === 200) {
            document.getElementById('status_' + hospitalId).innerHTML = status;
        } else {
            alert("Error updating hospital status");
        }
    };
    xhr.send(`hospital_id=${hospitalId}&status=${status}`);
}

function logout() {
    // Hide other elements
    document.querySelector('.header').style.display = 'none';
    document.querySelector('.tabs').style.display = 'none';
    document.querySelector('.container').style.display = 'none';

    // Show the logout success message
    document.getElementById('logoutSuccessContainer').style.display = 'block';

    // Delay before redirecting to log out
    setTimeout(function() {
        window.location.href = 'admin_logout.php';  // Now redirect after 3 seconds
    }, 3000);
}


function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
}

function searchTable(type) {
    let input = document.getElementById(type + 'Search').value.toLowerCase();
    let rows = document.querySelectorAll(`#${type}Data tr`);
    
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}

    </script>

</body>
</html>
