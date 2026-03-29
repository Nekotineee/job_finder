<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'employer' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $applicant_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Updated query: Fetching app_id and status from applications table
    $query_str = "SELECT u.*, a.resume_path, a.app_id, a.status as app_status, j.job_title 
                  FROM users u 
                  LEFT JOIN applications a ON u.user_id = a.user_id 
                  LEFT JOIN jobs j ON a.job_id = j.job_id
                  WHERE u.user_id = '$applicant_id' AND u.role = 'applicant' 
                  ORDER BY a.applied_at DESC LIMIT 1";
                  
    $query = mysqli_query($conn, $query_str);
    
    if (mysqli_num_rows($query) > 0) {
        $applicant = mysqli_fetch_assoc($query);
    } else {
        die("<div class='container mt-5 alert alert-danger'>Applicant not found.</div>");
    }
} else {
    header("Location: employer_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($applicant['fullname']); ?> | Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; }
        .profile-header { background: linear-gradient(135deg, #0d6efd 0%, #00d4ff 100%); height: 160px; border-radius: 20px 20px 0 0; }
        .profile-img { width: 140px; height: 140px; object-fit: cover; border: 6px solid white; margin-top: -70px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); background-color: white; }
        .skill-badge { background: #f8f9fa; color: #0d6efd; border: 1px solid #dee2e6; padding: 8px 16px; border-radius: 50px; display: inline-block; margin: 4px; font-size: 0.9rem; font-weight: 500; transition: 0.3s; }
        .info-card { border-radius: 15px; border: none; background: white; }
        .info-label { font-size: 0.7rem; text-transform: uppercase; font-weight: 800; color: #adb5bd; letter-spacing: 1px; }
        .status-panel { background: #fff; border-radius: 15px; border-left: 5px solid #0d6efd; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <?php if (!empty($applicant['app_id'])): ?>
            <div class="status-panel shadow-sm p-4 mb-4 d-md-flex align-items-center justify-content-between">
                <div>
                    <h5 class="fw-bold mb-1">Application for: <span class="text-primary"><?php echo htmlspecialchars($applicant['job_title']); ?></span></h5>
                    <p class="text-muted mb-md-0 small">Current Status: 
                        <span class="badge rounded-pill <?php echo ($applicant['app_status'] == 'Accepted') ? 'bg-success' : (($applicant['app_status'] == 'Rejected') ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                            <?php echo $applicant['app_status']; ?>
                        </span>
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <form action="update_status.php" method="POST" class="d-inline">
                        <input type="hidden" name="app_id" value="<?php echo $applicant['app_id']; ?>">
                        <input type="hidden" name="redirect_id" value="<?php echo $applicant_id; ?>">
                        <button type="submit" name="new_status" value="Accepted" class="btn btn-success rounded-pill px-4 fw-bold">
                            <i class="bi bi-check-lg me-2"></i>Accept
                        </button>
                        <button type="submit" name="new_status" value="Rejected" class="btn btn-outline-danger rounded-pill px-4 fw-bold">
                            <i class="bi bi-x-lg me-2"></i>Decline
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="profile-header"></div>
                <div class="card-body p-4 p-md-5">
                    
                    <div class="text-center text-md-start">
                        <img src="<?php echo (!empty($applicant['profile_pic']) && file_exists($applicant['profile_pic'])) ? $applicant['profile_pic'] : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&size=256&name='.urlencode($applicant['fullname']); ?>" 
                             class="rounded-circle profile-img mb-3">
                        
                        <div class="d-md-flex justify-content-between align-items-center mt-2">
                            <div>
                                <h1 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($applicant['fullname']); ?></h1>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-geo-alt text-primary me-1"></i> 
                                    <?php echo htmlspecialchars($applicant['location'] ?? 'Not Specified'); ?>
                                </p>
                            </div>
                            <div class="mt-3 mt-md-0 d-flex gap-2">
                                <a href="mailto:<?php echo $applicant['email']; ?>" class="btn btn-light border rounded-pill px-4 fw-bold">
                                    <i class="bi bi-envelope me-2"></i>Email
                                </a>
                                <?php if(!empty($applicant['resume_path'])): ?>
                                <a href="<?php echo $applicant['resume_path']; ?>" target="_blank" class="btn btn-dark rounded-pill px-4 fw-bold">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>Resume
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5 opacity-25">

                    <div class="row g-4">
                        <div class="col-md-4">
                            <h6 class="info-label mb-3">Contact Details</h6>
                            <p class="mb-1 fw-bold"><?php echo htmlspecialchars($applicant['email']); ?></p>
                            <p class="text-muted"><?php echo htmlspecialchars($applicant['phone'] ?? 'No phone provided'); ?></p>
                        </div>
                        
                        <div class="col-md-8">
                            <h6 class="info-label mb-3">Skills</h6>
                            <div class="d-flex flex-wrap">
                                <?php 
                                $skills_str = trim($applicant['skills'] ?? '');
                                if (!empty($skills_str)) {
                                    $skills_array = explode(',', $skills_str);
                                    foreach ($skills_array as $s) {
                                        echo '<span class="skill-badge">' . htmlspecialchars(trim($s)) . '</span>';
                                    }
                                } else {
                                    echo '<span class="text-muted italic">No skills added.</span>';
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>