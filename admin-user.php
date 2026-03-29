<?php
session_start();
include("config/db.php");

// Protection: Only Admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. SETTINGS FOR PAGINATION
$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 2. GET FILTERS
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_role = isset($_GET['role']) ? mysqli_real_escape_string($conn, $_GET['role']) : '';

// 3. BUILD BASE QUERY
$where_clauses = ["user_id != '".$_SESSION['user_id']."'"];
if ($search != '') $where_clauses[] = "(fullname LIKE '%$search%' OR email LIKE '%$search%')";
if ($filter_role != '') $where_clauses[] = "role = '$filter_role'";

$where_sql = implode(" AND ", $where_clauses);

// 4. GET TOTAL COUNT
$total_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE $where_sql");
$total_results = mysqli_fetch_assoc($total_query)['count'];
$total_pages = ceil($total_results / $limit);

// 5. GET DATA
$query = "SELECT * FROM users WHERE $where_sql ORDER BY fullname ASC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management | PESO Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f4f7f6; }
        .id-thumbnail { width: 50px; height: 35px; object-fit: cover; border-radius: 4px; cursor: pointer; transition: all 0.3s ease; border: 1px solid #dee2e6; }
        .id-thumbnail:hover { transform: scale(4); z-index: 999; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .table-hover tbody tr:hover { background-color: #f8f9ff; transition: 0.3s; }
        .card { border-radius: 15px; }
        .btn-dashboard { transition: all 0.3s; }
        .btn-dashboard:hover { transform: translateX(-5px); }
        .bg-soft-primary { background-color: #e7f0ff; color: #0d6efd; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5 animate__animated animate__fadeIn">
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__bounceIn" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            User action performed successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-people-fill text-primary me-2"></i>User Management</h3>
        <a href="admin-dashboard.php" class="btn btn-outline-primary btn-sm shadow-sm rounded-pill px-3 btn-dashboard">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-sm p-3 mb-4 animate__animated animate__slideInDown">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search name or email..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="applicant" <?php echo ($filter_role == 'applicant') ? 'selected' : ''; ?>>Applicants</option>
                    <option value="employer" <?php echo ($filter_role == 'employer') ? 'selected' : ''; ?>>Employers</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 rounded-pill">Apply Filter</button>
                <a href="admin-user.php" class="btn btn-light border w-100 rounded-pill">Reset</a>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden animate__animated animate__fadeInUp animate__delay-1s">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 border-0">User Details</th>
                        <th class="border-0">Age / DOB</th>
                        <th class="border-0">ID Proof</th>
                        <th class="border-0">Status</th>
                        <th class="pe-4 text-end border-0">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($result)): 
                            $age_display = "N/A";
                            if (!empty($user['dob'])) {
                                $birthDate = new DateTime($user['dob']);
                                $today = new DateTime();
                                $age_display = $today->diff($birthDate)->y . " yrs";
                            }
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($user['fullname']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></div>
                                <span class="badge bg-soft-primary border border-primary-subtle mt-1" style="font-size: 0.65rem; text-transform: uppercase;">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo $age_display; ?></div>
                                <div class="text-muted small"><?php echo !empty($user['dob']) ? date('M d, Y', strtotime($user['dob'])) : 'No Date'; ?></div>
                            </td>
                            <td>
                                <?php if(!empty($user['id_path'])): ?>
                                    <img src="<?php echo $user['id_path']; ?>" class="id-thumbnail shadow-sm">
                                <?php else: ?>
                                    <span class="text-muted opacity-50 small">No ID Uploaded</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    $status_class = ($user['status'] == 'active') ? 'bg-success' : (($user['status'] == 'pending') ? 'bg-warning text-dark' : 'bg-danger');
                                ?>
                                <span class="badge rounded-pill <?php echo $status_class; ?> px-3">
                                    <?php echo strtoupper($user['status']); ?>
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <form action="process_user_action.php" method="POST" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <?php if($user['status'] !== 'active'): ?>
                                        <button type="submit" name="action" value="activate" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">Approve</button>
                                    <?php endif; ?>
                                    
                                    <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-1 shadow-sm" onclick="return confirm('WARNING: This will PERMANENTLY DELETE this account. Proceed?')">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-person-x display-4 text-muted opacity-25"></i>
                                <p class="text-muted mt-2">No users found matching your search.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>