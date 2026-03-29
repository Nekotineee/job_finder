<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php?msg=access_denied");
    exit();
}

$employer_id = $_SESSION['user_id'];

// 1. Fetch Applications
$app_query = "SELECT applications.*, jobs.job_title, users.fullname, users.email, users.user_id AS applicant_id
              FROM applications 
              JOIN jobs ON applications.job_id = jobs.job_id 
              JOIN users ON applications.user_id = users.user_id 
              WHERE jobs.posted_by = '$employer_id' 
              ORDER BY applications.applied_at DESC";
$app_result = mysqli_query($conn, $app_query);

// 2. Fetch Jobs Posted by this Employer
$job_query = "SELECT * FROM jobs WHERE posted_by = '$employer_id' ORDER BY created_at DESC";
$job_result = mysqli_query($conn, $job_query);
$total_posted = mysqli_num_rows($job_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employer Dashboard | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .nav-pills .nav-link { border-radius: 50px; padding: 10px 25px; font-weight: 600; color: #6c757d; }
        .nav-pills .nav-link.active { background-color: #0d6efd; color: white; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2); }
        .stat-card { background: white; padding: 20px; border-radius: 20px; text-align: center; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row mb-5 align-items-center animate__animated animate__fadeIn">
        <div class="col-md-8">
            <h2 class="fw-bold">Employer Control Center</h2>
            <p class="text-muted">Hello, <?php echo htmlspecialchars($_SESSION['fullname']); ?>. Here is your recruitment overview.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="post-job.php" class="btn btn-primary btn-lg fw-bold px-4 rounded-pill shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>Post a New Job
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
        <div class="col-md-4">
            <div class="stat-card shadow-sm border-start border-primary border-5">
                <div class="text-muted small text-uppercase fw-bold">Jobs Uploaded</div>
                <div class="display-5 fw-bold text-primary"><?php echo $total_posted; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm border-start border-success border-5">
                <div class="text-muted small text-uppercase fw-bold">Total Applications</div>
                <div class="display-5 fw-bold text-success"><?php echo mysqli_num_rows($app_result); ?></div>
            </div>
        </div>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-danger border-0 shadow-sm animate__animated animate__shakeX">Job posting deleted successfully.</div>
        <?php endif; ?>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2 justify-content-center justify-content-md-start" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-apps-tab" data-bs-toggle="pill" data-bs-target="#pills-apps" type="button">Received Applications</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-jobs-tab" data-bs-toggle="pill" data-bs-target="#pills-jobs" type="button">Manage My Postings</button>
        </li>
    </ul>

    <div class="tab-content pt-2" id="pills-tabContent">
        
        <div class="tab-pane fade show active" id="pills-apps" role="tabpanel">
            <div class="card shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Candidate</th>
                                <th>Job Title</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($app_result)): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo htmlspecialchars($app['fullname']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($app['email']); ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($app['job_title']); ?></span></td>
                                <td><span class="badge rounded-pill bg-info text-dark"><?php echo $app['status']; ?></span></td>
                                <td class="pe-4 text-end">
                                    <a href="view_applicant.php?id=<?php echo $app['applicant_id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Review</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($app_result) == 0) echo "<tr><td colspan='4' class='text-center py-5'>No applications yet.</td></tr>"; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-jobs" role="tabpanel">
            <div class="card shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Job Title</th>
                                <th>Type</th>
                                <th>Posted On</th>
                                <th class="pe-4 text-end">Management</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($job = mysqli_fetch_assoc($job_result)): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary"><?php echo htmlspecialchars($job['job_title']); ?></td>
                                <td><?php echo $job['job_type']; ?></td>
                                <td class="text-muted"><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                <td class="pe-4 text-end">
                                    <a href="edit_job.php?id=<?php echo $job['job_id']; ?>" class="btn btn-sm btn-light border rounded-pill me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="delete_job.php?id=<?php echo $job['job_id']; ?>" 
                                       class="btn btn-sm btn-outline-danger rounded-pill" 
                                       onclick="return confirm('Are you sure? This will also remove all applications for this job.')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($job_result) == 0) echo "<tr><td colspan='4' class='text-center py-5'>You haven't posted any jobs yet.</td></tr>"; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>