<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aanaturals";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
$confirm_pass = $_POST['confirm_password'] ?? '';

if (empty($name) || empty($email) || empty($pass) || empty($confirm_pass)) {
    die("Please fill all fields.");
}

if ($pass !== $confirm_pass) {
    die("Passwords do not match.");
}
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_pass);

if ($stmt->execute()) {
    // Redirect to display.php after successful registration
    header("Location: display.php");
    exit();
} else {
    if($conn->errno == 1062){
        echo "Email already exists!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$stmt->close();
$conn->close();
?>
