<?php
session_start();
include("config/db.php");

// Restrict access to logged-in applicants only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch bookmarked jobs by joining saved_jobs with the jobs table
$query = "SELECT j.*, s.saved_at 
          FROM saved_jobs s
          JOIN jobs j ON s.job_id = j.job_id
          WHERE s.user_id = '$user_id'
          ORDER BY s.saved_at DESC";

$result = mysqli_query($conn, $query);
$total_saved = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Jobs | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .saved-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s;
        }
        .saved-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        }
        .company-logo-sm {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h3 class="fw-bold mb-0">My Saved Jobs</h3>
            <p class="text-muted">You have <?php echo $total_saved; ?> bookmarked opportunities.</p>
        </div>
        <div class="col-auto">
            <a href="jobs.php" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-search me-2"></i>Browse More Jobs
            </a>
        </div>
    </div>

    <div class="row">
        <?php if ($total_saved > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-12 mb-3" id="job-row-<?php echo $row['job_id']; ?>">
                    <div class="card saved-card shadow-sm p-3">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <?php $logo = (!empty($row['company_logo']) && file_exists($row['company_logo'])) ? $row['company_logo'] : 'image/images.png'; ?>
                                <img src="<?php echo $logo; ?>" class="company-logo-sm border" alt="Logo">
                            </div>
                            <div class="col">
                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($row['job_title']); ?></h6>
                                <div class="small text-muted">
                                    <span class="me-3"><i class="bi bi-building me-1"></i><?php echo htmlspecialchars($row['company_name']); ?></span>
                                    <span><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($row['location']); ?></span>
                                </div>
                            </div>
                            <div class="col-md-auto mt-3 mt-md-0 d-flex gap-2">
                                <a href="job-details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                    View Details
                                </a>
                                <button onclick="removeBookmark(<?php echo $row['job_id']; ?>)" class="btn btn-sm btn-light text-danger rounded-pill px-3">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-bookmark-x text-muted" style="font-size: 4rem;"></i>
                </div>
                <h5 class="fw-bold">No saved jobs yet</h5>
                <p class="text-muted">Start bookmarking jobs you're interested in to see them here.</p>
                <a href="jobs.php" class="btn btn-primary px-4 mt-2 rounded-pill">Explore Jobs</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function removeBookmark(jobId) {
    if(confirm('Remove this job from your bookmarks?')) {
        fetch('process_bookmark.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'job_id=' + jobId
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'removed') {
                const row = document.getElementById('job-row-' + jobId);
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
        });
    }
}
</script>

<?php include("includes/footer.php"); ?>
</body>
</html>