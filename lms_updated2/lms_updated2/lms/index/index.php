<!DOCTYPE html>
<html lang="en">
<head>
  <title>LMS</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: "Lato", sans-serif;
    }

    .bg {
      background-image: url('library.png'); /* Replace with your image path */
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .title-drop {
      animation: drop 1s ease forwards;
      font-size: 48px;
      color: black;
      text-shadow: 2px 2px 5px #000;
      margin-bottom: 40px;
      opacity: 0;
    }

    @keyframes drop {
      0% {
        transform: translateY(-100px);
        opacity: 0;
      }
      100% {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .login-container {
      background-color: rgba(255, 255, 255, 0.1);
      padding: 30px;
      border-radius: 10px;
      display: flex;
      gap: 30px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    .login-button {
      padding: 15px 25px;
      border: none;
      border-radius: 5px;
      background-color: rgba(0, 0, 0, 0.7);
      color: white;
      font-size: 18px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
      text-align: center;
    }

    .login-button:hover {
      background-color: rgba(0, 0, 0, 0.9);
    }
  </style>
</head>
<body>

<div class="bg">
  <div class="title-drop">Library Management System</div>
  
  <div class="login-container">
    <a href="admin.php" class="login-button">Admin Login</a>
    <a href="user.php" class="login-button">User Login</a>
  </div>
</div>

</body>
</html>
