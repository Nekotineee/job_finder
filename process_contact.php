<?php
include("config/db.php");

if (isset($_POST['send_msg'])) {
    // Sanitize inputs
    $fullname = mysqli_real_escape_string($conn, $_POST['name']); // Matching 'fullname' in DB
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Updated table name to 'contact_messages' and column to 'fullname'
    $sql = "INSERT INTO contact_messages (fullname, email, subject, message, status) 
            VALUES ('$fullname', '$email', '$subject', '$message', 'pending')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: contact.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>