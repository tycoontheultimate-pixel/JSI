<?php
require_once '../includes/config.php';
requireAdmin();
$page_title = "Manage Subjects";
$msg = '';

// Handle Add
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $name = sanitize($_POST['subject_name']);
        $code = sanitize($_POST['subject_code']);
        $desc = sanitize($_POST['description']);
        $check = $conn->query("SELECT subject_id FROM subjects WHERE subject_code='$code'");
        if ($check->num_rows > 0) {
            $msg = '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Subject code already exists.</div>';
        } else {
            $conn->query("INSERT INTO subjects (subject_name, subject_code, description) VALUES ('$name','$code','$desc')");
            $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Subject added successfully!</div>';
        }
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['subject_id'];
        $name = sanitize($_POST['subject_name']);
        $code = sanitize($_POST['subject_code']);
        $desc = sanitize($_POST['description']);
        $status = sanitize($_POST['status']);
        $conn->query("UPDATE subjects SET subject_name='$name', subject_code='$code', description='$desc', status='$status' WHERE subject_id=$id");
        $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Subject updated successfully!</div>';
    } elseif ($_POST['action'] == 'delete') {
        $id = (int)$_POST['subject_id'];
        $conn->query("UPDATE subjects SET status='inactive' WHERE subject_id=$id");
        $msg = '<div class="alert alert-warning"><i class="fas fa-info-circle"></i> Subject deactivated.</div>';
    }
}

// Edit mode
$edit_subject = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM subjects WHERE subject_id=$eid");
    $edit_subject = $res->fetch_assoc();
}

$subjects = $conn->query("SELECT s.*, COUNT(l.lesson_id) as lesson_count FROM subjects s LEFT JOIN lessons l ON s.subject_id=l.subject_id GROUP BY s.subject_id ORDER BY s.subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subjects — JS1 LSS Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        <div class="page-content">
            <div class="page-header">
                <div>
                    <h2>📚 Manage Subjects</h2>
                    <p>Add, edit, or deactivate JS1 secondary school subjects</p>
                </div>
            </div>

            <?= $msg ?>

            <div style="display:grid; grid-template-columns:1fr 380px; gap:24px; align-items:start;">
                <!-- TABLE -->
                <div class="card">
                    <div class="card-header">
                        <h5>All Subjects</h5>
                        <span class="badge badge-primary"><?= $subjects->num_rows ?> Total</span>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>#</th><th>Subject Name</th><th>Code</th><th>Lessons</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php $i=1; while($s = $subjects->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><strong><?= htmlspecialchars($s['subject_name']) ?></strong></td>
                                    <td><span class="badge badge-info"><?= $s['subject_code'] ?></span></td>
                                    <td><?= $s['lesson_count'] ?> lesson(s)</td>
                                    <td><span class="badge badge-<?= $s['status']=='active'?'success':'danger' ?>"><?= ucfirst($s['status']) ?></span></td>
                                    <td>
                                        <a href="?edit=<?= $s['subject_id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Deactivate this subject?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="subject_id" value="<?= $s['subject_id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-ban"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FORM -->
                <div class="card">
                    <div class="card-header">
                        <h5><?= $edit_subject ? '✏️ Edit Subject' : '➕ Add New Subject' ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="<?= $edit_subject ? 'edit' : 'add' ?>">
                            <?php if ($edit_subject): ?>
                                <input type="hidden" name="subject_id" value="<?= $edit_subject['subject_id'] ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label class="form-label">Subject Name</label>
                                <input type="text" name="subject_name" class="form-control" placeholder="e.g. English Language" value="<?= $edit_subject ? htmlspecialchars($edit_subject['subject_name']) : '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Subject Code</label>
                                <input type="text" name="subject_code" class="form-control" placeholder="e.g. ENG101" value="<?= $edit_subject ? htmlspecialchars($edit_subject['subject_code']) : '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" placeholder="Brief description of this subject"><?= $edit_subject ? htmlspecialchars($edit_subject['description']) : '' ?></textarea>
                            </div>
                            <?php if ($edit_subject): ?>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="active" <?= $edit_subject['status']=='active'?'selected':'' ?>>Active</option>
                                    <option value="inactive" <?= $edit_subject['status']=='inactive'?'selected':'' ?>>Inactive</option>
                                </select>
                            </div>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary" style="width:100%;">
                                <i class="fas fa-save"></i> <?= $edit_subject ? 'Update Subject' : 'Add Subject' ?>
                            </button>
                            <?php if ($edit_subject): ?>
                            <a href="subjects.php" class="btn btn-outline" style="width:100%;margin-top:10px;justify-content:center;">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
