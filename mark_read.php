<?php
session_start();
include("config/db.php");

if (isset($_GET['id']) && isset($_GET['email'])) {
    $id = $_GET['id'];
    $email = $_GET['email'];
    $subject = $_GET['subject'];

    // 1. Update status to 'read' in the database
    mysqli_query($conn, "UPDATE messages SET status = 'read' WHERE id = '$id'");

    // 2. Redirect to the mailto link
    // This will open the user's local email app
    header("Location: mailto:$email?subject=$subject");
    exit();
}
?>