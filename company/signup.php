<?php
require_once "../config.php";

$message = "";

if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    $company_name = $_POST['company_name'];
    $industry     = $_POST['industry'];
    $address      = $_POST['address'];
    $website      = $_POST['website'];
    $hr_name      = $_POST['hr_name'];
    $hr_email     = $_POST['hr_email'];

    $conn->query("
        INSERT INTO users (username,password,role,email,phone,status,created_date)
        VALUES ('$username','$password','Company','$email','$phone','Pending',NOW())
    ");

    $user_id = $conn->insert_id;

    $conn->query("
        INSERT INTO companys
        (user_id,company_name,industry,address,website,hr_contact_name,hr_email,status,created_date)
        VALUES
        ($user_id,'$company_name','$industry','$address','$website','$hr_name','$hr_email','Pending',NOW())
    ");

    $message = "Company registered. Await admin approval.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Company Signup</title>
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
<h3>Company Registration</h3>

<!-- Back Button -->
<a href="../index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

<?php if($message): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<form method="POST">
    <input class="form-control mb-2" name="username" placeholder="Username" required>
    <input class="form-control mb-2" name="email" placeholder="Email" required>
    <input class="form-control mb-2" name="phone" placeholder="Phone" required>

    <div class="password-wrapper mb-2">
        <input class="form-control" name="password" id="password" type="password" placeholder="Password" required>
        <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
    </div>

    <input class="form-control mb-2" name="company_name" placeholder="Company Name" required>
    <input class="form-control mb-2" name="industry" placeholder="Industry" required>
    <textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>
    <input class="form-control mb-2" name="website" placeholder="Website">
    <input class="form-control mb-2" name="hr_name" placeholder="HR Name">
    <input class="form-control mb-2" name="hr_email" placeholder="HR Email">

    <button name="signup" class="btn btn-success w-100">Register</button>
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
