<?php
include "db.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password)
        VALUES ('$username', '$email', '$hashedPassword')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registration Successful'); window.location='index.html';</script>";
} else {
    echo "<script>alert('Email already exists'); window.location='index.html';</script>";
}
?>