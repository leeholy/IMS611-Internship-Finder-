<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Company') {
    header("Location: ../auth/login.php");
    exit;
}

/* ==========================
   FETCH FILTER VALUES
========================== */
$faculty = $_GET['faculty'] ?? '';
$programme = $_GET['programme'] ?? '';
$min_gpa = $_GET['gpa'] ?? '';

/* ==========================
   BUILD QUERY
========================== */
$sql = "
    SELECT 
        s.full_name,
        s.faculty,
        s.programme,
        s.gpa,
        s.resume,
        s.supporting_documents,
        u.email,
        u.phone
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    WHERE s.status IN ('Active','Internship Complete')
";

if ($faculty !== '') {
    $sql .= " AND s.faculty = '" . $conn->real_escape_string($faculty) . "'";
}
if ($programme !== '') {
    $sql .= " AND s.programme = '" . $conn->real_escape_string($programme) . "'";
}
if ($min_gpa !== '') {
    $sql .= " AND s.gpa >= " . (float)$min_gpa;
}

$sql .= " ORDER BY s.gpa DESC";

$students = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Company | Student Search</title>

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
.navbar-brand,.nav-link{
    color:#fff !important;
    font-weight:600;
}
.nav-link:hover{
    color:#f5c542 !important;
}

/* ===== CARD ===== */
.card{
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
}

/* ===== FILTER ===== */
.filter-box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* ===== TABLE ===== */
.table thead{
    background:#4b2e83;
    color:#fff;
}

/* ===== BUTTON ===== */
.btn-uitm{
    background:#4b2e83;
    color:#fff;
}
.btn-uitm:hover{
    background:#3b236a;
    color:#fff;
}

/* ===== FOOTER ===== */
footer{
    background:#111;
    margin-top:60px;
    padding:30px 0;
}
</style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg fixed-top shadow">
<div class="container-fluid">
<a class="navbar-brand fw-bold" href="dashboard.php">
<i class="bi bi-building"></i> UiTM Company
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="internship.php">Internships</a></li>
<li class="nav-item"><a class="nav-link" href="application.php">Applications</a></li>
<li class="nav-item"><a class="nav-link active" href="student_search.php">Student Search</a></li>
<li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
</ul>

<ul class="navbar-nav ms-auto">
<li class="nav-item">
<a class="nav-link text-danger" href="logout.php">Logout</a>
</li>
</ul>
</div>
</div>
</nav>

<!-- ===== PAGE CONTENT ===== -->
<div class="container flex-grow-1 mt-5">
    <!-- Put your student search filter and table here -->
</div>

<!-- ===== FOOTER ===== -->
<footer>
<div class="container text-center text-white small">
© <?= date("Y") ?> UiTM Puncak Perdana | Internship Finder System
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
