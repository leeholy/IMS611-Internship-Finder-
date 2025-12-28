<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UiTM Internship Finder System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #4e73df, #1cc88a); min-height: 100vh; }
        .role-card { transition: 0.3s; border-radius: 15px; }
        .role-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.2); }
        .icon-box { font-size: 3rem; color: #4e73df; }
        .btn-space { margin-bottom: 0.5rem; }
    </style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="row text-center w-100">
        <div class="col-12 mb-5 text-white">
            <h1 class="fw-bold">UiTM Internship Finder System</h1>
            <p class="lead">A centralized platform for students, companies, and administrators</p>
        </div>

        <!-- Student Card -->
        <div class="col-md-4 mb-4">
            <div class="card role-card h-100">
                <div class="card-body">
                    <div class="icon-box mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                    <h4 class="fw-bold">Student</h4>
                    <p>Search and apply for internships, upload resumes, and track application status.</p>
                    <a href="student/login.php" class="btn btn-primary w-100 btn-space">Login</a>
                    <a href="student/signup.php" class="btn btn-primary w-100 btn-space">Sign Up</a>
                </div>
            </div>
        </div>

        <!-- Company Card -->
        <div class="col-md-4 mb-4">
            <div class="card role-card h-100">
                <div class="card-body">
                    <div class="icon-box mb-3"><i class="bi bi-building"></i></div>
                    <h4 class="fw-bold">Company</h4>
                    <p>Post internship vacancies, manage applications, and connect with UiTM students.</p>
                    <a href="company/login.php" class="btn btn-success w-100 btn-space">Login</a>
                    <a href="company/signup.php" class="btn btn-success w-100 btn-space">Sign Up</a>
                </div>
            </div>
        </div>

        <!-- Admin Card -->
        <div class="col-md-4 mb-4">
            <div class="card role-card h-100">
                <div class="card-body">
                    <div class="icon-box mb-3"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4 class="fw-bold">Administrator</h4>
                    <p>Approve users, monitor applications, and generate reports.</p>
                    <a href="admin/login.php" class="btn btn-dark w-100 btn-space">Login</a>
                    <!-- Optional: admin signup if allowed -->
                    <a href="admin/signup.php" class="btn btn-dark w-100 btn-space">Sign Up</a>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4 text-white small">© <?php echo date("Y"); ?> UiTM Puncak Perdana | Internship Finder System</div>
    </div>
</div>
</body>
</html>
