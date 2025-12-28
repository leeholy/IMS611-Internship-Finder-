<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ==========================
   FETCH STUDENT INFO
========================== */
$student = $conn->query(
    "SELECT full_name, uitm_id, programme, status 
     FROM students 
     WHERE user_id = $user_id"
)->fetch_assoc();

/* ==========================
   DASHBOARD STATS
========================== */
$total_internships = $conn->query(
    "SELECT COUNT(*) AS total FROM internships WHERE status='Open'"
)->fetch_assoc()['total'];

$total_applications = $conn->query(
    "SELECT COUNT(*) AS total FROM applications WHERE student_id=$user_id"
)->fetch_assoc()['total'];

$status_counts = ['Pending'=>0,'Approved'=>0,'Rejected'=>0];
$applications_status = $conn->query(
    "SELECT status, COUNT(*) AS count 
     FROM applications 
     WHERE student_id=$user_id 
     GROUP BY status"
)->fetch_all(MYSQLI_ASSOC);

foreach ($applications_status as $row) {
    $status_counts[$row['status']] = $row['count'];
}

// Fetch unread messages count
$unread_messages = $conn->query(
  "SELECT COUNT(*) AS total FROM messages WHERE student_id = $user_id"
)->fetch_assoc()['total'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Internship Finder | Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    padding-top: 80px;
}

/* ===== DARK MODE ===== */
body.dark-mode {
    background: #121212;
    color: #e0e0e0;
}
body.dark-mode .bg-white {
    background: #1f1f1f !important;
}
body.dark-mode .text-muted {
    color: #aaa !important;
}

/* ===== DARK MODE FIX (NAV + DASHBOARD) ===== */
body.dark-mode .navbar {
    background: #1f1f1f !important;
}
body.dark-mode .navbar-brand,
body.dark-mode .nav-link,
body.dark-mode .dropdown-toggle {
    color: #e0e0e0 !important;
}
body.dark-mode .nav-link:hover {
    color: #90caf9 !important;
}
body.dark-mode .dropdown-menu {
    background: #1f1f1f;
    border-color: #333;
}
body.dark-mode .dropdown-item {
    color: #e0e0e0;
}
body.dark-mode .dropdown-item:hover {
    background: #333;
}
body.dark-mode .dashboard-card {
    background: #1f1f1f !important;
    color: #e0e0e0 !important;
}
body.dark-mode .slide-box {
    background: linear-gradient(135deg, #212121, #424242);
}
body.dark-mode footer {
    background: #000;
}

/* ===== NAVBAR ===== */
.navbar-brand { font-weight: 800; }
.profile-pic {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
}

/* ===== DASHBOARD CARDS ===== */
.dashboard-card {
    height: 180px;
    border-radius: 16px;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.dashboard-card:hover {
    transform: translateY(-6px);
}

/* ===== STATUS CARD ===== */
.status-card {
    background: url('img/uitmpp.jpg') center/cover no-repeat;
    position: relative;
}
.status-overlay {
    background: rgba(0,0,0,0.55);
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #fff;
}

/* ===== WELCOME BOARD ===== */
.welcome-board {
    margin-top: 50px;
    background: linear-gradient(135deg, #3f51b5, #5c6bc0);
    border-radius: 20px;
    padding: 40px;
    color: #fff;
}
.welcome-inner {
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 35px;
}
.welcome-img {
    width: 180px;
    height: 180px;
    border-radius: 14px;
    object-fit: cover;
}
.welcome-search input,
.welcome-search select {
    height: 55px;
    border-radius: 50px;
}

/* ===== SLIDER ===== */
.slide-box {
    height: 200px;
    border-radius: 18px;
    background: linear-gradient(135deg, #1a237e, #3949ab);
    color: #fff;
    padding: 30px;
    display: flex;
    align-items: center;
    font-size: 1.3rem;
}

/* ===== FOOTER ===== */
footer {
    background: #111;
    padding: 30px 0;
    margin-top: 60px;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
<div class="container-fluid">

<a class="navbar-brand" href="dashboard.php">UiTM</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="application.php">Application</a></li>
<li class="nav-item"><a class="nav-link" href="document.php">Document</a></li>
<li class="nav-item"><a class="nav-link" href="internship.php">My Internship</a></li>
<li class="nav-item position-relative me-3">
    <a class="nav-link position-relative" href="messages.php">
        <i class="bi bi-envelope-fill"></i>
        <?php if($unread_messages > 0): ?>
          <span class="position-absolute top-1 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $unread_messages ?>
                  <span class="visually-hidden">unread messages</span>
          </span>

        <?php endif; ?>
    </a>
</li>
</ul>

<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item me-3">
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" id="darkToggle">
</div>
</li>

<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
<img src="../img/profile.jpg" class="profile-pic me-2">
<?= htmlspecialchars($student['full_name']) ?>
</a>
<ul class="dropdown-menu dropdown-menu-end">
<li><a class="dropdown-item" href="profile.php">Profile</a></li>
<li><hr></li>
<li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
</ul>
</li>

</ul>
</div>
</div>
</nav>

<div class="container">

<h2 class="fw-bold mb-1">Welcome, <?= htmlspecialchars($student['full_name']) ?></h2>
<p class="text-muted mb-4">
UiTM ID: <?= $student['uitm_id'] ?> |
Programme: <?= $student['programme'] ?> |
Status: <?= $student['status'] ?>
</p>

<!-- ===== DASHBOARD CARDS ===== -->
<div class="row g-4">
<div class="col-md-4">
<div class="dashboard-card bg-primary text-white flex-column">
<h6>Total Internships Available</h6>
<h1><?= $total_internships ?></h1>
</div>
</div>

<div class="col-md-4">
<div class="dashboard-card bg-success text-white flex-column">
<h6>Total Applications Submitted</h6>
<h1><?= $total_applications ?></h1>
</div>
</div>
<div class="col-md-4">
<div class="dashboard-card status-card">
<div class="status-overlay">
<h6 class="mb-3">Application Status</h6>

<div class="d-flex gap-2 flex-wrap justify-content-center">
<span class="bg-warning text-dark px-3 py-1 rounded-pill">Pending: <?= $status_counts['Pending'] ?></span>
<span class="bg-success px-3 py-1 rounded-pill">Approved: <?= $status_counts['Approved'] ?></span>
<span class="bg-danger px-3 py-1 rounded-pill">Rejected: <?= $status_counts['Rejected'] ?></span>
</div>
</div>
</div>
</div>

</div>

<!-- ===== WELCOME BOARD + FILTER ===== -->
<div class="welcome-board">
<div class="welcome-inner">
<div class="row g-4 align-items-center">

<div class="col-md-4 text-center">
<img src="../img/uitmpp.jpg" class="welcome-img">
</div>

<div class="col-md-8">
<h1 class="mb-3">Internship Finder</h1>

<form class="welcome-search row g-3" method="GET" action="internship.php">

<div class="col-md-6">
<select name="location" class="form-select">
<option value="">📍 Location (Malaysia)</option>
<option>Kuala Lumpur</option>
<option>Selangor</option>
<option>Johor</option>
<option>Penang</option>
<option>Perak</option>
<option>Pahang</option>
<option>Kedah</option>
<option>Kelantan</option>
<option>Terengganu</option>
<option>Melaka</option>
<option>Negeri Sembilan</option>
<option>Perlis</option>
<option>Sabah</option>
<option>Sarawak</option>
</select>
</div>

<div class="col-md-6">
<select name="course" class="form-select">
<option value="">🎓 Course (UiTM PP)</option>
<option>System</option>
<option>Library</option>
<option>Content</option>
<option>Record</option>
</select>
</div>

<div class="col-md-4">
<select name="allowance" class="form-select">
<option value="">💰 Allowance</option>
<option value="0">No Allowance</option>
<option value="300">≥RM100</option>
<option value="500">≥RM500</option>
<option value="1000">≥RM1,000</option>
</select>
</div>

<div class="col-md-4">
<select name="duration" class="form-select">
<option value="">⏱ Duration</option>
<option value="3">3 Month</option>
<option value="6">6 Month</option>
<option value="12">12 Month</option>
</select>
</div>

<div class="col-md-4 d-grid">
<button class="btn btn-warning fw-bold">🔍 Find Internship</button>
</div>

</form>

</div>
</div>
</div>
</div>

<!-- ===== UiTM THEMED POSTING SLIDER ===== -->
<div id="infoSlider" class="carousel slide mt-5" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- ===== SLIDE 1 ===== -->
    <div class="carousel-item active">
      <div class="row g-3 justify-content-center">

        <!-- CARD -->
        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">🎯</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Internship Tips</h6>
            <small style="color:#f5c542;">Admin • UiTM</small>
          </div>
        </div>

        <!-- CARD -->
        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">📄</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Resume Guide</h6>
            <small style="color:#f5c542;">Career Unit</small>
          </div>
        </div>

        <!-- CARD -->
        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">🏢</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Company Hiring</h6>
            <small style="color:#f5c542;">Tech Innovators</small>
          </div>
        </div>

      </div>
    </div>

    <!-- ===== SLIDE 2 ===== -->
    <div class="carousel-item">
      <div class="row g-3 justify-content-center">

        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">🚀</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Career Readiness</h6>
            <small style="color:#f5c542;">UiTM Admin</small>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">📢</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Interview Tips</h6>
            <small style="color:#f5c542;">Industry Partner</small>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div style="
            aspect-ratio:1/1;
            background:linear-gradient(135deg,#4b2e83,#6f42c1);
            border-radius:20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:16px;
            cursor:pointer;
            color:#fff;
            border:2px solid #f5c542;
            transition:0.3s;
          "
          onmouseover="this.style.transform='translateY(-8px) scale(1.04)';this.style.boxShadow='0 18px 35px rgba(75,46,131,0.6)'"
          onmouseout="this.style.transform='none';this.style.boxShadow='none'">
            <div style="font-size:2.6rem;">🧠</div>
            <h6 style="font-weight:800;margin:8px 0 3px;">Skill Workshop</h6>
            <small style="color:#f5c542;">UiTM Puncak Perdana</small>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>


</div>

<footer>
<div class="container text-center text-white small">
© <?= date("Y") ?> UiTM Puncak Perdana | Internship Finder System
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('darkToggle').addEventListener('change', () => {
    document.body.classList.toggle('dark-mode');
});
</script>

</body>
</html>
