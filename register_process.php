<?php
session_start();
include("config/db.php");

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob      = mysqli_real_escape_string($conn, $_POST['dob']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $target_dir = "uploads/ids/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = time() . "_" . basename($_FILES["valid_id"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["valid_id"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO users (fullname, email, phone, dob, password, role, id_path, status) 
                VALUES ('$fullname', '$email', '$phone', '$dob', '$password', '$role', '$target_file', 'pending')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?msg=pending");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>