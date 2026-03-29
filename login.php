<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { 
            --peso-blue: #2557a7; 
            --peso-blue-hover: #1c4485;
            --light-blue-bg: #eef4ff;
        }
        body { 
            background-color: #f8f9fa; 
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            border-radius: 20px !important;
            background: #ffffff;
        }
        .btn-primary {
            background-color: var(--peso-blue);
            border: none;
        }
        .btn-primary:hover {
            background-color: var(--peso-blue-hover);
        }
        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #e4e2e0;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-social:hover {
            background-color: #f8f9fa;
            border-color: #ccc;
        }
        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #adb5bd;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .auth-divider::before, .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }
        .auth-divider:not(:empty)::before { margin-right: 15px; }
        .auth-divider:not(:empty)::after { margin-left: 15px; }
        
        .input-group-text {
            background-color: #fff;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <a href="index.php" class="text-decoration-none text-dark fw-bold">
                    <img src="image/pesologo.png" alt="PESO Logo" style="height: 60px;" class="mb-2">
                    <h5 class="fw-bold mb-0">PESO <span style="color: var(--peso-blue);">BAAO</span></h5>
                </a>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'account_deactivated'): ?>
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4" role="alert">
                        <div class="d-flex align-items-center small">
                            <i class="bi bi-exclamation-octagon-fill fs-5 me-2"></i>
                            <div><strong>Deactivated:</strong> Visit the PESO office in Baao for assistance.</div>
                        </div>
                    </div>
                <?php elseif($_GET['msg'] == 'invalid_credentials'): ?>
                    <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 text-center small" role="alert">
                        <i class="bi bi-shield-lock-fill me-2"></i> Invalid email or password.
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card auth-card shadow-lg border-0 p-3">
                <div class="card-body">
                    <h4 class="fw-bold text-start mb-1">Welcome back!</h4>
                    <p class="text-muted small mb-4">Sign in to continue to your dashboard.</p>
                    
                    <div class="mb-3">
                        <a href="#" class="btn-social">
                            <i class="bi bi-google me-2 text-danger"></i> Continue with Google
                        </a>
                        <a href="#" class="btn-social">
                            <i class="bi bi-facebook me-2 text-primary"></i> Continue with Facebook
                        </a>
                    </div>

                    <div class="auth-divider">or use email</div>
                    
                    <form action="process_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control ps-0" placeholder="name@example.com" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label small fw-bold">Password</label>
                                <a href="forgot.php" class="small text-decoration-none fw-bold" style="color: var(--peso-blue);">Forgot?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control ps-0" placeholder="Enter password" required>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-3">
                            Sign In
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center">
                        <p class="small mb-0 text-muted">Don't have an account?</p>
                        <a href="register.php" class="text-decoration-none fw-bold" style="color: var(--peso-blue);">Register here</a>
                    </div>
                </div>
            </div>
            
            <p class="text-center text-muted small mt-4">
                &copy; <?php echo date("Y"); ?> PESO Baao. Supporting local employment.
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>