<?php
session_start();
include("config/db.php");

// Get the Job ID from the URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$job_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? null;

// Fetch job details with category name
$query = "SELECT jobs.*, categories.category_name 
          FROM jobs 
          LEFT JOIN categories ON jobs.category_id = categories.category_id 
          WHERE jobs.job_id = '$job_id'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("<div class='container mt-5 alert alert-danger'>Job not found.</div>");
}

$job = mysqli_fetch_assoc($result);

// Check Statuses
$has_applied = false;
$is_bookmarked = false;

if ($user_id && $user_role === 'applicant') {
    // Check Application
    $check_app = mysqli_query($conn, "SELECT app_id FROM applications WHERE user_id = '$user_id' AND job_id = '$job_id'");
    if (mysqli_num_rows($check_app) > 0) { $has_applied = true; }

    // Check Bookmark
    $check_saved = mysqli_query($conn, "SELECT save_id FROM saved_jobs WHERE user_id = '$user_id' AND job_id = '$job_id'");
    if (mysqli_num_rows($check_saved) > 0) { $is_bookmarked = true; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['job_title']); ?> | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Ensure the navbar always stays on top of sticky elements */
        .navbar {
            z-index: 1050 !important; /* Higher than Bootstrap's default sticky-top */
        }

        /* Adjust the sidebar sticky position so it doesn't overlap header padding */
        .sticky-sidebar { 
            top: 90px; 
            z-index: 1000; /* Lower than the navbar */
        }
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .job-header-card { border-radius: 20px; border: none; overflow: hidden; }
        .company-logo-lg { width: 80px; height: 80px; object-fit: contain; background: white; border-radius: 15px; }
        .sticky-sidebar { top: 90px; }
        .btn-apply { padding: 12px 30px; font-weight: 700; border-radius: 12px; transition: 0.3s; }
        .btn-bookmark-active { background-color: #ffc107 !important; color: #000 !important; border-color: #ffc107 !important; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-primary">Home</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($job['job_title']); ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card job-header-card shadow-sm p-4 mb-4">
                <div class="d-md-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 mb-3 mb-md-0">
                        <?php 
                            $logo = (!empty($job['company_logo']) && file_exists($job['company_logo'])) ? $job['company_logo'] : 'image/images.png';
                        ?>
                        <img src="<?php echo $logo; ?>" class="company-logo-lg border shadow-sm" alt="Logo">
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1"><?php echo htmlspecialchars($job['job_title']); ?></h2>
                        <h5 class="text-primary fw-semibold mb-0"><?php echo htmlspecialchars($job['company_name']); ?></h5>
                        <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($job['location']); ?></p>
                    </div>
                </div>

                <div class="row g-3 py-3 border-top border-bottom mb-4">
                    <div class="col-6 col-md-3">
                        <div class="small text-muted">Type</div>
                        <div class="fw-bold"><?php echo htmlspecialchars($job['job_type']); ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small text-muted">Category</div>
                        <div class="fw-bold"><?php echo htmlspecialchars($job['category_name'] ?? 'General'); ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small text-muted">Offered Salary</div>
                        <div class="fw-bold text-success">₱<?php echo number_format($job['salary_min']); ?>+</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small text-muted">Posted Date</div>
                        <div class="fw-bold"><?php echo date('M d, Y', strtotime($job['created_at'])); ?></div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">About the Role</h5>
                <div class="text-dark mb-5" style="line-height: 1.8; white-space: pre-line;">
                    <?php echo htmlspecialchars($job['description']); ?>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php if (!$user_id): ?>
                        <a href="login.php" class="btn btn-primary btn-apply px-5">Login to Apply</a>
                    <?php elseif ($user_role === 'employer'): ?>
                        <button class="btn btn-secondary btn-apply" disabled>Employers cannot apply</button>
                    <?php elseif ($has_applied): ?>
                        <button class="btn btn-success btn-apply px-5" disabled>
                            <i class="bi bi-check-circle me-2"></i>Already Applied
                        </button>
                    <?php else: ?>
                        <a href="apply.php?id=<?php echo $job['job_id']; ?>" class="btn btn-primary btn-apply px-5">
                            Apply for this Job
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($user_id && $user_role === 'applicant'): ?>
                        <button onclick="toggleBookmark(<?php echo $job['job_id']; ?>)" 
                                id="bookmarkBtn" 
                                class="btn btn-apply <?php echo $is_bookmarked ? 'btn-bookmark-active' : 'btn-outline-secondary'; ?>">
                            <i class="bi <?php echo $is_bookmarked ? 'bi-bookmark-fill' : 'bi-bookmark'; ?>"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (isset($_GET['msg']) && $_GET['msg'] == 'baao_only_restriction'): ?>
                    <div class="alert alert-danger rounded-4 border-0 shadow-sm mt-3">
                        <i class="bi bi-exclamation-octagon-fill me-2"></i>
                        <strong>Access Denied:</strong> This job is exclusively for residents of Baao. 
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-lg-top sticky-sidebar">
                <h6 class="fw-bold mb-4 text-uppercase small">Job Summary</h6>
                
                <div class="d-flex mb-3">
                    <i class="bi bi-calendar-event text-primary me-3 fs-4"></i>
                    <div>
                        <div class="small text-muted">Published on</div>
                        <div class="fw-bold"><?php echo date('F d, Y', strtotime($job['created_at'])); ?></div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <i class="bi bi-geo text-primary me-3 fs-4"></i>
                    <div>
                        <div class="small text-muted">Location</div>
                        <div class="fw-bold"><?php echo htmlspecialchars($job['location']); ?></div>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <i class="bi bi-cash-stack text-primary me-3 fs-4"></i>
                    <div>
                        <div class="small text-muted">Salary Range</div>
                        <div class="fw-bold text-success">₱<?php echo number_format($job['salary_min']); ?> - ₱<?php echo number_format($job['salary_max']); ?></div>
                    </div>
                </div>

                <hr class="my-4">
                
                <div class="bg-light p-3 rounded-4">
                    <h6 class="fw-bold small mb-2"><i class="bi bi-shield-check text-success me-2"></i>PESO Verified</h6>
                    <p class="small text-muted mb-0">Legitimate posting reviewed by PESO Baao.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleBookmark(jobId) {
    const btn = document.getElementById('bookmarkBtn');
    const icon = btn.querySelector('i');

    fetch('process_bookmark.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'job_id=' + jobId
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'added') {
            btn.classList.add('btn-bookmark-active');
            btn.classList.remove('btn-outline-secondary');
            icon.classList.replace('bi-bookmark', 'bi-bookmark-fill');
        } else if(data.status === 'removed') {
            btn.classList.remove('btn-bookmark-active');
            btn.classList.add('btn-outline-secondary');
            icon.classList.replace('bi-bookmark-fill', 'bi-bookmark');
        }
    })
    .catch(err => console.error('Error:', err));
}
</script>

<?php include("includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>