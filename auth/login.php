<?php
session_start();
require_once "../config.php";

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("
        SELECT user_id, username, password, role, status 
        FROM users 
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if ($user['status'] !== 'Active') {
            $error = "Account is not active.";
        } 
        elseif (!password_verify($password, $user['password'])) {
            $error = "Invalid password.";
        } 
        else {
            // Save session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    = $user['role'];

            // Update last login
            $conn->query("
                UPDATE users 
                SET last_login = NOW() 
                WHERE user_id = {$user['user_id']}
            ");

            // Role-based redirect
            switch ($user['role']) {
                case 'Student':
                    header("Location: ../student/dashboard.php");
                    break;

                case 'Company':
                    header("Location: ../company/dashboard.php");
                    break;

                case 'Admin':
                    header("Location: ../admin/dashboard.php");
                    break;
            }
            exit;
        }

    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Internship Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">
<div class="card-body">

<h3 class="text-center mb-4">System Login</h3>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button name="login" class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
