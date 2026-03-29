<?php 
session_start();
include("config/db.php");

// Security: Redirect if not an applicant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Fetch User Data
$user_query = mysqli_query($conn, "SELECT fullname, profile_pic, skills FROM users WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_skills = $user_data['skills'] ?? '';

// --- FETCH DASHBOARD STATS ---
$applied_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE user_id = '$user_id'"))['total'];
$saved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM saved_jobs WHERE user_id = '$user_id'"))['total'];

// --- FETCH RECENT SAVED JOBS (Limit 3) ---
$recent_saved = mysqli_query($conn, "
    SELECT j.job_title, j.company_name, j.job_id, j.company_logo 
    FROM saved_jobs s 
    JOIN jobs j ON s.job_id = j.job_id 
    WHERE s.user_id = '$user_id' 
    ORDER BY s.saved_at DESC LIMIT 3
");

// --- OPTIMIZED MATCHING LOGIC ---
$match_result = null; 
if (!empty(trim($user_skills))) {
    $skills_raw = explode(',', $user_skills);
    $conditions = [];
    foreach ($skills_raw as $skill) {
        $trimmed_skill = trim($skill);
        if (!empty($trimmed_skill)) {
            $safe_skill = mysqli_real_escape_string($conn, $trimmed_skill);
            $conditions[] = "job_title LIKE '%$safe_skill%'";
            $conditions[] = "category LIKE '%$safe_skill%'"; 
        }
    }
    if (!empty($conditions)) {
        $where_clause = implode(' OR ', $conditions);
        $match_sql = "SELECT * FROM jobs 
                      WHERE ($where_clause) 
                      AND job_id NOT IN (SELECT job_id FROM applications WHERE user_id = '$user_id')
                      ORDER BY created_at DESC LIMIT 6";
        $match_result = mysqli_query($conn, $match_sql);
    }
}

// 2. Fetch Applications with Job Details
$query = "SELECT a.*, j.job_title, j.company_name, j.location, j.company_logo 
          FROM applications a
          JOIN jobs j ON a.job_id = j.job_id 
          WHERE a.user_id = '$user_id' 
          ORDER BY a.applied_at DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | PESO Baao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7fe; font-family: 'Inter', sans-serif; }
        .card { border-radius: 16px; border: none; }
        .application-card { transition: all 0.3s ease; }
        .application-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .company-logo { height: 50px; width: 50px; object-fit: cover; border-radius: 10px; background: #fff; }
        .profile-img-sidebar { width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .status-badge { font-size: 0.75rem; font-weight: 700; padding: 6px 12px; }
        .match-slider { display: flex; overflow-x: auto; gap: 1rem; padding-bottom: 1rem; scrollbar-width: thin; }
        .match-slider::-webkit-scrollbar { height: 6px; }
        .match-slider::-webkit-scrollbar-thumb { background: #dee2e6; border-radius: 10px; }
        .match-card { min-width: 280px; flex-shrink: 0; border-left: 4px solid #0d6efd !important; }
        .stat-card { border-radius: 16px; transition: transform 0.2s; }
        .stat-card:hover { transform: scale(1.02); }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm p-4 text-center mb-4">
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <?php 
                    $p_img = (!empty($user_data['profile_pic']) && file_exists($user_data['profile_pic'])) ? $user_data['profile_pic'] : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&bold=true&name='.urlencode($user_data['fullname']);
                    ?>
                    <img src="<?php echo $p_img; ?>" class="profile-img-sidebar">
                </div>
                <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($user_data['fullname']); ?></h5>
                <p class="text-muted small">Applicant Account</p>
                
                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <div class="bg-light p-2 rounded-3">
                            <div class="fw-bold text-primary"><?php echo $applied_count; ?></div>
                            <div class="small text-muted" style="font-size: 0.65rem;">APPLIED</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <a href="saved-jobs.php" class="text-decoration-none text-dark">
                            <div class="bg-light p-2 rounded-3">
                                <div class="fw-bold text-warning"><?php echo $saved_count; ?></div>
                                <div class="small text-muted" style="font-size: 0.65rem;">SAVED</div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <a href="edit_profile.php" class="btn btn-outline-primary rounded-pill btn-sm">Edit Profile</a>
                    <hr class="my-2 opacity-25">
                    <a href="index.php" class="btn btn-primary rounded-pill btn-sm">Browse Jobs</a>
                </div>
            </div>

            <div class="card shadow-sm p-3">
                <h6 class="fw-bold mb-3 small text-uppercase">Recently Saved</h6>
                <?php if (mysqli_num_rows($recent_saved) > 0): ?>
                    <?php while($s_job = mysqli_fetch_assoc($recent_saved)): ?>
                        <a href="job-details.php?id=<?php echo $s_job['job_id']; ?>" class="text-decoration-none d-flex align-items-center mb-3">
                            <div class="bg-light rounded-2 p-1 me-2">
                                <i class="bi bi-bookmark-fill text-warning"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="small fw-bold text-dark text-truncate"><?php echo htmlspecialchars($s_job['job_title']); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?php echo htmlspecialchars($s_job['company_name']); ?></div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                    <a href="saved-jobs.php" class="btn btn-light btn-sm w-100 rounded-pill mt-2">View All</a>
                <?php else: ?>
                    <p class="text-muted small text-center">No saved jobs.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-9">
            
            <div class="mb-5">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="fw-bold mb-0"><i class="bi bi-magic text-primary me-2"></i>Job Matches</h4>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Based on your skills</span>
                </div>
                
                <div class="match-slider">
                    <?php if ($match_result && mysqli_num_rows($match_result) > 0): ?>
                        <?php while($match = mysqli_fetch_assoc($match_result)): ?>
                            <div class="card match-card shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate"><?php echo htmlspecialchars($match['job_title']); ?></h6>
                                    <p class="text-muted small mb-3"><i class="bi bi-building me-1"></i><?php echo htmlspecialchars($match['company_name']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-success fw-bold"><i class="bi bi-graph-up-arrow me-1"></i>Match</small>
                                        <a href="job-details.php?id=<?php echo $match['job_id']; ?>" class="btn btn-sm btn-primary rounded-pill px-3">View</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="alert alert-light border w-100 rounded-4 p-4 text-center">
                            <i class="bi bi-lightbulb text-warning h2"></i>
                            <p class="mb-0 text-muted mt-2 small">Update your skills in profile management to see better job matches!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">My Applications</h3>
                <span class="text-muted small"><?php echo mysqli_num_rows($result); ?> Applications found</span>
            </div>

            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card mb-3 p-3 application-card shadow-sm">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-3 text-center">
                                <?php 
                                    $logo = (!empty($row['company_logo']) && file_exists($row['company_logo'])) ? $row['company_logo'] : 'image/images.png';
                                ?>
                                <img src="<?php echo $logo; ?>" class="company-logo border shadow-sm">
                            </div>

                            <div class="col-md-5 col-9">
                                <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($row['job_title']); ?></h5>
                                <p class="text-primary mb-1 fw-semibold small"><?php echo htmlspecialchars($row['company_name']); ?></p>
                                <div class="text-muted d-flex gap-3 small">
                                    <span><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($row['location']); ?></span>
                                    <span><i class="bi bi-calendar3 me-1"></i><?php echo date('M d', strtotime($row['applied_at'])); ?></span>
                                </div>
                            </div>

                            <div class="col-md-3 text-md-center col-6 mt-3 mt-md-0">
                                <?php 
                                    $status = $row['status'];
                                    $badge_class = 'bg-warning text-dark';
                                    if($status == 'Accepted') $badge_class = 'bg-success text-white';
                                    if($status == 'Rejected') $badge_class = 'bg-danger text-white';
                                ?>
                                <span class="badge status-badge <?php echo $badge_class; ?> rounded-pill">
                                    <?php echo $status; ?>
                                </span>
                            </div>

                            <div class="col-md-2 text-end col-6 mt-3 mt-md-0">
                                <a href="job-details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill">View</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="card p-5 text-center shadow-sm">
                    <i class="bi bi-send-x display-4 text-light"></i>
                    <h5 class="text-dark mt-3 fw-bold">No applications found.</h5>
                    <a href="index.php" class="btn btn-primary px-4 rounded-pill mt-2">Find a Job</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include("includes/footer.php"); ?>
</body>
</html>