<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) exit();

$job_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// If Admin, delete anything. If Employer, delete only their own.
if ($role === 'admin') {
    $query = "DELETE FROM jobs WHERE job_id = '$job_id'";
    $redirect = "admin-dashboard.php?msg=deleted";
} else {
    $query = "DELETE FROM jobs WHERE job_id = '$job_id' AND posted_by = '$user_id'";
    $redirect = "employer-dashboard.php?msg=deleted";
}

if (mysqli_query($conn, $query)) {
    header("Location: $redirect");
}
?>