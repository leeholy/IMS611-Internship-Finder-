<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Company') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ==========================
   FETCH COMPANY INFO
========================== */
$company = $conn->query("
    SELECT company_id, company_name, status
    FROM companys
    WHERE user_id = $user_id
")->fetch_assoc();

$company_id = $company['company_id'];

/* ==========================
   DASHBOARD STATS
========================== */
$total_internships = $conn->query("
    SELECT COUNT(*) total 
    FROM internships 
    WHERE company_id = $company_id
")->fetch_assoc()['total'];

$total_applications = $conn->query("
    SELECT COUNT(*) total
    FROM applications a
    JOIN internships i ON a.internship_id = i.internship_id
    WHERE i.company_id = $company_id
")->fetch_assoc()['total'];

$approved_count = $conn->query("
    SELECT COUNT(*) total
    FROM applications a
    JOIN internships i ON a.internship_id = i.internship_id
    WHERE i.company_id = $company_id AND a.status='Approved'
")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UiTM Internship Finder | Company Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    padding-top:80px;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#4b2e83;
}
.navbar-brand,
.nav-link{
    color:#fff !important;
    font-weight:600;
}
.nav-link:hover{
    color:#f5c542 !important;
}

/* ===== DASHBOARD CARDS ===== */
.dashboard-card{
    height:180px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:#fff;
    transition:0.3s;
}
.dashboard-card:hover{
    transform:translateY(-8px);
}

/* ===== COLORS ===== */
.bg-uitm{
    background:linear-gradient(135deg,#4b2e83,#6f42c1);
}
.bg-gold{
    background:linear-gradient(135deg,#f5c542,#e0a800);
}

/* ===== QUICK ACTION ===== */
.action-card{
    background:#fff;
    border-radius:16px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
    transition:0.3s;
    cursor:pointer;
}
.action-card:hover{
    transform:translateY(-6px);
}

/* ===== FOOTER ===== */
footer{
    background:#111;
    margin-top:60px;
    padding:30px 0;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg fixed-top shadow">
<div class="container-fluid">

<a class="navbar-brand fw-bold" href="dashboard.php">
<i class="bi bi-building"></i> UiTM
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="internship.php">Internships</a></li>
<li class="nav-item"><a class="nav-link" href="application.php">Applications</a></li>
<li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
<li class="nav-item"><a class="nav-link" href="student_search.php">Student Search</a></li>
</ul>

<ul class="navbar-nav ms-auto">
<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
<?= htmlspecialchars($company['company_name']) ?>
</a>
<ul class="dropdown-menu dropdown-menu-end">
<li><span class="dropdown-item-text small text-muted">
Status: <?= $company['status'] ?>
</span></li>
<li><hr></li>
<li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
</ul>
</li>
</ul>
</div>
</div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="container">

<h2 class="fw-bold mb-1">Welcome, <?= htmlspecialchars($company['company_name']) ?></h2>
<p class="text-muted mb-4">Company Dashboard Overview</p>

<!-- ===== STATS ===== -->
<div class="row g-4 mb-5">

<div class="col-md-4">
<div class="dashboard-card bg-uitm">
<h6>Total Internships Posted</h6>
<h1><?= $total_internships ?></h1>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card bg-success">
<h6>Total Applications Received</h6>
<h1><?= $total_applications ?></h1>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card bg-gold">
<h6>Students Accepted</h6>
<h1><?= $approved_count ?></h1>
</div>
</div>

</div>

<!-- ===== QUICK ACTIONS ===== -->
<div class="row g-4">

<div class="col-md-3">
<a href="internship.php" class="text-decoration-none text-dark">
<div class="action-card text-center">
<i class="bi bi-plus-circle fs-1 text-primary"></i>
<h6 class="mt-3 fw-bold">Post Internship</h6>
</div>
</a>
</div>

<div class="col-md-3">
<a href="application.php" class="text-decoration-none text-dark">
<div class="action-card text-center">
<i class="bi bi-people fs-1 text-success"></i>
<h6 class="mt-3 fw-bold">Review Applications</h6>
</div>
</a>
</div>

<div class="col-md-3">
<a href="history.php" class="text-decoration-none text-dark">
<div class="action-card text-center">
<i class="bi bi-clock-history fs-1 text-warning"></i>
<h6 class="mt-3 fw-bold">View History</h6>
</div>
</a>
</div>

<div class="col-md-3">
<a href="student_search.php" class="text-decoration-none text-dark">
<div class="action-card text-center">
<i class="bi bi-search fs-1 text-danger"></i>
<h6 class="mt-3 fw-bold">Search Student</h6>
</div>
</a>
</div>

</div>

</div>

<footer>
<div class="container text-center text-white small">
© <?= date("Y") ?> UiTM Puncak Perdana | Internship Finder System
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
