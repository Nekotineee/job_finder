<?php
session_start();
include("config/db.php");

// --- 1. SEARCH, FILTER & SORT LOGIC ---
$sql = "SELECT * FROM jobs WHERE 1=1";

// Filter by Keyword
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $sql .= " AND (job_title LIKE '%$q%' OR company_name LIKE '%$q%' OR description LIKE '%$q%')";
}

// Filter by Location
if (isset($_GET['location']) && !empty($_GET['location'])) {
    $loc = mysqli_real_escape_string($conn, $_GET['location']);
    $sql .= " AND location = '$loc'";
}

// Filter by Job Type (Checkboxes)
if (isset($_GET['type']) && is_array($_GET['type'])) {
    $types = array_map(function($val) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, $val) . "'";
    }, $_GET['type']);
    $type_list = implode(',', $types);
    $sql .= " AND job_type IN ($type_list)";
}

// Sorting Logic
$sort = $_GET['sort'] ?? 'newest';
if ($sort == 'salary_desc') {
    $sql .= " ORDER BY salary_max DESC";
} else {
    $sql .= " ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $sql);
$total_found = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Jobs | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --peso-blue: #2557a7; }
        body { background-color: #f8f9fa; }
        
        .job-card {
            background: white;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 1px solid #eee !important;
        }
        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
            border-color: var(--peso-blue) !important;
        }
        .job-badge {
            background: #f0f5ff;
            color: #2557a7;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-salary {
            background: #e6fffa;
            color: #008080;
        }
        .sticky-filter {
            top: 90px;
        }

        /* Ensure the navbar always stays on top of sticky elements */
        .navbar {
            z-index: 1050 !important; /* Higher than Bootstrap's default sticky-top */
        }

        /* Adjust the sidebar sticky position so it doesn't overlap header padding */
        .sticky-sidebar { 
            top: 90px; 
            z-index: 1000; /* Lower than the navbar */
        }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-lg-top sticky-filter">
                <h6 class="fw-bold mb-4 text-primary">
                    <i class="bi bi-sliders2-vertical me-2"></i>Refine Search
                </h6>
                
                <form action="jobs.php" method="GET">
                    <input type="hidden" name="sort" value="<?php echo $sort; ?>">

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Keyword</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 ps-0 form-control-sm shadow-none" 
                                   placeholder="Job title..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Location</label>
                        <select class="form-select form-select-sm shadow-none" name="location">
                            <option value="">All Areas</option>
                            <option value="Baao" <?php if(isset($_GET['location']) && $_GET['location'] == 'Baao') echo 'selected'; ?>>Baao (Local)</option>
                            <option value="Iriga City" <?php if(isset($_GET['location']) && $_GET['location'] == 'Iriga City') echo 'selected'; ?>>Iriga City</option>
                            <option value="Nabua" <?php if(isset($_GET['location']) && $_GET['location'] == 'Nabua') echo 'selected'; ?>>Nabua</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Employment Type</label>
                        <?php 
                        $types_arr = ['Full-time', 'Part-time', 'Contract', 'Project-based'];
                        foreach($types_arr as $t): 
                            $checked = (isset($_GET['type']) && in_array($t, $_GET['type'])) ? 'checked' : '';
                        ?>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" name="type[]" value="<?php echo $t; ?>" id="<?php echo $t; ?>" <?php echo $checked; ?>>
                            <label class="form-check-label small" for="<?php echo $t; ?>"><?php echo $t; ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill">Apply Filters</button>
                    <a href="jobs.php" class="btn btn-link btn-sm w-100 text-decoration-none mt-2 text-muted">Reset All</a>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 mt-4 mt-lg-0">
                <div>
                    <h4 class="fw-bold mb-0">Available Jobs</h4>
                    <p class="text-muted small mb-0">Found <?php echo $total_found; ?> results</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-white btn-sm border dropdown-toggle px-3 rounded-pill shadow-sm" type="button" data-bs-toggle="dropdown">
                        Sort by: <?php echo ($sort == 'salary_desc') ? 'Salary' : 'Newest'; ?>
                    </button>
                    <ul class="dropdown-menu shadow border-0">
                        <li><a class="dropdown-item" href="jobs.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'newest'])); ?>">Newest First</a></li>
                        <li><a class="dropdown-item" href="jobs.php?<?php echo http_build_query(array_merge($_GET, ['sort' => 'salary_desc'])); ?>">Salary: High to Low</a></li>
                    </ul>
                </div>
            </div>

            <?php if($total_found > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="job-card mb-3 shadow-sm p-4">
                        <div class="row align-items-center">
                            <div class="col-md-9">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="fw-bold mb-0 me-2 text-dark"><?php echo $row['job_title']; ?></h5>
                                    <?php if(strtotime($row['created_at']) > strtotime('-3 days')): ?>
                                        <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;">NEW</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-primary fw-600 mb-3" style="font-size: 0.9rem;">
                                    <i class="bi bi-building me-1"></i> <?php echo $row['company_name']; ?>
                                </p>
                                
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="job-badge"><i class="bi bi-geo-alt me-1"></i> <?php echo $row['location']; ?></span>
                                    <span class="job-badge"><i class="bi bi-briefcase me-1"></i> <?php echo $row['job_type']; ?></span>
                                    <?php if($row['salary_min'] > 0): ?>
                                        <span class="job-badge badge-salary">
                                            ₱<?php echo number_format($row['salary_min']); ?> - <?php echo number_format($row['salary_max']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                                <a href="job-details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-primary w-100 rounded-pill fw-bold">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                    <h5 class="fw-bold">No jobs match your criteria</h5>
                    <p class="text-muted">Try changing your filters or searching for something else.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>