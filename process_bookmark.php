<?php
session_start();
include("config/db.php");
if(!isset($_SESSION['user_id']) || !isset($_POST['job_id'])) exit;

$uid = $_SESSION['user_id'];
$jid = mysqli_real_escape_string($conn, $_POST['job_id']);

$check = mysqli_query($conn, "SELECT save_id FROM saved_jobs WHERE user_id = '$uid' AND job_id = '$jid'");
if(mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "DELETE FROM saved_jobs WHERE user_id = '$uid' AND job_id = '$jid'");
    echo json_encode(['status' => 'removed']);
} else {
    mysqli_query($conn, "INSERT INTO saved_jobs (user_id, job_id) VALUES ('$uid', '$jid')");
    echo json_encode(['status' => 'added']);
}
?>