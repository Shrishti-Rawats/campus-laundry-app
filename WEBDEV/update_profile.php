<?php
session_start();
include "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: Login.php");
    exit();
}

$email = $_SESSION['email'];

$name  = $_POST['name'];
$phone = $_POST['phone'];
$dob   = $_POST['dob'];

$sql = "UPDATE users 
        SET fullname='$name', phone='$phone', dob='$dob' 
        WHERE email='$email'";

if (mysqli_query($conn, $sql)) {
    header("Location: Profile.php?updated=1");
    exit();
} else {
    echo "Error updating profile!";
}
?>
