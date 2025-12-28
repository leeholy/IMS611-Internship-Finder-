<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Company') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ==========================
   FETCH COMPANY
========================== */
$company = $conn->query("
    SELECT company_id, company_name 
    FROM companys 
    WHERE user_id = $user_id
")->fetch_assoc();

$company_id = $company['company_id'];

/* ==========================
   APPROVE / REJECT ACTION
========================== */
if (isset($_GET['action'], $_GET['app_id'], $_GET['student_id'])) {

    $app_id = (int)$_GET['app_id'];
    $student_id = (int)$_GET['student_id'];
    $action = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';

    $conn->query("
        UPDATE applications 
        SET status='$action'
        WHERE application_id=$app_id
    ");

    if ($action === 'Approved') {
        $conn->query("
            UPDATE students 
            SET status='Internship Placed'
            WHERE student_id=$student_id
        ");
    }
}

/* ==========================
   FETCH APPLICATIONS
========================== */
$applications = $conn->query("
    SELECT 
        a.application_id,
        a.status AS application_status,
        a.submitted_date,
        s.student_id,
        s.full_name,
        s.uitm_id,
        s.programme,
        s.resume,
        u.email,
        u.phone,
        i.title
    FROM applications a
    JOIN internships i ON a.internship_id = i.internship_id
    JOIN students s ON a.student_id = s.student_id
    JOIN users u ON s.user_id = u.user_id
    WHERE i.company_id = $company_id
    ORDER BY a.submitted_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Company | Applications</title>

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

/* ===== TABLE ===== */
.table thead{
    background:#4b2e83;
    color:#fff;
}
.badge-pending{background:#ffc107;color:#000;}
.badge-approved{background:#198754;}
.badge-rejected{background:#dc3545;}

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
<li class="nav-item"><a class="nav-link active" href="application.php">Applications</a></li>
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

<div class="container flex-grow-1 mt-5">
<h2 class="fw-bold mb-4">Internship Applications</h2>

<div class="card">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Student</th>
<th>UiTM ID</th>
<th>Programme</th>
<th>Internship</th>
<th>Contact</th>
<th>Resume</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($applications->num_rows > 0): ?>
<?php while ($row = $applications->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= $row['uitm_id'] ?></td>
<td><?= htmlspecialchars($row['programme']) ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td>
<small>
📧 <?= htmlspecialchars($row['email']) ?><br>
📞 <?= htmlspecialchars($row['phone']) ?>
</small>
</td>
<td>
<?php if (!empty($row['resume'])): ?>
<a href="../uploads/<?= $row['resume'] ?>" class="btn btn-sm btn-uitm" target="_blank">
<i class="bi bi-file-earmark-pdf"></i> View
</a>
<?php else: ?>
<span class="text-muted small">No Resume</span>
<?php endif; ?>
</td>
<td>
<span class="badge 
<?= $row['application_status']=='Pending'?'badge-pending':'' ?>
<?= $row['application_status']=='Approved'?'badge-approved':'' ?>
<?= $row['application_status']=='Rejected'?'badge-rejected':'' ?>">
<?= $row['application_status'] ?>
</span>
</td>
<td>
<?php if ($row['application_status']=='Pending'): ?>
<a href="?action=approve&app_id=<?= $row['application_id'] ?>&student_id=<?= $row['student_id'] ?>"
   class="btn btn-sm btn-success"
   onclick="return confirm('Approve this student?')">
Approve
</a>

<a href="?action=reject&app_id=<?= $row['application_id'] ?>&student_id=<?= $row['student_id'] ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Reject this student?')">
Reject
</a>
<?php else: ?>
<span class="text-muted small">Completed</span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="8" class="text-center text-muted">No applications received.</td>
</tr>
<?php endif; ?>

</tbody>
</table>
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
</body>
</html>
