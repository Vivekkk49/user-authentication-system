<?php
session_start();
include "db.php";

$id = $_POST['id'];
$username = $_POST['username'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$password = $_POST['password'];

$profile_pic = "";

if (!empty($_FILES['profile_pic']['name'])) {
    $filename = time() . "_" . $_FILES['profile_pic']['name'];
    $target = "uploads/" . $filename;

    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target);
    $profile_pic = $filename;
}

if (!empty($password)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET 
            username='$username',
            phone='$phone',
            address='$address',
            password='$hashedPassword'" .
            ($profile_pic ? ", profile_pic='$profile_pic'" : "") . "
            WHERE id='$id'";
} else {
    $sql = "UPDATE users SET 
            username='$username',
            phone='$phone',
            address='$address'" .
            ($profile_pic ? ", profile_pic='$profile_pic'" : "") . "
            WHERE id='$id'";
}

if (mysqli_query($conn, $sql)) {
    $_SESSION['username'] = $username;
    echo "<script>alert('Profile Updated'); window.location='dashboard.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>