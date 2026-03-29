<body class="auth-page-bg">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card auth-card p-3">
                <div class="card-body">
                    <h4 class="fw-bold mb-3">Create New Password</h4>
                    <form action="update_password.php" method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold">New Password</label>
                            <input type="password" name="n_pass" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold">Confirm Password</label>
                            <input type="password" name="c_pass" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>