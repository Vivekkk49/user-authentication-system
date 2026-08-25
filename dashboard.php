<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<header>
    <h2 class="logo">Welcome</h2>
    <nav class="navigation">
        <a href="#" id="homeBtn">Home</a>
        <a href="#" id="profileBtn">Profile</a>
        <a href="#" id="settingsBtn">Settings</a>
        <a href="logout.php" class="btnLogout-popup">Logout</a>
    </nav>
</header>

<div class="wrapper active-popup">

    <div class="form-box">

        <div id="homeSection">

            <div class="profile-upload">
            <img src="uploads/<?php echo $user['profile_pic'] ?: 'default.png'; ?>">
        </div>

        <div class="input-box">
            <label>Username : <input type="text" value="<?php echo $user['username']; ?>" readonly required></label>
        </div>

        <div class="input-box">
            <label>Email : <input type="text" value="<?php echo $user['email']; ?>" readonly required></label>
        </div>

        <div class="input-box">
            <label>Phone : <input type="text" value="<?php echo $user['phone']; ?>" readonly required></label>
        </div>

        <div class="input-box">
            <label>Address : <input type="text" value="<?php echo $user['address']; ?>" readonly required></label>
        </div>

    </div>

    <div id="profileSection" style="display:none;">

        <form action="update_profile.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

            <div class="profile-upload">
                <label for="file-input">
                    <img src="uploads/<?php echo $user['profile_pic'] ?: 'default.png'; ?>" id="preview">
                </label>
                <input type="file" name="profile_pic" id="file-input">
            </div>

            <div class="input-box">
                <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
                <label>Username</label>
            </div>

            <div class="input-box">
                <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
                <label>Phone</label>
            </div>

            <div class="input-box">
                <input type="text" name="address" value="<?php echo $user['address']; ?>">
                <label>Address</label>
            </div>

            <button class="btn">Update Profile</button>
        </form>

    </div>

    <div id="settingsSection" style="display:none;">

        <form action="change_password.php" method="POST">

            <div class="input-box">
                <input type="password" name="old_password" required>
                <label>Current Password</label>
            </div>

            <div class="input-box">
                <input type="password" name="new_password" required>
                <label>New Password</label>
            </div>

            <div class="input-box">
                <input type="password" name="confirm_password" required>
                <label>Confirm Password</label>
            </div>

            <button class="btn">Change Password</button>
        </form>

    </div>
</div>

<script src="script.js"></script>
</body>
</html>