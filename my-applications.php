<?php
session_start();
include("config/db.php");

// 1. Protection: Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Fetch applications with Job details
$query = "SELECT applications.*, jobs.job_title, jobs.company_name, jobs.location 
          FROM applications 
          JOIN jobs ON applications.job_id = jobs.job_id 
          WHERE applications.user_id = '$user_id' 
          ORDER BY applications.applied_at DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">My Applications</h3>
                <a href="jobs.php" class="btn btn-primary btn-sm px-3">Find More Jobs</a>
            </div>

            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-white">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small text-uppercase">Job Role</th>
                                    <th class="py-3 text-muted small text-uppercase">Applied Date</th>
                                    <th class="py-3 text-muted small text-uppercase">Status</th>
                                    <th class="pe-4 py-3 text-end text-muted small text-uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($app = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo $app['job_title']; ?></div>
                                            <div class="text-muted small"><?php echo $app['company_name']; ?> • <?php echo $app['location']; ?></div>
                                        </td>
                                        <td>
                                            <div class="small"><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></div>
                                        </td>
                                        <td>
                                            <?php 
                                                $status = $app['status'];
                                                $badge_class = 'bg-secondary'; // Default Pending
                                                if($status == 'Shortlisted') $badge_class = 'bg-success';
                                                if($status == 'Rejected') $badge_class = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?> rounded-pill px-3">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <a href="job-details.php?id=<?php echo $app['job_id']; ?>" class="btn btn-light btn-sm border">
                                                View Job
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5 card border-0 shadow-sm rounded-4">
                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">You haven't applied for any jobs yet.</p>
                    <div class="mt-2">
                        <a href="jobs.php" class="btn btn-primary">Browse Jobs in Baao</a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>