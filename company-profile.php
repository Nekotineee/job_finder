<?php
session_start();
include("config/db.php");

// 1. Get the Employer ID from the URL
if (!isset($_GET['id'])) {
    header("Location: jobs.php");
    exit();
}

$employer_id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Fetch Company Name (from the first job or users table)
$company_query = mysqli_query($conn, "SELECT fullname FROM users WHERE user_id = '$employer_id' AND role = 'employer'");
$company = mysqli_fetch_assoc($company_query);

if (!$company) {
    echo "Company not found.";
    exit();
}

// 3. Fetch all ACTIVE jobs by this company
$jobs_query = mysqli_query($conn, "SELECT * FROM jobs WHERE posted_by = '$employer_id' AND status = 'active' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $company['fullname']; ?> Profile | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-center">
        <div class="mx-auto bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-building fs-1"></i>
        </div>
        <h2 class="fw-bold mb-1"><?php echo $company['fullname']; ?></h2>
        <p class="text-muted"><i class="bi bi-geo-alt me-1"></i> Verified Employer in Camarines Sur</p>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h5 class="fw-bold mb-4">Current Job Openings (<?php echo mysqli_num_rows($jobs_query); ?>)</h5>

            <?php if(mysqli_num_rows($jobs_query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($jobs_query)): ?>
                    <div class="job-card mb-3 p-4 border-0 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="job-title mb-1"><?php echo $row['job_title']; ?></h5>
                                <div class="d-flex gap-3 text-muted small">
                                    <span><i class="bi bi-geo-alt me-1"></i> <?php echo $row['location']; ?></span>
                                    <span><i class="bi bi-briefcase me-1"></i> <?php echo $row['job_type']; ?></span>
                                </div>
                            </div>
                            <a href="job-details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-outline-primary px-4">View</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted">No active openings at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>