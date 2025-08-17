<?php
session_start();
include "student_connection.php"; // Updated name

if (isset($_POST["register"])) {
    $name = mysqli_real_escape_string($link, $_POST["name"]);
    $email = mysqli_real_escape_string($link, $_POST["email"]);
    $username = mysqli_real_escape_string($link, $_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $check = mysqli_query($link, "SELECT * FROM students WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username already exists";
    } else {
        $stmt = mysqli_prepare($link, "INSERT INTO students (name, email, username, password) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $username, $password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        ?>
        <script>
            alert("Account created successfully! Please login.");
            window.location = "user.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account - LMS</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .container { background-color: #fff; padding: 40px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        h1 { margin-bottom: 30px; color: #333; }
        h2 { margin-bottom: 20px; }
        input { width: 100%; padding: 12px 20px; margin: 8px 0; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 12px 20px; margin: 8px 0; border: none; cursor: pointer; width: 100%; border-radius: 4px; }
        button:hover { opacity: 0.9; }
        .error { background-color: #f44336; color: white; padding: 12px 20px; margin: 8px 0; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Library Management System</h1>
        <h2>Create Account</h2>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Create Account</button>
            <p>Already have an account? <a href="user.php">Login here</a></p>
        </form>
    </div>
</body>
</html>