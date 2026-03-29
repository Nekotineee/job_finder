<?php
session_start();
include("config/db.php");

// 1. Security Check: Only logged-in applicants
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Fetch User Skills (Assuming skills are stored in a 'skills' column in users table)
$user_query = mysqli_query($conn, "SELECT skills, fullname FROM users WHERE user_id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_skills = $user_data['skills']; // Example: "PHP, Accounting, Driver"

if (empty($user_skills)) {
    $no_skills = true;
} else {
    // Convert comma-separated skills into an array and clean them
    $skills_array = array_map('trim', explode(',', $user_skills));
    
    // 3. Build the Matching Query
    // We search for each skill within the job title or description
    $conditions = [];
    foreach ($skills_array as $skill) {
        $safe_skill = mysqli_real_escape_string($conn, $skill);
        $conditions[] = "job_title LIKE '%$safe_skill%'";
        $conditions[] = "description LIKE '%$safe_skill%'";
    }
    
    $where_clause = implode(' OR ', $conditions);
    $match_sql = "SELECT * FROM jobs WHERE status = 'active' AND ($where_clause) ORDER BY created_at DESC LIMIT 10";
    $match_result = mysqli_query($conn, $match_sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jobs Matched for You | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary text-white p-3 rounded-4 me-3">
                    <i class="bi bi-magic fs-3"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">Smart Matches</h2>
                    <p class="text-muted">Jobs tailored to your skills: <strong><?php echo htmlspecialchars($user_skills); ?></strong></p>
                </div>
            </div>

            <?php if (isset($no_skills) && $no_skills): ?>
                <div class="alert alert-info rounded-4 p-4 border-0 shadow-sm">
                    <h5 class="fw-bold">No skills found in your profile!</h5>
                    <p class="mb-3">Update your profile with skills like "Customer Service", "Encoding", or "Management" to see matches.</p>
                    <a href="edit_profile.php" class="btn btn-primary">Add Skills Now</a>
                </div>
            <?php elseif (mysqli_num_rows($match_result) > 0): ?>
                <?php while($job = mysqli_fetch_assoc($match_result)): ?>
                    <div class="card border-0 shadow-sm mb-3 rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <span class="badge bg-soft-primary text-primary mb-2" style="background-color: #e7f0ff;">Recommended</span>
                                    <h5 class="fw-bold"><?php echo htmlspecialchars($job['job_title']); ?></h5>
                                    <p class="text-muted small mb-0"><i class="bi bi-building me-1"></i> <?php echo htmlspecialchars($job['company_name']); ?></p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a href="job-details.php?id=<?php echo $job['job_id']; ?>" class="btn btn-outline-primary rounded-pill px-4">View Match</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-emoji-frown display-1 text-muted"></i>
                    <h4 class="mt-3">No direct matches yet.</h4>
                    <p class="text-muted">Try adding more specific skills to your profile.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>