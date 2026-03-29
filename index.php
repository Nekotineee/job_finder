<?php
session_start();
include("config/db.php");

// --- Fetch Profile Picture for Navbar ---
$nav_profile_pic = null;
if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $nav_query = mysqli_query($conn, "SELECT profile_pic FROM users WHERE user_id = '$u_id'");
    $nav_user = mysqli_fetch_assoc($nav_query);
    $nav_profile_pic = $nav_user['profile_pic'] ?? null;
}

// Account Status Check
if (isset($_SESSION['user_id'])) {
    $check_id = $_SESSION['user_id'];
    $status_query = mysqli_query($conn, "SELECT status FROM users WHERE user_id = '$check_id'");
    $status_check = mysqli_fetch_assoc($status_query);

    if ($status_check && $status_check['status'] == 'inactive') {
        session_destroy();
        header("Location: login.php?msg=account_deactivated");
        exit();
    }
}

// 1. SEARCH LOGIC
$keyword = $_GET['keyword'] ?? '';
$location = $_GET['location'] ?? '';

$sql = "SELECT jobs.*, users.fullname as company_name 
        FROM jobs 
        LEFT JOIN users ON jobs.posted_by = users.user_id 
        WHERE jobs.status = 'active'";

if (!empty($keyword)) {
    $safe_keyword = mysqli_real_escape_string($conn, $keyword);
    $sql .= " AND (jobs.job_title LIKE '%$safe_keyword%' OR users.fullname LIKE '%$safe_keyword%')";
}

if (!empty($location)) {
    $safe_location = mysqli_real_escape_string($conn, $location);
    $sql .= " AND jobs.location LIKE '%$safe_location%'";
}

$sql .= " ORDER BY jobs.created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Finder | PESO Baao</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
        :root { 
            --peso-blue: #2557a7; 
            --peso-blue-hover: #1c4485;
            --light-blue-bg: #eef4ff;
            --border-color: #e4e2e0; 
        }
        
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #333; scroll-behavior: smooth; }

        .hero-section {
            padding: 100px 0;
            position: relative;
            background-color: #fff;
            overflow: hidden;
        }

        .hero-badge {
            background: var(--light-blue-bg);
            color: var(--peso-blue);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            display: inline-block;
        }

        .text-blue { color: var(--peso-blue); }
        .fw-800 { font-weight: 800; }

        .icon-circle {
            position: absolute;
            width: 50px;
            height: 50px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            animation: float 4s ease-in-out infinite;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .btn-blue { 
            background-color: var(--peso-blue); 
            color: white; 
            border: none; 
            transition: 0.3s;
        }
        .btn-blue:hover { 
            background-color: var(--peso-blue-hover); 
            color: white; 
            transform: translateY(-2px);
        }

        .play-btn {
            width: 48px;
            height: 48px;
            background: var(--peso-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(37, 87, 167, 0.3);
        }

        .hero-search-wrapper {
            max-width: 900px;
            background: white;
            border-radius: 100px;
            padding: 8px;
            border: 1px solid #eee;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        .form-control:focus { box-shadow: none; }

        .job-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .job-card:hover {
            transform: translateY(-5px);
            border-color: var(--peso-blue);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        /* --- HOW IT WORKS STYLING --- */
        .step-card {
            text-align: center;
            padding: 30px;
            border-radius: 20px;
            background: #fff;
            transition: 0.3s;
        }
        .step-icon {
            width: 70px;
            height: 70px;
            background: var(--light-blue-bg);
            color: var(--peso-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        .accordion-button:not(.collapsed) {
            background-color: var(--light-blue-bg);
            color: var(--peso-blue);
            box-shadow: none;
        }
        .accordion-item { border: 1px solid #eee; margin-bottom: 10px; border-radius: 12px !important; overflow: hidden; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<section class="hero-section text-center">
    <div class="container">
        <div class="mb-4">
            <span class="hero-badge">
                <i class="bi bi-briefcase-fill me-2"></i> No.1 Job Site in Baao
            </span>
        </div>

        <div class="floating-icons d-none d-lg-block">
            <div class="icon-circle" style="top: 20%; left: 15%; color: #4285F4;"><i class="bi bi-google"></i></div>
            <div class="icon-circle" style="top: 45%; left: 10%; color: #0077b5;"><i class="bi bi-linkedin"></i></div>
            <div class="icon-circle" style="bottom: 20%; left: 18%; color: #FF9900;"><i class="bi bi-amazon"></i></div>
            <div class="icon-circle" style="top: 15%; right: 15%; color: #00a4ef;"><i class="bi bi-microsoft"></i></div>
            <div class="icon-circle" style="bottom: 30%; right: 12%; color: #0d6efd;"><i class="bi bi-facebook"></i></div>
        </div>

        <h1 class="display-3 fw-800 mb-3">
            Search, Apply & <br>
            Get Your <span class="text-blue">Dream Job</span>
        </h1>

        <p class="text-muted mx-auto mb-5" style="max-width: 600px; font-size: 1.1rem; line-height: 1.6;">
            Your future starts here. Discover countless opportunities in Baao, take action by applying to jobs that match your skills, and transform your career today.
        </p>

        <div class="d-flex justify-content-center align-items-center gap-4 mb-5">
            <a href="#jobs" class="btn btn-blue btn-lg px-5 py-3 rounded-pill fw-bold shadow">Browse Jobs</a>
            <a href="#how-it-works" class="d-flex align-items-center text-decoration-none fw-bold text-dark gap-2">
                <span class="play-btn"><i class="bi bi-play-fill"></i></span>
                How It Works?
            </a>
        </div>

        <div class="hero-search-wrapper mx-auto shadow-lg">
            <form action="index.php" method="GET" class="row g-0 align-items-center">
                <div class="col-md-5 border-end py-2 px-4 text-start">
                    <label class="small fw-bold text-muted d-block">What</label>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-search text-blue me-2"></i>
                        <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" class="form-control border-0 shadow-none p-0" placeholder="Job title or company">
                    </div>
                </div>
                <div class="col-md-4 py-2 px-4 text-start">
                    <label class="small fw-bold text-muted d-block">Where</label>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt text-blue me-2"></i>
                        <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" class="form-control border-0 shadow-none p-0" placeholder="Baao, Cam Sur">
                    </div>
                </div>
                <div class="col-md-3 p-2">
                    <button type="submit" class="btn btn-blue w-100 py-3 rounded-pill fw-bold">Find Jobs</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section id="jobs" class="py-5 bg-light" style="min-height: 400px;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><?php echo ($keyword || $location) ? 'Search Results' : 'Recent Job Openings'; ?></h4>
            <?php if($keyword || $location): ?>
                <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill">Clear All</a>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6">
                    <div class="job-card">
                        <div class="mb-2">
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['job_title']); ?></h5>
                            <p class="mb-1 text-primary fw-600 small"><?php echo htmlspecialchars($row['company_name']); ?></p>
                            <p class="mb-3 text-muted small"><i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($row['location']); ?></p>
                        </div>
                        <div class="mb-4">
                            <span class="badge bg-success-subtle text-success border-success-subtle border p-2 rounded-3">
                                ₱<?php echo number_format($row['salary_min']); ?> - ₱<?php echo number_format($row['salary_max']); ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-auto">
                            <span class="text-muted small">Posted <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                            <a href="job-details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-sm btn-blue px-4 rounded-pill fw-bold">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-binoculars display-1 text-muted"></i>
                    <h5 class="mt-3 text-secondary">No matching jobs found.</h5>
                    <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-2">See All Jobs</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="how-it-works" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-800">How It <span class="text-blue">Works</span></h2>
            <p class="text-muted">Getting your next job is easier than you think.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card shadow-sm border">
                    <div class="step-icon"><i class="bi bi-person-plus"></i></div>
                    <h5 class="fw-bold">1. Create Account</h5>
                    <p class="text-muted small">Register as an applicant and build your professional profile with your resume.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card shadow-sm border">
                    <div class="step-icon"><i class="bi bi-search"></i></div>
                    <h5 class="fw-bold">2. Search Jobs</h5>
                    <p class="text-muted small">Browse through verified job listings from local employers in Baao and nearby areas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card shadow-sm border">
                    <div class="step-icon"><i class="bi bi-send-check"></i></div>
                    <h5 class="fw-bold">3. Apply & Get Hired</h5>
                    <p class="text-muted small">Apply to jobs with one click and track your application status through your dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light border-top">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-800">Frequently Asked <span class="text-blue">Questions</span></h2>
            <p class="text-muted">Common answers for job seekers and employers.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="homeFaq">
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                How do I apply for a job?
                            </button>
                        </h2>
                        <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#homeFaq">
                            <div class="accordion-body text-muted">Click "View Details" on any job and hit the Apply button. Ensure your profile is complete with a resume.</div>
                        </div>
                    </div>
                    <div class="accordion-item shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                Is this service free?
                            </button>
                        </h2>
                        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                            <div class="accordion-body text-muted">Yes, the PESO Baao Job Portal is a free service provided by the local government for all residents.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>