<?php
session_start();
include("config/db.php");

// 1. Protection: Only Employers allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php?msg=access_denied");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Capture and Clean Input
    $app_id = mysqli_real_escape_string($conn, $_POST['app_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    $employer_id = $_SESSION['user_id'];
    
    // Check if we need to redirect back to the profile page
    $redirect_id = isset($_POST['redirect_id']) ? mysqli_real_escape_string($conn, $_POST['redirect_id']) : null;

    // 3. Security Check: Ensure this application belongs to a job posted by this employer
    $verify_query = "SELECT applications.app_id 
                    FROM applications 
                    JOIN jobs ON applications.job_id = jobs.job_id 
                    WHERE applications.app_id = '$app_id' AND jobs.posted_by = '$employer_id'";
    
    $verify_result = mysqli_query($conn, $verify_query);

    if (mysqli_num_rows($verify_result) > 0) {
        // 4. Perform the Update
        if (!empty($new_status)) {
            $update_query = "UPDATE applications SET status = '$new_status' WHERE app_id = '$app_id'";
            
            if (mysqli_query($conn, $update_query)) {
                // Determine where to send the user back to
                if ($redirect_id) {
                    header("Location: view_applicant.php?id=$redirect_id&msg=status_updated");
                } else {
                    header("Location: employer_dashboard.php?msg=status_updated");
                }
                exit();
            } else {
                header("Location: employer_dashboard.php?msg=error");
                exit();
            }
        }
    } else {
        header("Location: employer_dashboard.php?msg=access_denied");
        exit();
    }
} else {
    header("Location: employer_dashboard.php");
    exit();
}