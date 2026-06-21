<?php
require_once '../includes/config.php';

if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . '/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = md5(sanitize($_POST['password']));

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['fullname'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect(ADMIN_URL . '/dashboard.php');
    } else {
        $error = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — JS1 Learning Support System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <div class="logo-circle">🎓</div>
            <h2>JS1 Learning Support System</h2>
            <p>Administrator Portal — Sign in to continue</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-user field-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Enter admin username" value="admin" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-lock field-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> &nbsp; Sign In to Dashboard
            </button>
        </form>

        <div style="margin-top:24px; text-align:center; padding:14px; background:#f8f9fc; border-radius:10px;">
            <p style="font-size:12px; color:#6c757d; font-weight:600; margin-bottom:6px;">DEFAULT CREDENTIALS</p>
            <p style="font-size:13px; color:#2d3436;">Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>admin123</strong></p>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <a href="../index.php" style="font-size:13px; color:#2C3E8C; font-weight:600;">
                <i class="fas fa-arrow-left"></i> Back to Student Portal
            </a>
        </div>
    </div>
</div>
</body>
</html>
