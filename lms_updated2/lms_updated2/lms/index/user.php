<?php
session_start();
include "student_connection.php"; // Updated name

if (isset($_POST["submit"])) {
    $username = mysqli_real_escape_string($link, $_POST["username"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($link, "SELECT student_id, password FROM students WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
    $count = mysqli_num_rows($result);

    if ($count == 0 || !password_verify($password, $student['password'])) {
        $error = "Invalid username or password";
    } else {
        $_SESSION["student_id"] = $student["student_id"];
        ?>
        <script type="text/javascript">
            alert("Logged in successfully");
            window.location = "student_dashboard.php";
        </script>
        <?php
        exit();
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .container { background-color: #fff; padding: 40px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        h1 { margin-bottom: 30px; color: #333; }
        h2 { margin-bottom: 20px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px 20px; margin: 8px 0; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 12px 20px; margin: 8px 0; border: none; cursor: pointer; width: 100%; opacity: 0.9; border-radius: 4px; }
        button:hover { opacity: 1; }
        .back-button { background-color: #666; margin-top: 15px; }
        .back-button:hover { background-color: #555; }
        .error { background-color: #f44336; color: white; padding: 12px 20px; margin: 8px 0; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Library Management System</h1>
        <h2>User Login Form</h2>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Your Username" required><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Your Password" required><br><br>
            <button type="submit" name="submit">Login</button>
            <p>Lost your password? <a href="#">Click here</a></p>
            <p>New to site? <a href="create_account.php">Create Account</a></p>
        </form>
        <a href="index.php"><button class="back-button">Back</button></a>
    </div>
</body>
</html>