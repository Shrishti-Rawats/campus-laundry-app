<?php
session_start();

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "webdev";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values safely
$email = trim($_POST['email']);
$password = trim($_POST['password']);

if (empty($email) || empty($password)) {
    echo "<script>alert('Please fill all fields'); window.history.back();</script>";
    exit();
}

// Prepare SQL (PREVENT SQL INJECTION)
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();

    // verify password
    if (password_verify($password, $row['password'])) {

        // Security: regenerate session ID
        session_regenerate_id(true);

        // Store values in session
        $_SESSION["email"] = $row["email"];
        $_SESSION["fullname"] = $row["fullname"];
        $_SESSION["phone"] = $row["phone"];
        $_SESSION["dob"] = $row["dob"];

        header("Location: Profile.php");
        exit();

    } else {
        echo "<script>alert('Incorrect password'); window.history.back();</script>";
    }

} else {
    echo "<script>alert('Email not found'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
