<?php
session_start();
include("config/db.php");

if (isset($_POST['update_password']) && isset($_SESSION['reset_email'])) {
    $email = $_SESSION['reset_email'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($pass !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Hash the new password
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    $query = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
    
    if (mysqli_query($conn, $query)) {
        // Clear the reset session
        unset($_SESSION['reset_email']);
        echo "<script>alert('Password updated successfully! Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "Error updating password.";
    }
}