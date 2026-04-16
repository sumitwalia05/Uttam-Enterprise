<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // HASH PASSWORD
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name','$email','$hashedPassword')";

    if ($conn->query($sql) === TRUE) {

        // ✅ REDIRECT TO YOUR WEBSITE HOME PAGE
        header("Location: index.html");   // 👈 CHANGE THIS IF NEEDED
        exit();

    } else {
        echo "Error: " . $conn->error;
    }
}
?>