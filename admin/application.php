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

/* ==========================
   HANDLE APPROVE / REJECT APPLICATION
========================== */
if (isset($_GET['action'], $_GET['id'])) {
    $application_id = (int) $_GET['id'];

    if ($_GET['action'] === 'approve') {
        $conn->query("
            UPDATE applications 
            SET status = 'Approved'
            WHERE application_id = $application_id
        ");
    }

    if ($_GET['action'] === 'reject') {
        $conn->query("
            UPDATE applications 
            SET status = 'Rejected'
            WHERE application_id = $application_id
        ");
    }

    header("Location: application.php");
    exit;
}

/* ==========================
   FETCH APPLICATIONS
========================== */
$applications = $conn->query("
    SELECT a.application_id, a.status, a.submitted_date,
           s.full_name, s.uitm_id, s.programme,
           i.title AS internship_title,
           c.company_name
    FROM applications a
    JOIN students s ON a.student_id = s.student_id
    JOIN internships i ON a.internship_id = i.internship_id
    JOIN companys c ON i.company_id = c.company_id
    ORDER BY a.submitted_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Applications | UiTM Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background:#f4f6f9;
    padding-top:80px;
    font-family:'Segoe UI',sans-serif;
}

/* ===== NAVBAR ===== */
.navbar {
    background:linear-gradient(135deg,#4b2e83,#6f42c1);
}
.navbar-brand,
.nav-link {
    color:#fff !important;
    font-weight:600;
}
.nav-link:hover {
    color:#f5c542 !important;
}

/* ===== CARD ===== */
.page-card {
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

/* ===== STATUS BADGES ===== */
.badge-pending { background:#fdd835; color:#000; }
.badge-approved { background:#43a047; }
.badge-rejected { background:#e53935; }

/* ===== BUTTON ===== */
.action-btn {
    border-radius:50px;
    padding:6px 14px;
    font-size:0.85rem;
}

/* ===== TABLE ===== */
.table th {
    background:#f5f6fa;
}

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
<nav class="navbar navbar-expand-lg fixed-top shadow">
<div class="container-fluid">

<a class="navbar-brand" href="dashboard.php">
<i class="bi bi-mortarboard-fill"></i> UiTM Admin
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="company.php">Companies</a></li>
<li class="nav-item"><a class="nav-link active" href="student.php">Students</a></li>
<li class="nav-item"><a class="nav-link active" href="application.php">Applications</a></li>
<li class="nav-item"><a class="nav-link" href="internship.php">Internships</a></li>
</ul>

<ul class="navbar-nav ms-auto">
<li class="nav-item">
<a class="nav-link text-danger" href="logout.php">Logout</a>
</li>
</ul>
</div>
</div>
</nav>

<div class="container">

<h3 class="fw-bold mb-4">Internship Applications</h3>

<div class="page-card">

<table class="table table-hover align-middle">
<thead>
<tr>
<th>Num</th>
<th>Student</th>
<th>Programme</th>
<th>Company</th>
<th>Internship</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($applications->num_rows > 0): ?>
<?php $i = 1; while ($row = $applications->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td>
<strong><?= htmlspecialchars($row['full_name']) ?></strong><br>
<small class="text-muted">UiTM ID: <?= htmlspecialchars($row['uitm_id']) ?></small>
</td>
<td><?= htmlspecialchars($row['programme']) ?></td>
<td><?= htmlspecialchars($row['company_name']) ?></td>
<td><?= htmlspecialchars($row['internship_title']) ?></td>
<td>
<?php if ($row['status'] === 'Pending'): ?>
<span class="badge badge-pending">Pending</span>
<?php elseif ($row['status'] === 'Approved'): ?>
<span class="badge badge-approved">Approved</span>
<?php else: ?>
<span class="badge badge-rejected">Rejected</span>
<?php endif; ?>
</td>
<td>
<?php if ($row['status'] === 'Pending'): ?>
<a href="?action=approve&id=<?= $row['application_id'] ?>"
   class="btn btn-success action-btn"
   onclick="return confirm('Approve this application?')">
Approve
</a>
<a href="?action=reject&id=<?= $row['application_id'] ?>"
   class="btn btn-danger action-btn"
   onclick="return confirm('Reject this application?')">
Reject
</a>
<?php else: ?>
<small class="text-muted">No Action</small>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="7" class="text-center text-muted">No applications found</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="text-center mt-5 p-3">
    © <?= date("Y") ?> UiTM Puncak Perdana | Internship Finder System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
