<?php
session_start();
require_once "../config.php";

/* ==========================
   AUTH CHECK
========================== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ==========================
   FETCH ADMIN INFO
========================== */
$admin = $conn->query("
    SELECT a.full_name, a.department 
    FROM admins a
    WHERE a.user_id = $user_id
")->fetch_assoc();

// Fallback in case admin row is missing
if (!$admin) {
    $admin = [
        'full_name' => 'System Admin',
        'department' => ''
    ];
}

/* ==========================
   DASHBOARD STATISTICS
========================== */
$total_students = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'] ?? 0;
$total_companies = $conn->query("SELECT COUNT(*) AS total FROM companys")->fetch_assoc()['total'] ?? 0;
$pending_companies = $conn->query("SELECT COUNT(*) AS total FROM companys WHERE status='Pending'")->fetch_assoc()['total'] ?? 0;
$pending_students = $conn->query("
    SELECT COUNT(*) AS total 
    FROM users u
    JOIN students s ON u.user_id = s.user_id
    WHERE u.status='Pending'
")->fetch_assoc()['total'] ?? 0;
$total_internships = $conn->query("SELECT COUNT(*) AS total FROM internships")->fetch_assoc()['total'] ?? 0;
$total_applications = $conn->query("SELECT COUNT(*) AS total FROM applications")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | UiTM Internship Finder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ===== STYLES SAME AS BEFORE ===== */
body { background:#f4f6f9; padding-top:80px; font-family:'Segoe UI',sans-serif; transition:0.3s; }
body.dark-mode { background:#121212; color:#e0e0e0; }
body.dark-mode .bg-white, body.dark-mode .quick-action, body.dark-mode .welcome-inner { background:#1f1f1f !important; color:#e0e0e0; }
body.dark-mode .navbar { background:#1f1f1f !important; }
body.dark-mode .nav-link, body.dark-mode .navbar-brand { color:#e0e0e0 !important; }

/* ===== NAVBAR ===== */
.navbar { background:linear-gradient(135deg,#4b2e83,#6f42c1); }
.navbar-brand, .nav-link { color:#fff !important; font-weight:600; }
.nav-link:hover { color:#f5c542 !important; }

/* ===== DASHBOARD CARD ===== */
.dashboard-card, .quick-action { height:180px; border-radius:18px; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; box-shadow:0 12px 25px rgba(0,0,0,0.18); transition:0.3s; }
.dashboard-card:hover, .quick-action:hover { transform:translateY(-6px); }

/* ===== COLORS ===== */
.bg-student { background:linear-gradient(135deg,#1e88e5,#42a5f5); color:#fff; }
.bg-company { background:linear-gradient(135deg,#43a047,#66bb6a); color:#fff; }
.bg-pending { background:linear-gradient(135deg,#f9a825,#fdd835); color:#000; }
.bg-internship { background:linear-gradient(135deg,#8e24aa,#ba68c8); color:#fff; }
.bg-application { background:linear-gradient(135deg,#e53935,#ef5350); color:#fff; }

/* ===== WELCOME ===== */
.welcome-board { margin-top:40px; background:linear-gradient(135deg,#4b2e83,#6f42c1); border-radius:22px; padding:40px; color:#fff; }
.welcome-inner { background:rgba(255,255,255,0.12); border-radius:18px; padding:35px; }

/* ===== FOOTER ===== */
footer {
    background: #000;
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    color: #fff;
    padding: 30px 0;
    margin-top: 60px;
    text-align: center;
    font-size: 0.875rem;
    transition: background 0.3s, color 0.3s;
}
body.dark-mode footer {
    background: #000;
    color: #fff;
}

</style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg fixed-top shadow ui-navbar">
<div class="container-fluid">

<a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
<i class="bi bi-mortarboard-fill fs-4"></i>
<span>UiTM Admin</span>
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link nav-animate" href="company.php">Companies</a></li>
<li class="nav-item"><a class="nav-link nav-animate" href="student.php">Students</a></li>
<li class="nav-item"><a class="nav-link nav-animate" href="internship.php">Internships</a></li>
<li class="nav-item"><a class="nav-link nav-animate" href="application.php">Applications</a></li>
</ul>

<div class="d-flex align-items-center gap-3">
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" id="darkToggle">
</div>

<div class="dropdown">
<a class="nav-link dropdown-toggle nav-animate" data-bs-toggle="dropdown">
<i class="bi bi-person-circle fs-5"></i>
</a>
<ul class="dropdown-menu dropdown-menu-end shadow">
<li class="dropdown-item-text small"><?= htmlspecialchars($admin['full_name']) ?></li>
<li><hr></li>
<li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
</ul>
</div>
</div>
</div>
</div>
</nav>

<div class="container">
<!-- ===== WELCOME ===== -->
<div class="welcome-board">
<div class="welcome-inner">
<h2 class="fw-bold">Welcome, <?= htmlspecialchars($admin['full_name']) ?></h2>
<p class="mb-0">Internship Management Dashboard | UiTM Puncak Perdana</p>
</div>
</div>

<!-- ===== STATS ===== -->
<div class="row g-4 mt-4">
<div class="col-md-4"><div class="dashboard-card bg-student"><h5>Students</h5><h2><?= $total_students ?></h2></div></div>
<div class="col-md-4"><div class="dashboard-card bg-company"><h5>Companies</h5><h2><?= $total_companies ?></h2></div></div>
<div class="col-md-4"><div class="dashboard-card bg-pending"><h5>Pending Companies</h5><h2><?= $pending_companies ?></h2></div></div>
<div class="col-md-4"><div class="dashboard-card bg-pending"><h5>Pending Students</h5><h2><?= $pending_students ?></h2></div></div>
<div class="col-md-4"><div class="dashboard-card bg-internship"><h5>Internships</h5><h2><?= $total_internships ?></h2></div></div>
<div class="col-md-4"><div class="dashboard-card bg-application"><h5>Applications</h5><h2><?= $total_applications ?></h2></div></div>
</div>

<!-- ===== CHARTS ===== -->
<div class="d-flex justify-content-between mt-5">
<div class="bg-white rounded-4 p-4 shadow flex-grow-1 me-3">
<h5 class="fw-bold">System Overview</h5>
<canvas id="overviewChart"></canvas>
</div>
<div class="bg-white rounded-4 p-4 shadow flex-grow-1 ms-3">
<h5 class="fw-bold">Company Status</h5>
<canvas id="companyChart"></canvas>
</div>
<div class="bg-white rounded-4 p-4 shadow flex-grow-1 ms-3">
<h5 class="fw-bold">Student Status</h5>
<canvas id="studentChart"></canvas>
</div>
</div>
</div>
<!-- ===== FOOTER ===== -->
<footer class="text-center mt-5 p-3">
    © <?= date("Y") ?> UiTM Puncak Perdana | Internship Finder System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* ===== DARK MODE ===== */
const toggle = document.getElementById('darkToggle');
if (localStorage.getItem('dark') === 'on') {
    document.body.classList.add('dark-mode');
    toggle.checked = true;
}
toggle.addEventListener('change', () => {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('dark', toggle.checked ? 'on' : 'off');
});

/* ===== CHARTS ===== */
new Chart(document.getElementById('overviewChart'), {
    type: 'bar',
    data: {
        labels: ['Students','Companies','Internships','Applications'],
        datasets: [{ data: [<?= $total_students ?>, <?= $total_companies ?>, <?= $total_internships ?>, <?= $total_applications ?>] }]
    }
});

new Chart(document.getElementById('companyChart'), {
    type: 'doughnut',
    data: {
        labels: ['Active','Pending'],
        datasets: [{ data: [<?= $total_companies - $pending_companies ?>, <?= $pending_companies ?>] }]
    }
});

new Chart(document.getElementById('studentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Active','Pending'],
        datasets: [{ data: [<?= $total_students - $pending_students ?>, <?= $pending_students ?>] }]
    }
});
</script>
</body>
</html>
