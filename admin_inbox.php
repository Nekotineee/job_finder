<?php
session_start();
include("config/db.php");

// Protection: Only Admins allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM messages WHERE id = '$del_id'");
    header("Location: admin_inbox.php?msg=deleted");
}

$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Inbox | PESO Baao</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --peso-blue: #2557a7; }
        body { background-color: #f4f7f6; }
        .inbox-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .unread-row { background-color: #f0f7ff !important; font-weight: 600; }
        .table thead { background-color: var(--peso-blue); color: white; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="bi bi-envelope-paper-fill me-2 text-primary"></i> Message Inbox</h2>
                <a href="admin-dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
            </div>

            <div class="card inbox-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Sender</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="<?php echo ($row['status'] == 'unread') ? 'unread-row' : ''; ?>">
                                <td class="ps-4 small"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($row['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['status'] == 'unread') ? 'bg-primary' : 'bg-secondary'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#viewMsg<?php echo $row['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="admin_inbox.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal fade" id="viewMsg<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-0 bg-light">
                                            <h5 class="fw-bold mb-0">Message Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="d-flex justify-content-between mb-3">
                                                <div>
                                                    <p class="small text-muted mb-0">From</p>
                                                    <h6 class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                                </div>
                                                <div class="text-end">
                                                    <p class="small text-muted mb-0">Date</p>
                                                    <h6 class="fw-bold"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></h6>
                                                </div>
                                            </div>
                                            
                                            <p class="small text-muted mb-1">Subject</p>
                                            <h6 class="fw-bold mb-3"><?php echo htmlspecialchars($row['subject']); ?></h6>

                                            <div class="p-3 bg-light rounded-3 mb-4" style="font-size: 0.95rem; border: 1px solid #eee;">
                                                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                                            </div>

                                            <div class="d-grid gap-2">
                                                <a href="mark_read.php?id=<?php echo $row['id']; ?>&email=<?php echo urlencode($row['email']); ?>&subject=RE: <?php echo urlencode($row['subject']); ?>" 
                                                class="btn btn-primary py-2 fw-bold rounded-pill">
                                                <i class="bi bi-reply-fill me-2"></i> Reply via Email
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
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