<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | PESO Baao</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --primary-blue: #2557a7; --bg-gray: #f8f9fa; --border-color: #e0e0e0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-gray); color: #333; }
        .auth-page-bg { min-height: 100vh; display: flex; align-items: center; padding: 40px 0; background: linear-gradient(135deg, #f3f2f1 0%, #e4e2e0 100%); }
        .auth-card { border: none; border-radius: 20px; background: #fff; box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important; animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #495057; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 1px solid var(--border-color); }
        .form-control:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(37, 87, 167, 0.1); }
        .id-upload-box { background-color: #f8f9fa; border: 2px dashed #ccd0d4; transition: 0.3s; }
        .id-upload-box:hover { border-color: var(--primary-blue); background-color: #f0f4f8; }
        .btn-primary { background-color: var(--primary-blue); border: none; border-radius: 10px; padding: 12px; font-weight: 700; transition: 0.3s; }
        .btn-primary:hover { background-color: #1a3f7a; transform: translateY(-1px); }
    </style>
</head>
<body>
<div class="auth-page-bg">
    <div class="container d-flex justify-content-center">
        <div class="card auth-card p-4 p-md-5" style="max-width: 600px; width: 100%;">
            <div class="text-center mb-4">
                <img src="image/pesologo.png" alt="PESO Logo" style="height: 70px;" class="mb-3">
                <h4 class="fw-bold text-dark">Join PESO Baao</h4>
                <p class="text-muted small">Access employment opportunities and community services.</p>
            </div>

            <form action="register_process.php" method="POST" enctype="multipart/form-data" id="regForm" onsubmit="return validateForm()">
                
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Juan Dela Cruz" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="juan@example.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="09XXXXXXXXX" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address (Barangay, Baao, Camarines Sur)</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g. San Roque, Baao" required>
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <div class="d-flex gap-1">
                            <select id="dob_month" class="form-select form-select-sm" required>
                                <option value="" disabled selected>Month</option>
                                <?php $m = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]; 
                                foreach($m as $i=>$n) printf('<option value="%02d">%s</option>', $i+1, $n); ?>
                            </select>
                            <input type="number" id="dob_day" class="form-control form-control-sm" style="width: 70px;" placeholder="DD" min="1" max="31" required>
                            <input type="number" id="dob_year" class="form-control form-control-sm" placeholder="YYYY" min="1900" max="2026" required>
                        </div>
                        <input type="hidden" name="dob" id="dob">
                        <div id="age-error" class="text-danger mt-1 small fw-bold" style="display:none;">You must be at least 18 years old.</div>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Account Type</label>
                        <select name="role" class="form-select">
                            <option value="applicant">Job Seeker</option>
                            <option value="employer">Employer</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div id="password-error" class="text-danger small fw-bold mb-3" style="display:none;">Passwords do not match.</div>
                </div>

                <div class="mb-4 p-3 rounded-3 id-upload-box">
                    <label class="form-label fw-bold mb-1"><i class="bi bi-person-badge me-1 text-primary"></i> Verification: Valid ID</label>
                    <input type="file" name="valid_id" class="form-control form-control-sm" accept="image/*,.pdf" required>
                    <div class="form-text mt-1 small" style="font-size: 0.7rem;">Please upload a clear photo of your Voter's ID, Driver's License, or PhilID.</div>
                </div>

                <button type="submit" name="register" class="btn btn-primary w-100 shadow-sm mb-3">Create Official Account</button>
                
                <div class="text-center">
                    <span class="text-muted small">Already registered?</span>
                    <a href="login.php" class="text-primary fw-bold text-decoration-none small ms-1">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateForm() {
    let isValid = true;

    // Age Validation
    const m = document.getElementById('dob_month').value;
    const d = document.getElementById('dob_day').value;
    const y = document.getElementById('dob_year').value;
    const dobStr = `${y}-${m}-${d.padStart(2, '0')}`;
    document.getElementById('dob').value = dobStr;

    const age = Math.floor((new Date() - new Date(dobStr)) / 31557600000);
    if (age < 18) {
        document.getElementById('age-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('age-error').style.display = 'none';
    }

    // Password Confirmation
    const pass = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    if (pass !== confirm) {
        document.getElementById('password-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('password-error').style.display = 'none';
    }

    return isValid;
}
</script>
</body>
</html>