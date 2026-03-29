<?php
session_start();
include("config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_app'])) {
    $user_id = $_SESSION['user_id'];
    $job_id = mysqli_real_escape_string($conn, $_POST['job_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 1. File Upload Logic
    $target_dir = "uploads/resumes/";
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = $_FILES["resume"]["name"];
    $file_size = $_FILES["resume"]["size"];
    $file_tmp  = $_FILES["resume"]["tmp_name"];
    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Prepare a unique name to prevent overwriting
    $new_filename = "Resume_U" . $user_id . "_J" . $job_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    // --- VALIDATION ---
    
    // Check if it's a PDF
    if ($file_extension != "pdf") {
        header("Location: apply.php?id=$job_id&msg=invalid_file");
        exit();
    }

    // Check size (2MB = 2,097,152 bytes)
    if ($file_size > 2097152) { 
        header("Location: apply.php?id=$job_id&msg=file_too_large");
        exit();
    }

    // 2. Move file and Update DB
    if (move_uploaded_file($file_tmp, $target_file)) {
        // Insert application with 'Pending' status
        $sql = "INSERT INTO applications (user_id, job_id, resume_path, message, status, applied_at) 
                VALUES ('$user_id', '$job_id', '$target_file', '$message', 'Pending', NOW())";

        if (mysqli_query($conn, $sql)) {
            header("Location: applicant_dashboard.php?msg=applied_success");
            exit();
        } else {
            // If SQL fails, delete the uploaded file to keep folder clean
            unlink($target_file);
            header("Location: apply.php?id=$job_id&msg=db_error");
            exit();
        }
    } else {
        header("Location: apply.php?id=$job_id&msg=upload_failed");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}