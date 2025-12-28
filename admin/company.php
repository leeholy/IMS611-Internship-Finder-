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
   HANDLE APPROVE / REJECT
========================== */
if (isset($_GET['action'], $_GET['id'])) {
    $company_id = (int) $_GET['id'];

    if ($_GET['action'] === 'approve') {
        $conn->query("
            UPDATE companys 
            SET status = 'Active', edited_date = NOW()
            WHERE company_id = $company_id
        ");
    }

    if ($_GET['action'] === 'reject') {
        $conn->query("
            UPDATE companys 
            SET status = 'Rejected', edited_date = NOW()
            WHERE company_id = $company_id
        ");
    }

    header("Location: company.php");
    exit;
}

/* ==========================
   FETCH COMPANIES
========================== */
$companies = $conn->query("
    SELECT c.company_id, c.company_name, c.industry, c.hr_contact_name,
           c.hr_email, c.contact_number, c.status, c.created_date
    FROM companys c
    ORDER BY c.created_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Companies | UiTM Admin</title>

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

/* ===== PAGE CARD ===== */
.page-card {
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

/* ===== STATUS BADGE ===== */
.badge-pending { background:#fdd835; color:#000; }
.badge-active { background:#43a047; }
.badge-rejected { background:#e53935; }

/* ===== ACTION BUTTON ===== */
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
<li class="nav-item"><a class="nav-link active" href="company.php">Companies</a></li>
<li class="nav-item"><a class="nav-link" href="student.php">Students</a></li>
<li class="nav-item"><a class="nav-link" href="internship.php">Internships</a></li>
<li class="nav-item"><a class="nav-link" href="application.php">Applications</a></li>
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

<!-- ===== PAGE HEADER ===== -->
<h3 class="fw-bold mb-4">Company Management</h3>

<div class="page-card">

<table class="table table-hover align-middle">
<thead>
<tr>
<th>Num</th>
<th>Company</th>
<th>Industry</th>
<th>HR Contact</th>
<th>Email</th>
<th>Phone</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($companies->num_rows > 0): ?>
<?php $i = 1; while ($row = $companies->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td>
<strong><?= htmlspecialchars($row['company_name']) ?></strong><br>
<small class="text-muted"><?= date("d M Y", strtotime($row['created_date'])) ?></small>
</td>
<td><?= htmlspecialchars($row['industry']) ?></td>
<td><?= htmlspecialchars($row['hr_contact_name']) ?></td>
<td><?= htmlspecialchars($row['hr_email']) ?></td>
<td><?= htmlspecialchars($row['contact_number']) ?></td>
<td>
<?php if ($row['status'] === 'Pending'): ?>
<span class="badge badge-pending">Pending</span>
<?php elseif ($row['status'] === 'Active'): ?>
<span class="badge badge-active">Active</span>
<?php else: ?>
<span class="badge badge-rejected">Rejected</span>
<?php endif; ?>
</td>
<td>
<?php if ($row['status'] === 'Pending'): ?>
<a href="?action=approve&id=<?= $row['company_id'] ?>" 
   class="btn btn-success action-btn"
   onclick="return confirm('Approve this company?')">
Approve
</a>
<a href="?action=reject&id=<?= $row['company_id'] ?>" 
   class="btn btn-danger action-btn"
   onclick="return confirm('Reject this company?')">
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
<td colspan="8" class="text-center text-muted">No companies found</td>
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
