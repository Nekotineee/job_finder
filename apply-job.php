<?php
session_start();
include "config/db.php";

$job_id=$_GET['job'];

$applicant=$_SESSION['user_id'];

mysqli_query($conn,"INSERT INTO applications(job_id,applicant_id)
VALUES('$job_id','$applicant')");

echo "Application submitted";