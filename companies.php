<?php
session_start();
include("config/db.php");

// Query to get all employers and count their active job postings
$query = "SELECT users.user_id, users.fullname, 
          (SELECT COUNT(*) FROM jobs WHERE jobs.posted_by = users.user_id AND jobs.status = 'active') as job_count
          FROM users 
          WHERE users.role = 'employer'
          ORDER BY users.fullname ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Companies | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Partner Companies</h2>
        <p class="text-muted">Explore employers hiring in Baao, Iriga City, and Nabua.</p>
    </div>

    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($company = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-shadow">
                        <div class="mx-auto bg-light text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-building fs-2"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?php echo $company['fullname']; ?></h6>
                        <p class="small text-muted mb-3">
                            <?php echo $company['job_count']; ?> Active Openings
                        </p>
                        <a href="company-profile.php?id=<?php echo $company['user_id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                            View Profile
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-buildings fs-1 text-muted"></i>
                <p class="text-muted mt-2">No companies registered yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>