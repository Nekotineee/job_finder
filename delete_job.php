<?php
session_start();
include("config/db.php");

// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    die("Unauthorized access.");
}

if (isset($_GET['id'])) {
    $job_id = mysqli_real_escape_string($conn, $_GET['id']);
    $employer_id = $_SESSION['user_id'];

    // Ensure the employer actually owns this job before deleting
    $delete_query = "DELETE FROM jobs WHERE job_id = '$job_id' AND posted_by = '$employer_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        header("Location: employer_dashboard.php?msg=deleted");
        exit();
    } else {
        die("Error deleting job: " . mysqli_error($conn));
    }
}
?>