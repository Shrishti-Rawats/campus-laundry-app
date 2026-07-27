<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --------------------------
// DATABASE CONNECTION
// --------------------------
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "soak&spin";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --------------------------
// GET FORM DATA
// --------------------------
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// --------------------------
// CHECK PASSWORD MATCH
// --------------------------
if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit();
}

// --------------------------
// HASH PASSWORD
// --------------------------
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// --------------------------
// INSERT USER INTO DATABASE
// --------------------------
$sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<script src='Register.js'></script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
