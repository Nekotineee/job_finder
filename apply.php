<?php
session_start();
include("config/db.php");

// 1. Protection: Must be logged in as an Applicant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.php?msg=applicant_only");
    exit();
}

// 2. Validate Job ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$job_id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];

// --- NEW: BAAO RESIDENT CHECK ---
// Fetch user's location to verify residency
$user_check = mysqli_query($conn, "SELECT location FROM users WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_check);
$user_location = strtolower($user_data['location'] ?? '');

// If "baao" is not found in the location string, block the application
if (strpos($user_location, 'baao') === false) {
    header("Location: job-details.php?id=$job_id&msg=baao_only_restriction");
    exit();
}
// --------------------------------

// 3. Prevent duplicate applications
$check_query = mysqli_query($conn, "SELECT app_id FROM applications WHERE user_id = '$user_id' AND job_id = '$job_id'");
if (mysqli_num_rows($check_query) > 0) {
    header("Location: job-details.php?id=$job_id&msg=already_applied");
    exit();
}

// 4. Get Job Details for display
$job_query = mysqli_query($conn, "SELECT job_title, company_name FROM jobs WHERE job_id = '$job_id'");
$job = mysqli_fetch_assoc($job_query);

if (!$job) {
    die("Job listing no longer exists.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for <?php echo htmlspecialchars($job['job_title']); ?> | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .apply-card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .residency-badge { background: #e8f5e9; color: #2e7d32; font-size: 0.75rem; padding: 5px 12px; border-radius: 50px; font-weight: 600; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card apply-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="mb-2">
                        <span class="residency-badge"><i class="bi bi-geo-alt-fill me-1"></i> Verified Baao Resident</span>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="bi bi-send-fill text-primary fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Submit Application</h3>
                    <p class="text-muted small">Applying for <strong><?php echo htmlspecialchars($job['job_title']); ?></strong></p>
                </div>
                
                <form action="process_apply.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Upload Resume (PDF format)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-file-earmark-pdf text-danger"></i></span>
                            <input type="file" name="resume" class="form-control" accept=".pdf" required>
                        </div>
                        <div class="form-text mt-2" style="font-size: 0.75rem;">Only PDF files are accepted (Max 2MB).</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Short Introduction</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Briefly highlight your experience..." required></textarea>
                    </div>

                    <button type="submit" name="submit_app" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                        Confirm Application
                    </button>
                    
                    <a href="job-details.php?id=<?php echo $job_id; ?>" class="btn btn-link w-100 mt-2 text-decoration-none text-muted small">
                        Cancel and Go Back
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>