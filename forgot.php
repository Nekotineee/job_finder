<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | PESO BAAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page-bg bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <img src="image/pesologo.png" alt="PESO Logo" style="height: 50px;" class="mb-2">
                <h5 class="fw-bold">Password Recovery</h5>
            </div>

            <div class="card shadow-lg border-0 p-3 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold">Forgot your password?</h5>
                    <p class="text-muted small mb-4">Enter your email address and we'll help you reset it.</p>

                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger small py-2"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>

                    <form action="process_forgot.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>
                        <button type="submit" name="check_email" class="btn btn-primary w-100 fw-bold">Continue</button>
                    </form>

                    <div class="mt-4 text-center">
                        <a href="login.php" class="text-decoration-none small fw-bold text-primary">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>