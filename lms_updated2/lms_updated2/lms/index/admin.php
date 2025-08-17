<?php
session_start(); // Start session for $_SESSION
include "connection.php"; // Include database connection

// Check if form is submitted
if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Use prepared statements to prevent SQL injection
    $stmt = mysqli_prepare($link, "SELECT * FROM admin_reg WHERE username = ? AND pass = ?");
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($link)); // Debugging in case of query failure
    }
    mysqli_stmt_bind_param($stmt, "ss", $username, $password); // "ss" means two strings
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $count = mysqli_num_rows($result);

    if ($count == 0) {
        echo '<div class="error">Invalid username or password</div>';
    } else {
        $_SESSION["admin"] = $username; // Store username in session
        ?>
        <script type="text/javascript">
            alert("Logged in successfully");
            window.location = "dashboard.php"; // Redirect to dashboard.php
        </script>
        <?php
    }
    mysqli_stmt_close($stmt); // Close the statement
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Library Management System</title>
  <style>
    body {
      font-family: sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f4f4f4;
    }

    .container {
      background-color: #fff;
      padding: 40px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    h1 {
      margin-bottom: 30px;
      color: #333;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 20px;
      margin: 8px 0;
      display: inline-block;
      border: 1px solid #ccc;
      box-sizing: border-box;
      border-radius: 4px;
    }

    button {
      background-color: #4CAF50;
      color: white;
      padding: 12px 20px;
      margin: 8px 0;
      border: none;
      cursor: pointer;
      width: 100%;
      opacity: 0.9;
      border-radius: 4px;
    }

    button:hover {
      opacity: 1;
    }

    .back-button {
      background-color: #666;
      margin-top: 15px;
    }

    .back-button:hover {
      background-color: #555;
    }

    .error {
      background-color: #f44336;
      color: white;
      padding: 12px 20px;
      margin: 8px 0;
      border-radius: 4px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Library Management System</h1>
    <h2>Admin Login Form</h2>
    <form method="POST" action="">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Your Username" required><br><br>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Your Password" required><br><br>
      <button type="submit" name="submit">Login</button>
    </form>
    <a href="index.php"><button class="back-button">Back</button></a>
  </div>
</body>
</html>