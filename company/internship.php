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
    WHERE user_id=$user_id
")->fetch_assoc();

$company_id = $company['company_id'];

/* ==========================
   ADD INTERNSHIP
========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("
        INSERT INTO internships
        (company_id, title, description, location, duration, allowance, requirements, application_deadline, status, created_date, edited_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Open', NOW(), NOW())
    ");
    $stmt->bind_param(
        "issssdsd",
        $company_id,
        $_POST['title'],
        $_POST['description'],
        $_POST['location'],
        $_POST['duration'],
        $_POST['allowance'],
        $_POST['requirements'],
        $_POST['deadline']
    );
    $stmt->execute();
}

/* ==========================
   CLOSE INTERNSHIP
========================== */
if (isset($_GET['close'])) {
    $id = (int)$_GET['close'];
    $conn->query("
        UPDATE internships 
        SET status='Closed', edited_date=NOW()
        WHERE internship_id=$id AND company_id=$company_id
    ");
}

/* ==========================
   FETCH INTERNSHIPS
========================== */
$internships = $conn->query("
    SELECT *
    FROM internships
    WHERE company_id=$company_id
    ORDER BY created_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Company | Manage Internships</title>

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

/* ===== BUTTONS ===== */
.btn-uitm{
    background:#4b2e83;
    color:#fff;
}
.btn-uitm:hover{
    background:#3b236a;
    color:#fff;
}

/* ===== TABLE ===== */
.table thead{
    background:#4b2e83;
    color:#fff;
}
.badge-open{
    background:#198754;
}
.badge-closed{
    background:#dc3545;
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
<i class="bi bi-building"></i> UiTM Company
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
<li class="nav-item"><a class="nav-link active" href="internship.php">Internships</a></li>
<li class="nav-item"><a class="nav-link" href="application.php">Applications</a></li>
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

<div class="container">

<h2 class="fw-bold mb-4">Manage Internships</h2>

<!-- ===== ADD INTERNSHIP ===== -->
<div class="card mb-5">
<div class="card-body">
<h5 class="fw-bold mb-3">Post New Internship</h5>

<form method="POST" class="row g-3">
<div class="col-md-6">
<input type="text" name="title" class="form-control" placeholder="Internship Title" required>
</div>

<div class="col-md-6">
<input type="text" name="location" class="form-control" placeholder="Location" required>
</div>

<div class="col-md-4">
<input type="text" name="duration" class="form-control" placeholder="Duration (e.g. 3 Months)" required>
</div>

<div class="col-md-4">
<input type="number" step="0.01" name="allowance" class="form-control" placeholder="Allowance (RM)" required>
</div>

<div class="col-md-4">
<input type="date" name="deadline" class="form-control" required>
</div>

<div class="col-12">
<textarea name="description" class="form-control" rows="3" placeholder="Internship Description" required></textarea>
</div>

<div class="col-12">
<textarea name="requirements" class="form-control" rows="3" placeholder="Requirements" required></textarea>
</div>

<div class="col-12">
<button class="btn btn-uitm px-4">Post Internship</button>
</div>
</form>

</div>
</div>

<!-- ===== INTERNSHIP LIST ===== -->
<div class="card">
<div class="card-body">
<h5 class="fw-bold mb-3">Your Internships</h5>

<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead>
<tr>
<th>Title</th>
<th>Location</th>
<th>Allowance</th>
<th>Deadline</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if ($internships->num_rows > 0): ?>
<?php while ($row = $internships->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td>RM <?= number_format($row['allowance'],2) ?></td>
<td><?= date("d M Y", strtotime($row['application_deadline'])) ?></td>
<td>
<span class="badge <?= $row['status']=='Open'?'badge-open':'badge-closed' ?>">
<?= $row['status'] ?>
</span>
</td>
<td>
<?php if ($row['status']=='Open'): ?>
<a href="?close=<?= $row['internship_id'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('Close this internship?')">
Close
</a>
<?php else: ?>
<span class="text-muted small">Closed</span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="6" class="text-center text-muted">No internships posted yet.</td>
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
