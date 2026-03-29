<?php
session_start();
include("config/db.php");

// Security: Only Admins can delete jobs from the dashboard
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] == 'admin') {
    
    $job_id = mysqli_real_escape_string($conn, $_POST['job_id']);
    $action = $_POST['action'];

    if ($action == 'delete') {
        // Delete the job post
        $query = "DELETE FROM jobs WHERE job_id = '$job_id'";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin-dashboard.php?msg=job_deleted");
        } else {
            header("Location: admin-dashboard.php?msg=error");
        }
    }
    exit();
} else {
    // Unauthorized access
    header("Location: index.php");
    exit();
}