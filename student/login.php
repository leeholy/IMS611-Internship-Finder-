<?php
session_start();
require_once "../config.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
        SELECT user_id, password, status 
        FROM users 
        WHERE username = ? AND role = 'Student'
        LIMIT 1
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if ($user['status'] !== 'Active') {
            $error = "Student account is not active.";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Incorrect password.";
        } else {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = 'Student';

            $conn->query("UPDATE users SET last_login = NOW() WHERE user_id = {$user['user_id']}");

            header("Location: dashboard.php");
            exit;
        }
    } else {
        $error = "Student not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">
<!-- Back Button -->
<a href="../index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
<div class="card shadow">
<div class="card-body">

<h3 class="text-center mb-4">Student Login</h3>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3 position-relative">
        <label>Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
        <i class="bi bi-eye-fill position-absolute" 
           id="togglePassword" 
           style="top: 30px; right: 15px; cursor: pointer;"></i>
    </div>

    <button name="login" class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>

</div>
</div>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');

togglePassword.addEventListener('click', () => {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    togglePassword.classList.toggle('bi-eye-slash-fill');
});
</script>

</body>
</html>
