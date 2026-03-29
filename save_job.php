<?php
session_start();
include("config/db.php");

if (isset($_POST['post_job'])) {
    $user_id = $_SESSION['user_id'];
    
    // 1. Fetch the Company Name automatically from the 'companies' table
    $comp_query = mysqli_query($conn, "SELECT company_name FROM companies WHERE user_id = '$user_id' LIMIT 1");
    $comp_data = mysqli_fetch_assoc($comp_query);
    
    // Use the found name, or a fallback if they haven't set up a company profile yet
    $company_name = ($comp_data) ? mysqli_real_escape_string($conn, $comp_data['company_name']) : "Private Employer";

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary_min = (int)$_POST['salary_min'];
    $salary_max = (int)$_POST['salary_max'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $skills_required = mysqli_real_escape_string($conn, $_POST['skills_required']);

    // Handle Logo Upload
    $logo_path = 'image/images.png'; 
    if (!empty($_FILES['logo']['name'])) {
        $target_dir = "uploads/logos/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $logo_path = $target_dir . time() . "_" . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo_path);
    }

    // 2. Insert Job (Including company_name now to fix the Fatal Error)
    $sql = "INSERT INTO jobs (posted_by, company_name, job_title, job_type, location, salary_min, salary_max, description, category, company_logo) 
            VALUES ('$user_id', '$company_name', '$title', '$type', '$location', '$salary_min', '$salary_max', '$description', '$skills_required', '$logo_path')";

    if (mysqli_query($conn, $sql)) {
        $job_id = mysqli_insert_id($conn);
        
        // --- MATCHING MECHANISM ---
        $skills_array = explode(',', $skills_required);
        $matches_found = 0;

        foreach ($skills_array as $skill) {
            $skill = trim($skill);
            if (empty($skill)) continue;

            $match_query = "SELECT user_id FROM users WHERE role = 'applicant' AND skills LIKE '%$skill%'";
            $result = mysqli_query($conn, $match_query);

            while ($row = mysqli_fetch_assoc($result)) {
                $applicant_id = $row['user_id'];
                $check = mysqli_query($conn, "SELECT id FROM job_matches WHERE job_id = '$job_id' AND user_id = '$applicant_id'");
                
                if (mysqli_num_rows($check) == 0) {
                    mysqli_query($conn, "INSERT INTO job_matches (job_id, user_id) VALUES ('$job_id', '$applicant_id')");
                    $matches_found++;
                }
            }
        }

        header("Location: employer_dashboard.php?msg=posted&matches=$matches_found");
        exit();
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>