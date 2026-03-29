<?php
session_start();
include("config/db.php");

// Check if the login button was clicked
if (isset($_POST['login'])) {
    
    // Sanitize input to prevent SQL Injection
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Search for the user by email
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // 2. Verify the hashed password
        if (password_verify($password, $user['password'])) {
            
            // 3. THE ACCOUNT STATUS CHECK
            // We check if 'status' is set to 'inactive'
            if (isset($user['status']) && $user['status'] == 'inactive') {
                // Redirect back with the deactivation message
                header("Location: login.php?msg=account_deactivated");
                exit();
            }

            // 4. Successful Login - Set Session Data
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            // 5. Role-Based Redirection
            if ($user['role'] == 'admin') {
                header("Location: admin-dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            // Wrong password
            header("Location: login.php?msg=invalid_credentials");
            exit();
        }
    } else {
        // Email not found
        header("Location: login.php?msg=invalid_credentials");
        exit();
    }
} else {
    // If someone tries to access this file directly without posting data
    header("Location: login.php");
    exit();
}