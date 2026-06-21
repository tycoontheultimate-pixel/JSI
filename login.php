<?php
require_once 'includes/config.php';
if (isStudentLoggedIn()) redirect(SITE_URL.'/student-dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reg = sanitize($_POST['reg_number']);
    $pass = md5(sanitize($_POST['password']));
    $res = $conn->query("SELECT * FROM students WHERE (reg_number='$reg' OR email='$reg') AND password='$pass'");
    if ($res->num_rows == 1) {
        $s = $res->fetch_assoc();
        if ($s['status'] !== 'active') {
            if ($s['status'] === 'pending') {
                $error = 'Your account is pending admin approval.';
            } else {
                $error = 'Your account is inactive. Contact the administrator.';
            }
        } else {
            $_SESSION['student_id'] = $s['student_id'];
            $_SESSION['student_name'] = $s['student_name'];
            redirect(SITE_URL.'/student-dashboard.php');
        }
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Student Login — JS1 LSS</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="login-page">
<div class="login-box">
<div class="login-logo"><div class="logo-circle">🎓</div><h2>Student Portal</h2><p>Sign in to track your learning progress</p></div>
<?php if(isset($_GET['registered']) && $_GET['registered'] == '1'): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Registration submitted successfully and is pending admin approval.</div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
<form method="POST">
<div class="form-group"><label class="form-label">Registration Number or Email</label>
<div class="input-icon-wrap"><i class="fas fa-id-card field-icon"></i>
<input type="text" name="reg_number" class="form-control" placeholder="e.g. JS1/2024/001" required></div></div>
<div class="form-group"><label class="form-label">Password</label>
<div class="input-icon-wrap"><i class="fas fa-lock field-icon"></i>
<input type="password" name="password" class="form-control" placeholder="Default: student123" required></div></div>
<button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp; Sign In</button>
</form>
<div style="margin-top:18px;text-align:center;font-size:13px;color:#6c757d;">
Don't have an account? <a href="student-register.php">Register as a student</a>
</div>
<div style="margin-top:20px;text-align:center;padding:14px;background:#f8f9fc;border-radius:10px;">
<p style="font-size:12px;color:#6c757d;font-weight:600;margin-bottom:6px;">DEFAULT PASSWORD</p>
<p style="font-size:13px;color:#2d3436;">Password: <strong>student123</strong></p></div>
<div style="text-align:center;margin-top:20px;">
<a href="index.php" style="font-size:13px;color:#2C3E8C;font-weight:600;"><i class="fas fa-arrow-left"></i> Back to Home</a></div>
</div></div>
</body></html>
