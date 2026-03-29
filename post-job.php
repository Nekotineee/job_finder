<?php 
session_start();
include("config/db.php");

// Security: Only Employers or Admins can post jobs
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'employer' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 15px; }
        .form-label { font-size: 0.9rem; color: #555; }
        #logo-preview { width: 100px; height: 100px; object-fit: contain; display: none; border: 2px dashed #ddd; padding: 5px; }
    </style>
</head>
<body>

<?php include("includes/navbar.php"); // Or paste the navbar code we fixed earlier ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4 p-md-5">
                <div class="d-flex align-items-center mb-4">
                    <i class="bi bi-megaphone fs-2 text-primary me-3"></i>
                    <h3 class="fw-bold mb-0">Post a New Job Opening</h3>
                </div>
                
                <form action="save_job.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Company Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <img id="logo-preview" src="#" alt="Logo Preview" class="rounded">
                            <input type="file" name="logo" id="logo-input" class="form-control" accept="image/*">
                        </div>
                        <div class="form-text">Professional logos help attract more applicants.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Job Title</label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="e.g. Senior Accountant" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Job Type</label>
                            <select name="type" class="form-select">
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Project-based">Project-based</option>
                                <option value="Remote">Remote</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Baao, Camarines Sur" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Minimum Salary (₱)</label>
                            <input type="number" name="salary_min" class="form-control" placeholder="20000">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Maximum Salary (₱)</label>
                            <input type="number" name="salary_max" class="form-control" placeholder="35000">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Job Description</label>
                        <textarea name="description" class="form-control" rows="8" placeholder="Outline the responsibilities, requirements, and benefits..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">
                            <i class="bi bi-tags-fill me-1"></i> Required Skills
                        </label>
                        <textarea name="skills_required" class="form-control" rows="2" placeholder="e.g. Encoding, Excel, Customer Service, Driving" required></textarea>
                        <div class="form-text">Separate skills with a <strong>comma</strong>. This helps our system match your job with the right applicants!</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="post_job" class="btn btn-primary btn-lg fw-bold rounded-pill">
                            <i class="bi bi-cloud-arrow-up me-2"></i>Publish Job Opening
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script to preview the logo before uploading
    const logoInput = document.getElementById('logo-input');
    const logoPreview = document.getElementById('logo-preview');

    logoInput.onchange = evt => {
        const [file] = logoInput.files;
        if (file) {
            logoPreview.src = URL.createObjectURL(file);
            logoPreview.style.display = 'block';
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>