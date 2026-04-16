<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['name'];

            header("Location: index.html");
            exit();

        } else {
            echo "<script>alert('Wrong Password ❌');</script>";
        }

    } else {
        echo "<script>alert('User Not Found ❌');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      background: url("https://tse3.mm.bing.net/th/id/OIP.R2_5ahZVtr3Gswgv4H0JWwAAAA?rs=1&pid=ImgDetMain&o=7&rm=3") no-repeat center;
      background-size: cover;
      height: 100vh;
      font-family: Arial;
    }

    .login-box {
      width: 320px;
      padding: 25px;
      background: rgba(255,255,255,0.85);
      margin: 100px auto;
      border-radius: 10px;
      text-align: center;
    }

    input {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
    }

    button {
      padding: 10px;
      width: 100%;
      background: #333;
      color: white;
      border: none;
      cursor: pointer;
    }

    button:hover {
      background: #555;
    }
  </style>

</head>
<body>

<div class="login-box">

  <h2>User Login</h2>

  <form method="POST">

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>

  </form>

</div>

</body>
</html>