<?php
session_start();
include("config/db.php");

if (isset($_POST['user_id']) && $_POST['action'] === 'delete') {
    $target_id = mysqli_real_escape_string($conn, $_POST['user_id']);

    // This single line will now automatically delete:
    // 1. The User
    // 2. Their Company profile (because of companies_ibfk_1)
    // 3. Their Job posts (because of our new fk_jobs_posted_by)
    $sql = "DELETE FROM users WHERE user_id = '$target_id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: admin-user.php?msg=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}
?>