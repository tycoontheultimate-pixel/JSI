<?php
require_once 'includes/config.php';
if (isStudentLoggedIn()) redirect(SITE_URL . '/student-dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['student_name']);
    $reg = sanitize($_POST['reg_number']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['date_of_birth']);
    $password = sanitize($_POST['password']);
    $confirm = sanitize($_POST['confirm_password']);

    if (!$name || !$reg || !$email || !$password || !$confirm) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->query("SELECT * FROM students WHERE reg_number='$reg' OR email='$email'");
        if ($check->num_rows > 0) {
            $error = 'A student with that registration number or email already exists.';
        } else {
            $hash = md5($password);
            $conn->query("INSERT INTO students (student_name, reg_number, email, phone, gender, date_of_birth, password, status) VALUES ('$name','$reg','$email','$phone','$gender','$dob','$hash','pending')");
            if ($conn->affected_rows > 0) {
                redirect('login.php?registered=1');
            }
            $error = 'Unable to create account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration — JS1 LSS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-box" style="max-width:520px;">
        <div class="login-logo">
            <div class="logo-circle">📝</div>
            <h2>Student Registration</h2>
            <p>Create your student account to access the dashboard and quizzes.</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="student_name" class="form-control" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Registration Number</label>
                <input type="text" name="reg_number" class="form-control" value="<?= isset($reg) ? htmlspecialchars($reg) : '' ?>" placeholder="JS1/2024/001" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control">
                        <option value="Male" <?= isset($gender) && $gender == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= isset($gender) && $gender == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="<?= isset($dob) ? htmlspecialchars($dob) : '' ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Choose a password" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-user-plus"></i> Create Account</button>
        </form>
        <div style="margin-top:18px;text-align:center;font-size:13px;color:#6c757d;">
            Already have an account? <a href="login.php">Student Login</a>
        </div>
        <div style="text-align:center;margin-top:16px;">
            <a href="index.php" style="font-size:13px;color:#2C3E8C;font-weight:600;">Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
