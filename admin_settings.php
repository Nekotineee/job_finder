<?php
session_start();
include("config/db.php");

// Protection: Only Admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Form Submission
if (isset($_POST['save_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $key = mysqli_real_escape_string($conn, $key);
        $value = mysqli_real_escape_string($conn, $value);
        mysqli_query($conn, "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
    }
    $msg = "Settings updated successfully!";
}

// Fetch All Settings
$settings_query = mysqli_query($conn, "SELECT * FROM settings");
$settings = [];
while($row = mysqli_fetch_assoc($settings_query)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Settings | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 class="fw-bold mb-4">System Settings</h3>
                
                <?php if(isset($msg)): ?>
                    <div class="alert alert-success"><?php echo $msg; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Website Name</label>
                        <input type="text" name="settings[site_name]" class="form-control" value="<?php echo $settings['site_name']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Contact Email</label>
                        <input type="email" name="settings[contact_email]" class="form-control" value="<?php echo $settings['contact_email']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Office Address</label>
                        <textarea name="settings[office_address]" class="form-control" rows="2"><?php echo $settings['office_address']; ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Maintenance Mode</label>
                        <select name="settings[maintenance_mode]" class="form-select">
                            <option value="off" <?php echo ($settings['maintenance_mode'] == 'off') ? 'selected' : ''; ?>>Off (Site Live)</option>
                            <option value="on" <?php echo ($settings['maintenance_mode'] == 'on') ? 'selected' : ''; ?>>On (Site Hidden)</option>
                        </select>
                    </div>

                    <button type="submit" name="save_settings" class="btn btn-primary px-5">Save All Changes</button>
                    <a href="admin-dashboard.php" class="btn btn-link text-muted">Back to Dashboard</a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>