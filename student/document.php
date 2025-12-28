<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$documents = $documents ?? [];

/* Fetch student info for navbar */
$student = $conn->query(
    "SELECT full_name FROM students WHERE user_id=$user_id"
)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Documents | Internship Finder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    min-height: 100vh;
    padding-top: 80px;
}

/* ===== DARK MODE ===== */
body.dark-mode {
    background: #121212;
    color: #e0e0e0;
}

/* ===== NAVBAR DARK FIX ===== */
body.dark-mode .navbar {
    background: #1f1f1f !important;
}
body.dark-mode .nav-link,
body.dark-mode .navbar-brand,
body.dark-mode .dropdown-toggle {
    color: #e0e0e0 !important;
}
body.dark-mode .dropdown-menu {
    background: #1f1f1f;
}
body.dark-mode .dropdown-item {
    color: #e0e0e0;
}
body.dark-mode .dropdown-item:hover {
    background: #333;
}

/* ===== GLASS CARD ===== */
.glass-card {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    border-radius: 18px;
    transition: 0.4s;
}

/* ===== DOCUMENT CARD ===== */
.doc-card {
    height: 100%;
    border-radius: 18px;
    transition: 0.4s;
    cursor: pointer;
}
.doc-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 35px rgba(0,0,0,0.25);
}

/* ===== PREVIEW ===== */
.doc-preview {
    height: 170px;
    border-radius: 12px;
    background: linear-gradient(135deg, #f8f9fc, #e3e6f0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
}

/* ===== BADGE ANIMATION ===== */
.badge-animate {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(28,200,138,.5); }
    70% { box-shadow: 0 0 0 10px rgba(28,200,138,0); }
    100% { box-shadow: 0 0 0 0 rgba(28,200,138,0); }
}

/* ===== UPLOAD CARD ===== */
.upload-card {
    border: 2px dashed #4e73df;
}
.upload-card:hover {
    background: #f8f9fc;
}

/* ===== PROFILE PIC ===== */
.profile-pic {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
}
</style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
<div class="container-fluid">

<a class="navbar-brand fw-bold" href="dashboard.php">UiTM</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="application.php">Application</a></li>
<li class="nav-item"><a class="nav-link active fw-semibold" href="document.php">Document</a></li>
<li class="nav-item"><a class="nav-link" href="internship.php">My Internship</a></li>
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

<!-- ===== CONTENT ===== -->
<div class="container py-5">

<h2 class="fw-bold text-white mb-4">
<i class="bi bi-folder2-open"></i> My Important Documents
</h2>

<!-- ===== UPLOAD ===== -->
<div class="card glass-card upload-card mb-5">
<div class="card-body">
<form action="upload_document.php" method="POST" enctype="multipart/form-data">
<div class="row g-3 align-items-end">

<div class="col-md-4">
<label class="fw-semibold">Document File</label>
<input type="file" name="document_file" class="form-control" accept=".pdf,image/*" required>
</div>

<div class="col-md-3">
<label class="fw-semibold">Document Name</label>
<input type="text" name="document_name" class="form-control" required>
</div>

<div class="col-md-3">
<label class="fw-semibold">Description</label>
<input type="text" name="description" class="form-control">
</div>

<div class="col-md-2">
<label class="fw-semibold">Visibility</label>
<select name="visibility" class="form-select">
<option value="private">Private</option>
<option value="public">Public</option>
</select>
</div>

<div class="col-12">
<button class="btn btn-primary w-100">
<i class="bi bi-cloud-arrow-up"></i> Upload Document
</button>
</div>

</div>
</form>
</div>
</div>

<!-- ===== DOCUMENT GRID ===== -->
<?php if (!empty($documents)): ?>
<div class="row g-4">
<?php foreach ($documents as $doc): ?>
<div class="col-md-4">
<div class="card glass-card doc-card"
     data-bs-toggle="modal"
     data-bs-target="#previewModal"
     data-file="uploads/<?= $doc['file']; ?>">

<div class="card-body d-flex flex-column">

<div class="doc-preview mb-3">
<?= str_contains($doc['file'], '.pdf')
    ? '<i class="bi bi-file-earmark-pdf text-danger"></i>'
    : '<i class="bi bi-image text-primary"></i>' ?>
</div>

<h5 class="fw-bold"><?= htmlspecialchars($doc['name']); ?></h5>

<p class="small text-muted"><?= htmlspecialchars($doc['description']); ?></p>

<span class="badge badge-animate mb-3 <?= $doc['visibility']=='public'?'bg-success':'bg-secondary'; ?>">
<?= ucfirst($doc['visibility']); ?>
</span>

<a href="edit_document.php?id=<?= $doc['id']; ?>"
   class="btn btn-outline-primary mt-auto"
   onclick="event.stopPropagation();">
<i class="bi bi-pencil-square"></i> Edit
</a>

</div>
</div>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<p class="text-white">No documents uploaded yet.</p>
<?php endif; ?>

</div>

<!-- ===== PREVIEW MODAL ===== -->
<div class="modal fade" id="previewModal" tabindex="-1">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">
<div class="modal-body p-0">
<iframe id="previewFrame" style="width:100%;height:80vh;border:none;"></iframe>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('darkToggle').addEventListener('change', () => {
    document.body.classList.toggle('dark-mode');
});

document.getElementById('previewModal').addEventListener('show.bs.modal', e => {
    document.getElementById('previewFrame').src =
        e.relatedTarget.getAttribute('data-file');
});
</script>

</body>
</html>
