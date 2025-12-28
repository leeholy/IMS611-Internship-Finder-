<?php
require_once "../config.php";

$message = "";

if (isset($_POST['signup'])) {

    $username  = $_POST['username'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];

    $uitm_id   = $_POST['uitm_id'];
    $full_name = $_POST['full_name'];
    $faculty   = $_POST['faculty'];
    $programme = $_POST['programme'];
    $gpa       = $_POST['gpa'];

    // Insert into users
    $conn->query("
        INSERT INTO users (username, password, role, email, phone, status, created_date)
        VALUES ('$username','$password','Student','$email','$phone','Pending',NOW())
    ");

    $user_id = $conn->insert_id;

    // Insert into students
    $conn->query("
        INSERT INTO students 
        (user_id, uitm_id, full_name, faculty, programme, gpa, status, created_date)
        VALUES
        ($user_id,'$uitm_id','$full_name','$faculty','$programme','$gpa','Pending',NOW())
    ");

    $message = "Registration successful. Await admin approval.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Signup</title>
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
    <h3>Student Registration</h3>

    <?php if($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <!-- Back Button -->
    <a href="../index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

    <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Username" required>
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" name="phone" placeholder="Phone" required>

        <div class="password-wrapper mb-2">
            <input class="form-control" name="password" id="password" type="password" placeholder="Password" required>
            <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
        </div>

        <input class="form-control mb-2" name="uitm_id" placeholder="UiTM ID" required>
        <input class="form-control mb-2" name="full_name" placeholder="Full Name" required>
        <input class="form-control mb-2" name="faculty" placeholder="Faculty" required>
        <input class="form-control mb-2" name="programme" placeholder="Programme" required>
        <input class="form-control mb-2" name="gpa" type="number" step="0.01" placeholder="GPA">

        <button name="signup" class="btn btn-primary w-100">Register</button>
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
