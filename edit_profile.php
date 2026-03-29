<?php
session_start();
include("config/db.php");

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Fetch current user data
$fetch_query = mysqli_prepare($conn, "SELECT * FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($fetch_query, "i", $user_id);
mysqli_stmt_execute($fetch_query);
$user = mysqli_stmt_get_result($fetch_query)->fetch_assoc();

$error = "";
$success = "";

// 3. Handle Update Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']); 

    $profile_pic = $user['profile_pic']; 

    // Handle Image Upload
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/profiles/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = "profile_" . $user_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
                // Delete old profile pic if it exists and isn't a default avatar
                if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
                    unlink($user['profile_pic']);
                }
                $profile_pic = $target_file;
            }
        } else {
            $error = "Only JPG, JPEG, and PNG files are allowed.";
        }
    }

    if (empty($error)) {
        $update_sql = "UPDATE users SET fullname=?, email=?, location=?, phone=?, skills=?, profile_pic=? WHERE user_id=?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $fullname, $email, $location, $phone, $skills, $profile_pic, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['fullname'] = $fullname; 
            echo "<script>window.location.href='profile.php?msg=updated';</script>";
            exit();
        } else {
            $error = "Database Error: Could not update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | PESO Baao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f4f7fe; font-family: 'Inter', sans-serif; }
        .card { border-radius: 20px; border: none; overflow: hidden; }
        .profile-label { font-size: 0.75rem; font-weight: 700; color: #495057; text-transform: uppercase; margin-bottom: 5px; display: block; }
        .preview-img { width: 140px; height: 140px; object-fit: cover; border: 5px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.1); transition: 0.3s; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #dee2e6; transition: 0.3s; }
        .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); border-color: #0d6efd; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 animate__animated animate__fadeIn">
            
            <?php if ($error): ?>
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-primary py-4 text-center">
                    <h4 class="fw-bold mb-0 text-white">Edit Your Profile</h4>
                    <p class="text-white-50 small mb-0">Update your information for better job matching</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="edit_profile.php" method="POST" enctype="multipart/form-data" id="editForm">
                        
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block">
                                <?php 
                                    $p_img = (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) ? $user['profile_pic'] : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&size=128&name='.urlencode($user['fullname']);
                                ?>
                                <img id="imgPreview" src="<?php echo $p_img; ?>" class="rounded-circle preview-img mb-3">
                                <label for="imgInput" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 rounded-circle shadow" title="Upload New Photo">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                            </div>
                            <input type="file" name="profile_pic" id="imgInput" class="d-none" accept="image/*">
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="profile-label">Full Name</label>
                                <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Contact Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label class="profile-label">Skills</label>
                                <textarea name="skills" class="form-control" rows="3"><?php echo htmlspecialchars($user['skills'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="mt-5 d-grid d-md-flex justify-content-md-end gap-2">
                            <a href="profile.php" class="btn btn-light px-5 rounded-pill fw-bold">Cancel</a>
                            <button type="submit" name="update_profile" id="submitBtn" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script>
    // Live Image Preview
    const imgInput = document.getElementById('imgInput');
    const imgPreview = document.getElementById('imgPreview');

    imgInput.onchange = evt => {
        const [file] = imgInput.files;
        if (file) {
            imgPreview.src = URL.createObjectURL(file);
        }
    }

    // Improved Submit Logic
    const editForm = document.getElementById('editForm');
    const submitBtn = document.getElementById('submitBtn');

    editForm.onsubmit = function() {
        // Change text but don't disable yet, or use a tiny timeout
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Saving...';
        // submitBtn.disabled = true; // Optional: Some browsers stop the POST if disabled here.
        return true;
    };
</script>
</body>
</html>