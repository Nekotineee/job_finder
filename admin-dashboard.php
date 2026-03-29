<?php
session_start();
include("config/db.php");

// Protection: Only Admins allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?msg=access_denied");
    exit();
}

// 1. Get Filters
$filter_cat = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// 2. Fetch Totals (Fixed table name to contact_messages)
$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM jobs WHERE status='active'"))['count'];
$total_applicants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='applicant'"))['count'];
$total_employers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='employer'"))['count'];
$unread_msgs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE status='pending'"))['count'];

// 3. Fetch Recent Unreplied Inquiries for the Quick Reply Modal
$recent_inquiries = mysqli_query($conn, "SELECT * FROM contact_messages WHERE status='pending' ORDER BY created_at DESC LIMIT 5");

// 4. Build Recent Jobs Query
$job_sql = "SELECT jobs.*, users.fullname as employer_name 
            FROM jobs 
            LEFT JOIN users ON jobs.posted_by = users.user_id";

if ($filter_cat != '') {
    $job_sql .= " WHERE jobs.category = '$filter_cat'";
}

$job_sql .= " ORDER BY created_at DESC LIMIT 10";
$recent_jobs = mysqli_query($conn, $job_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PESO Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root { --peso-blue: #2557a7; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .stat-card { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; overflow: hidden; position: relative; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .icon-box { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: rgba(255,255,255,0.15); }
        .btn-blue { background-color: var(--peso-blue); color: white; border-radius: 50px; }
        .btn-blue:hover { background-color: #1c4485; color: white; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0 text-dark">Welcome back, <span class="text-primary">Admin</span>!</h2>
            <p class="text-muted small text-uppercase fw-bold">Management Console • Baao, Cam Sur</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-white border shadow-sm rounded-pill px-4 me-2 position-relative" data-bs-toggle="modal" data-bs-target="#quickInquiryModal">
                <i class="bi bi-chat-left-text-fill me-2 text-primary"></i>Quick Reply
                <?php if($unread_msgs > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $unread_msgs; ?></span>
                <?php endif; ?>
            </button>
            <a href="admin-user.php" class="btn btn-white border shadow-sm rounded-pill px-4 me-2">
                <i class="bi bi-people-fill me-2 text-primary"></i>Users
            </a>
            <a href="logout.php" class="btn btn-danger rounded-pill px-4 shadow-sm">Logout</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white p-3 rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="icon-box"><i class="bi bi-briefcase fs-3"></i></div>
                        <div class="text-end">
                            <div class="small opacity-75 fw-bold">Active Jobs</div>
                            <div class="h2 fw-bold mb-0"><?php echo $total_jobs; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white p-3 rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="icon-box"><i class="bi bi-person-badge fs-3"></i></div>
                        <div class="text-end">
                            <div class="small opacity-75 fw-bold">Applicants</div>
                            <div class="h2 fw-bold mb-0"><?php echo $total_applicants; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-dark text-white p-3 rounded-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="icon-box"><i class="bi bi-building fs-3"></i></div>
                        <div class="text-end">
                            <div class="small opacity-75 fw-bold">Employers</div>
                            <div class="h2 fw-bold mb-0"><?php echo $total_employers; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-white p-3 rounded-4 border">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="icon-box bg-light"><i class="bi bi-envelope-heart-fill fs-3 text-danger"></i></div>
                        <div class="text-end text-dark">
                            <div class="small text-muted fw-bold">New Inquiries</div>
                            <div class="h2 fw-bold mb-0"><?php echo $unread_msgs; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-4 px-4 border-0">
            <div class="row align-items-center">
                <div class="col-md-6"><h5 class="fw-bold mb-0">Recent Job Submissions</h5></div>
                <div class="col-md-6 text-end">
                    <form method="GET" class="d-inline-flex gap-2">
                        <select name="category" class="form-select form-select-sm rounded-pill px-3 shadow-sm" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php 
                            $cats = ["Construction", "Information Technology", "Education", "Healthcare", "Government"];
                            foreach($cats as $c) {
                                $sel = ($filter_cat == $c) ? 'selected' : '';
                                echo "<option value='$c' $sel>$c</option>";
                            }
                            ?>
                        </select>
                        <a href="admin-dashboard.php" class="btn btn-sm btn-light border rounded-pill px-3">Reset</a>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Job Details</th>
                        <th>Employer</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($recent_jobs) > 0): ?>
                        <?php while($job = mysqli_fetch_assoc($recent_jobs)): ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($job['job_title']); ?></div>
                                <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($job['location']); ?></div>
                            </td>
                            <td><span class="fw-semibold text-secondary small"><?php echo htmlspecialchars($job['employer_name'] ?? 'System Admin'); ?></span></td>
                            <td><span class="badge bg-light text-primary border rounded-pill px-3"><?php echo htmlspecialchars($job['category']); ?></span></td>
                            <td>
                                <span class="badge <?php echo ($job['status'] == 'active') ? 'bg-success-subtle text-success' : 'bg-light text-muted'; ?> rounded-pill px-3">
                                    <?php echo ucfirst($job['status']); ?>
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <form action="process_job_action.php" method="POST" class="d-inline">
                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                    <button type="submit" name="action" value="delete" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Delete permanently?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No jobs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="quickInquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold"><i class="bi bi-reply-all-fill text-primary me-2"></i>Recent Inquiries</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if(mysqli_num_rows($recent_inquiries) > 0): ?>
                    <?php while($msg = mysqli_fetch_assoc($recent_inquiries)): ?>
                        <div class="border rounded-4 p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold text-primary"><?php echo htmlspecialchars($msg['fullname']); ?></span>
                                <span class="small text-muted"><?php echo date('M d, h:i A', strtotime($msg['created_at'])); ?></span>
                            </div>
                            <p class="small text-dark mb-3">"<?php echo htmlspecialchars($msg['message']); ?>"</p>
                            
                            <form action="process_admin_reply.php" method="POST" class="row g-2">
                                <input type="hidden" name="contact_id" value="<?php echo $msg['id']; ?>">
                                <input type="hidden" name="user_email" value="<?php echo $msg['email']; ?>">
                                <div class="col-9">
                                    <input type="text" name="admin_message" class="form-control form-control-sm rounded-pill" placeholder="Write a quick response..." required>
                                </div>
                                <div class="col-3">
                                    <button type="submit" name="send_reply" class="btn btn-primary btn-sm w-100 rounded-pill">Send</button>
                                </div>
                            </form>
                        </div>  
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check2-all display-4 text-success"></i>
                        <p class="text-muted mt-2">All caught up! No pending inquiries.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>