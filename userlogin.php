<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Mediconext</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(135deg, #0077b6, #00aaff);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      color: #0077b6;
      margin-bottom: 30px;
      font-size: 2em;
      font-weight: bold;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-sizing: border-box;
      font-size: 1em;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #0077b6;
      border: none;
      color: white;
      font-size: 1.1em;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #005f99;
    }

    .message {
      margin-top: 20px;
      font-size: 1.1em;
      color: red;
    }

    .footer {
      margin-top: 25px;
      font-size: 0.9em;
      color: #0077b6;
    }

    .footer a {
      text-decoration: none;
      color: #0077b6;
      font-weight: bold;
    }

    .footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Login to Mediconext</h2>

    <!-- Login Form -->
    <form id="login-form" action="userlogg.php" method="post">
      <div class="form-group">
        <label for="unique_id">Unique ID</label>
        <input type="text" id="unique_id" name="unique_id" required placeholder="Enter your unique ID">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Enter your password">
      </div>
      <button type="submit">Login</button>
    </form>

    <!-- Message for failed login -->
    <div class="message" id="message">
      <?php
      // If the login failed, display an error message
      if (isset($_GET['error']) && $_GET['error'] == 'true') {
        echo 'Invalid credentials. Please try again.';
      }
      ?>
    </div>

    <!-- Footer link for forgot password -->
    <div class="footer">
      <p>Forgot your password? <a href="#">Click here</a> to reset it.</p>
    </div>
  </div>

</body>
</html>
