<?php
require_once "../config.php";

$message = "";

if(isset($_POST['signup'])){

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email    = $_POST['email'];
    $full_name = $_POST['full_name'];
    $department = $_POST['department'];

    $conn->query("
        INSERT INTO users (username,password,role,email,status,created_date)
        VALUES ('$username','$password','Admin','$email','Active',NOW())
    ");

    $user_id = $conn->insert_id;

    $conn->query("
        INSERT INTO admins (user_id,full_name,department,created_date)
        VALUES ($user_id,'$full_name','$department',NOW())
    ");

    $message = "Admin created successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .password-wrapper {
            position: relative;
        }
        .password-wrapper .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 col-md-6">
    <h3>Admin Registration</h3>

    <!-- Back Button -->
    <a href="../index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

    <?php if($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Username" required>
        <input class="form-control mb-2" name="email" placeholder="Email" required>

        <div class="password-wrapper mb-2">
            <input class="form-control" name="password" id="password" type="password" placeholder="Password" required>
            <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
        </div>

        <input class="form-control mb-2" name="full_name" placeholder="Full Name" value="System Admin" required>
        <input class="form-control mb-2" name="department" placeholder="Department" value="Internship Unit" required>

        <button name="signup" class="btn btn-dark w-100">Register</button>
    </form>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', function () {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash-fill');
});
</script>

</body>
</html>
