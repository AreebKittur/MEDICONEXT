<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mediconext Registration</title>
  <style>
    /* General reset and styling */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(135deg, #6c5ce7, #74b9ff);
    }

    .container {
      max-width: 850px;
      width: 100%;
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
    }

    .container:hover {
      transform: scale(1.02);
    }

    .container .title {
      font-size: 28px;
      font-weight: bold;
      position: relative;
      margin-bottom: 25px;
      text-align: center;
      color: #6c5ce7;
      text-transform: uppercase;
    }

    .container .title::after {
      content: "";
      position: absolute;
      left: 50%;
      bottom: -10px;
      transform: translateX(-50%);
      height: 3px;
      width: 60px;
      background: #6c5ce7;
      border-radius: 10px;
    }

    .content {
      display: flex;
      justify-content: space-between;
      gap: 20px;
    }

    .left-box,
    .right-box {
      flex: 1;
    }

    .input-box {
      margin-bottom: 20px;
    }

    .input-box .details {
      font-weight: 500;
      margin-bottom: 8px;
      display: block;
      color: #333;
    }

    .input-box input,
    .input-box select {
      height: 45px;
      width: 100%;
      outline: none;
      border: 2px solid #ccc;
      border-radius: 8px;
      padding: 0 15px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: #f9f9f9;
    }

    .input-box input:focus,
    .input-box select:focus {
      border-color: #6c5ce7;
      background: #eef1ff;
    }

    .input-box input[type="file"] {
      padding: 8px;
      border: 2px solid #ccc;
      background: #f9f9f9;
      border-radius: 8px;
      cursor: pointer;
    }

    .input-box input[type="file"]:focus {
      border-color: #6c5ce7;
      background: #eef1ff;
    }

    .button {
      height: 50px;
      margin-top: 20px;
    }

    .button input {
      height: 100%;
      width: 100%;
      border: none;
      color: #fff;
      font-size: 18px;
      font-weight: bold;
      background: linear-gradient(135deg, #6c5ce7, #0984e3);
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .button input:hover {
      background: linear-gradient(135deg, #4c46d8, #0668b3);
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #6c5ce7;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    .login-link a:hover {
      color: #4834d4;
    }

    @media (max-width: 768px) {
      .content {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Title section -->
    <div class="title">Mediconext Registration</div>
    <!-- Form section -->
    <form action="reg.php" method="POST" enctype="multipart/form-data">
      <div class="content">
        <!-- Left box -->
        <div class="left-box">
          <div class="input-box">
            <span class="details">Full Name</span>
            <input type="text" name="full-name" placeholder="Enter your name" required>
          </div>
          <div class="input-box">
            <span class="details">Email</span>
            <input type="email" name="email" placeholder="Enter your email" required>
          </div>
          <div class="input-box">
            <span class="details">Phone Number</span>
            <input type="tel" name="phone" placeholder="Enter your number" required maxlength="10">
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input type="password" name="password" placeholder="Enter your password" required>
          </div>
        </div>

        <!-- Right box -->
        <div class="right-box">
          <div class="input-box">
            <span class="details">Date of Birth</span>
            <input type="date" name="dob" required>
          </div>
          <div class="input-box">
            <span class="details">Gender</span>
            <select name="gender" required>
              <option value="" disabled selected>Select your gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="input-box">
            <span class="details">Address</span>
            <input type="text" name="address" placeholder="Enter your address" required>
          </div>
          <div class="input-box">
            <span class="details">Profile Picture</span>
            <input type="file" name="profile_pic" accept="image/*" required>
          </div>
        </div>
      </div>
      <div class="button">
        <input type="submit" value="Register">
      </div>
      <div class="login-link">
        Already registered? <a href="userlogin.php">Login here</a>
      </div>
    </form>
  </div>
</body>
</html>
