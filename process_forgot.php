<?php
session_start();
include("config/db.php");

if (isset($_POST['check_email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Check if account is active first
        if($user['status'] == 'inactive') {
            header("Location: login.php?msg=account_deactivated");
            exit();
        }

        // Store the email in session so the next page knows who is resetting
        $_SESSION['reset_email'] = $email;
        header("Location: reset_password_form.php");
    } else {
        header("Location: forgot.php?error=Email not found in our records.");
    }
    exit();
}