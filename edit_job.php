<?php
session_start();
include("config/db.php");

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$job_id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');

// Fetch existing job details
$query = mysqli_query($conn, "SELECT * FROM jobs WHERE job_id = '$job_id' AND posted_by = '$user_id'");
$job = mysqli_fetch_assoc($query);

if (!$job) {
    die("Job not found or access denied.");
}

// Update Logic
if (isset($_POST['update_job'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary_min = (int)$_POST['salary_min'];
    $salary_max = (int)$_POST['salary_max'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills_required']);

    $update_sql = "UPDATE jobs SET 
                    job_title = '$title', 
                    job_type = '$type', 
                    location = '$location', 
                    salary_min = '$salary_min', 
                    salary_max = '$salary_max', 
                    description = '$description',
                    category = '$skills' 
                  WHERE job_id = '$job_id' AND posted_by = '$user_id'";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: employer_dashboard.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Job | PESO Baao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border-radius: 20px; border: none; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4 p-md-5">
                <h3 class="fw-bold mb-4"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Job Posting</h3>
                
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Job Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($job['job_title']); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Job Type</label>
                            <select name="type" class="form-select">
                                <option value="Full-time" <?php if($job['job_type'] == 'Full-time') echo 'selected'; ?>>Full-time</option>
                                <option value="Part-time" <?php if($job['job_type'] == 'Part-time') echo 'selected'; ?>>Part-time</option>
                                <option value="Contract" <?php if($job['job_type'] == 'Contract') echo 'selected'; ?>>Contract</option>
                                <option value="Remote" <?php if($job['job_type'] == 'Remote') echo 'selected'; ?>>Remote</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Location</label>
                            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($job['location']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Min Salary (₱)</label>
                            <input type="number" name="salary_min" class="form-control" value="<?php echo $job['salary_min']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase">Max Salary (₱)</label>
                            <input type="number" name="salary_max" class="form-control" value="<?php echo $job['salary_max']; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-primary">Required Skills (Comma separated)</label>
                        <textarea name="skills_required" class="form-control" rows="2"><?php echo htmlspecialchars($job['category']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Description</label>
                        <textarea name="description" class="form-control" rows="6" required><?php echo htmlspecialchars($job['description']); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="update_job" class="btn btn-primary px-4 rounded-pill fw-bold">Update Posting</button>
                        <a href="employer_dashboard.php" class="btn btn-light px-4 rounded-pill">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>