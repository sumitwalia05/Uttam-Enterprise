<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!preg_match("/^[A-Za-z ]+$/", $name)) die("Invalid Name");
    if (!preg_match("/^[0-9]{10}$/", $phone)) die("Phone must be 10 digits");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die("Invalid Email");
    if (strlen($message) < 5) die("Message too short");

    $stmt = $conn->prepare("INSERT INTO contact (name, phone, email, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $phone, $email, $message);

    if ($stmt->execute()) {
        header("Location: contact.php?success=1");
        exit();
    } else {
        die("Error: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
</head>
<body>

<?php if(isset($_GET['success'])): ?>
<script>
  alert("Message sent successfully ✅");
  window.location.href = "index.html";
</script>
<?php endif; ?>

<!-- YOUR FULL HTML PAGE HERE -->

</body>
</html>