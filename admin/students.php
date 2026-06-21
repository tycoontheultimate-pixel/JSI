<?php
require_once '../includes/config.php';
requireAdmin();
$page_title = "Manage Students";
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $name = sanitize($_POST['student_name']);
    $reg = sanitize($_POST['reg_number']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['date_of_birth']);
    if ($_POST['action'] == 'add') {
        $conn->query("INSERT INTO students (student_name,reg_number,email,phone,gender,date_of_birth) VALUES ('$name','$reg','$email','$phone','$gender','$dob')");
        $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Student registered successfully!</div>';
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['student_id'];
        $status = sanitize($_POST['status']);
        $conn->query("UPDATE students SET student_name='$name',reg_number='$reg',email='$email',phone='$phone',gender='$gender',date_of_birth='$dob',status='$status' WHERE student_id=$id");
        $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Student updated!</div>';
    }
}

if (isset($_GET['approve'])) {
    $aid = (int)$_GET['approve'];
    $conn->query("UPDATE students SET status='active' WHERE student_id=$aid");
    $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Student approved successfully.</div>';
}

if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE student_id=$did");
    $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Student deleted successfully.</div>';
}

$edit_s = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $edit_s = $conn->query("SELECT * FROM students WHERE student_id=$eid")->fetch_assoc();
}

$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students — JS1 LSS Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        <div class="page-content">
            <div class="page-header"><div><h2>👨‍🎓 Manage Students</h2><p>Register and manage JS1 student accounts</p></div></div>
            <?= $msg ?>
            <div style="display:grid; grid-template-columns:1fr 380px; gap:24px; align-items:start;">
                <div class="card">
                    <div class="card-header">
                        <h5>Registered Students</h5>
                        <span class="badge badge-success"><?= $students->num_rows ?> Total</span>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>#</th><th>Name</th><th>Reg Number</th><th>Gender</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php $i=1; while($s=$students->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><strong><?= htmlspecialchars($s['student_name']) ?></strong><br><small style="color:#6c757d;"><?= $s['email'] ?></small></td>
                                    <td><?= $s['reg_number'] ?></td>
                                    <td><?= $s['gender'] ?></td>
                                    <td>
    <?php if ($s['status'] == 'active'): ?>
        <span class="badge badge-success"><?= ucfirst($s['status']) ?></span>
    <?php elseif ($s['status'] == 'pending'): ?>
        <span class="badge badge-warning"><?= ucfirst($s['status']) ?></span>
    <?php else: ?>
        <span class="badge badge-danger"><?= ucfirst($s['status']) ?></span>
    <?php endif; ?>
</td>
                                    <td>
                                        <a href="?edit=<?= $s['student_id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <?php if ($s['status'] == 'pending'): ?>
                                            <a href="?approve=<?= $s['student_id'] ?>" onclick="return confirm('Approve this student account?');" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $s['student_id'] ?>" onclick="return confirm('Delete this student?');" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5><?= $edit_s ? '✏️ Edit Student' : '➕ Register Student' ?></h5></div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?= $edit_s ? 'edit' : 'add' ?>">
                            <?php if ($edit_s): ?><input type="hidden" name="student_id" value="<?= $edit_s['student_id'] ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="student_name" class="form-control" value="<?= $edit_s ? htmlspecialchars($edit_s['student_name']) : '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Registration Number</label>
                                <input type="text" name="reg_number" class="form-control" placeholder="JS1/2024/001" value="<?= $edit_s ? htmlspecialchars($edit_s['reg_number']) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $edit_s ? htmlspecialchars($edit_s['email']) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= $edit_s ? htmlspecialchars($edit_s['phone']) : '' ?>">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="Male" <?= ($edit_s && $edit_s['gender']=='Male')?'selected':'' ?>>Male</option>
                                        <option value="Female" <?= ($edit_s && $edit_s['gender']=='Female')?'selected':'' ?>>Female</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control" value="<?= $edit_s ? $edit_s['date_of_birth'] : '' ?>">
                                </div>
                            </div>
                            <?php if ($edit_s): ?>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active" <?= $edit_s['status']=='active'?'selected':'' ?>>Active</option>
                                    <option value="pending" <?= $edit_s['status']=='pending'?'selected':'' ?>>Pending</option>
                                    <option value="inactive" <?= $edit_s['status']=='inactive'?'selected':'' ?>>Inactive</option>
                                </select>
                            </div>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-save"></i> <?= $edit_s ? 'Update' : 'Register Student' ?></button>
                            <?php if ($edit_s): ?><a href="students.php" class="btn btn-outline" style="width:100%;margin-top:10px;justify-content:center;">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
