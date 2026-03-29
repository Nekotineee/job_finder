<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$user_id'");
$user = mysqli_fetch_assoc($query);

// Determine back link based on role
$back_link = ($user['role'] == 'employer') ? 'employer_dashboard.php' : 'applicant_dashboard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | PESO Baao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%);
            height: 180px;
            border-radius: 15px 15px 0 0;
        }
        .profile-img-container { margin-top: -85px; }
        .profile-img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .profile-img:hover { transform: scale(1.05); }
        .skill-badge {
            background-color: #eef2ff;
            color: #4f46e5;
            border: 1px solid #c7d2fe;
            padding: 8px 18px;
            border-radius: 50px;
            display: inline-block;
            margin: 5px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .skill-badge:hover { background-color: #4f46e5; color: white; transform: translateY(-2px); }
        .card { border-radius: 20px; border: none; }
        .btn-back { color: #6c757d; text-decoration: none; transition: color 0.2s; font-weight: 500; }
        .btn-back:hover { color: #0d6efd; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <div class="mb-4 animate__animated animate__fadeInLeft">
                <a href="<?php echo $back_link; ?>" class="btn-back">
                    <i class="bi bi-arrow-left-circle-fill me-2"></i>Back to Dashboard
                </a>
            </div>

            <div class="card shadow-lg overflow-hidden animate__animated animate__fadeInUp">
                <div class="profile-header"></div>
                
                <div class="card-body p-4 p-md-5">
                    <div class="profile-img-container text-center text-md-start ps-md-4 mb-4">
                        <img src="<?php echo (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) ? $user['profile_pic'] : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=128&name='.urlencode($user['fullname']); ?>" 
                             class="rounded-circle profile-img mb-3 animate__animated animate__zoomIn animate__delay-1s">
                        
                        <div class="d-md-flex justify-content-between align-items-end">
                            <div>
                                <h1 class="fw-bold mb-1"><?php echo htmlspecialchars($user['fullname']); ?></h1>
                                <p class="text-muted fs-5">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> 
                                    <?php echo htmlspecialchars($user['location'] ?? 'Baao, Camarines Sur'); ?>
                                </p>
                            </div>
                            <div class="mb-2">
                                <a href="edit_profile.php" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                                    <i class="bi bi-pencil-square me-2"></i>Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5 opacity-25">

                    <div class="row">
                        <div class="col-md-4 mb-4 border-end">
                            <h5 class="fw-bold mb-4 d-flex align-items-center">
                                <i class="bi bi-person-lines-fill me-2 text-primary"></i> Contact Info
                            </h5>
                            <div class="mb-4">
                                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Email Address</small>
                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($user['email']); ?></span>
                            </div>
                            <div class="mb-4">
                                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Phone Number</small>
                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($user['phone'] ?? 'Not set'); ?></span>
                            </div>
                        </div>

                        <div class="col-md-8 ps-md-5">
                            <h5 class="fw-bold mb-4 d-flex align-items-center">
                                <i class="bi bi-stars me-2 text-warning"></i> Skills & Expertise
                            </h5>
                            <div class="d-flex flex-wrap">
                                <?php 
                                if (!empty($user['skills'])) {
                                    $skills_list = explode(',', $user['skills']);
                                    foreach ($skills_list as $index => $skill) {
                                        echo '<span class="skill-badge animate__animated animate__fadeInRight" style="animation-delay: '.(0.1 * $index).'s;">
                                                <i class="bi bi-check2-circle me-1"></i>' . htmlspecialchars(trim($skill)) . '
                                              </span>';
                                    }
                                } else {
                                    echo '<div class="alert alert-light border w-100 rounded-4 text-muted small">
                                            <i class="bi bi-info-circle me-2"></i>No skills added yet. Update your profile to stand out!
                                          </div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi bi-check-circle-fill me-2"></i> Success! Profile updated.
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'updated') {
        const toast = new bootstrap.Toast(document.getElementById('successToast'));
        toast.show();
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>
</body>
</html>