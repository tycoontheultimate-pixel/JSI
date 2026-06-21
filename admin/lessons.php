<?php
require_once '../includes/config.php';
requireAdmin();
$page_title = "Manage Lessons";
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
        $sid = (int)$_POST['subject_id'];
        $title = sanitize($_POST['lesson_title']);
        $content = sanitize($_POST['lesson_content']);
        $term = sanitize($_POST['term']);
        $week = (int)$_POST['week_number'];
        $obj = sanitize($_POST['lesson_objectives']);
        if ($_POST['action'] == 'add') {
            $conn->query("INSERT INTO lessons (subject_id,lesson_title,lesson_content,term,week_number,lesson_objectives) VALUES ($sid,'$title','$content','$term',$week,'$obj')");
            $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Lesson added successfully!</div>';
        } else {
            $id = (int)$_POST['lesson_id'];
            $conn->query("UPDATE lessons SET subject_id=$sid, lesson_title='$title', lesson_content='$content', term='$term', week_number=$week, lesson_objectives='$obj' WHERE lesson_id=$id");
            $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Lesson updated!</div>';
        }
    } elseif ($_POST['action'] == 'delete') {
        $id = (int)$_POST['lesson_id'];
        $conn->query("UPDATE lessons SET status='inactive' WHERE lesson_id=$id");
        $msg = '<div class="alert alert-warning">Lesson deactivated.</div>';
    }
}

$edit_lesson = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM lessons WHERE lesson_id=$eid");
    $edit_lesson = $res->fetch_assoc();
}

$subjects_list = $conn->query("SELECT * FROM subjects WHERE status='active' ORDER BY subject_name");
$lessons = $conn->query("SELECT l.*, s.subject_name FROM lessons l JOIN subjects s ON l.subject_id=s.subject_id WHERE l.status='active' ORDER BY s.subject_name, l.term, l.week_number");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lessons — JS1 LSS Admin</title>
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
                <div><h2>📖 Manage Lessons</h2><p>Create and manage curriculum-aligned lesson content</p></div>
            </div>
            <?= $msg ?>
            <div style="display:grid; grid-template-columns:1fr 400px; gap:24px; align-items:start;">
                <div class="card">
                    <div class="card-header">
                        <h5>All Lessons</h5>
                        <span class="badge badge-primary"><?= $lessons->num_rows ?> Total</span>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>#</th><th>Title</th><th>Subject</th><th>Term</th><th>Week</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php $i=1; while($l=$lessons->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><strong><?= htmlspecialchars($l['lesson_title']) ?></strong></td>
                                    <td><span class="badge badge-primary"><?= htmlspecialchars($l['subject_name']) ?></span></td>
                                    <td><?= $l['term'] ?></td>
                                    <td>Week <?= $l['week_number'] ?></td>
                                    <td>
                                        <a href="?edit=<?= $l['lesson_id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <a href="quizzes.php?lesson=<?= $l['lesson_id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-question"></i></a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Deactivate?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="lesson_id" value="<?= $l['lesson_id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5><?= $edit_lesson ? '✏️ Edit Lesson' : '➕ Add New Lesson' ?></h5></div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?= $edit_lesson ? 'edit' : 'add' ?>">
                            <?php if ($edit_lesson): ?>
                                <input type="hidden" name="lesson_id" value="<?= $edit_lesson['lesson_id'] ?>">
                            <?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Subject</label>
                                <select name="subject_id" class="form-control" required>
                                    <option value="">-- Select Subject --</option>
                                    <?php
                                    $subjects_list2 = $conn->query("SELECT * FROM subjects WHERE status='active' ORDER BY subject_name");
                                    while($s=$subjects_list2->fetch_assoc()):
                                    ?>
                                    <option value="<?= $s['subject_id'] ?>" <?= ($edit_lesson && $edit_lesson['subject_id']==$s['subject_id'])?'selected':'' ?>>
                                        <?= htmlspecialchars($s['subject_name']) ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lesson Title</label>
                                <input type="text" name="lesson_title" class="form-control" placeholder="e.g. Introduction to Numbers" value="<?= $edit_lesson ? htmlspecialchars($edit_lesson['lesson_title']) : '' ?>" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Term</label>
                                    <select name="term" class="form-control">
                                        <?php foreach(['First Term','Second Term','Third Term'] as $t): ?>
                                        <option <?= ($edit_lesson && $edit_lesson['term']==$t)?'selected':'' ?>><?= $t ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Week</label>
                                    <input type="number" name="week_number" class="form-control" min="1" max="13" value="<?= $edit_lesson ? $edit_lesson['week_number'] : 1 ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Learning Objectives</label>
                                <textarea name="lesson_objectives" class="form-control" placeholder="By the end of this lesson, students should be able to..."><?= $edit_lesson ? htmlspecialchars($edit_lesson['lesson_objectives']) : '' ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lesson Content</label>
                                <textarea name="lesson_content" class="form-control" style="min-height:150px;" required><?= $edit_lesson ? htmlspecialchars($edit_lesson['lesson_content']) : '' ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;">
                                <i class="fas fa-save"></i> <?= $edit_lesson ? 'Update Lesson' : 'Add Lesson' ?>
                            </button>
                            <?php if ($edit_lesson): ?><a href="lessons.php" class="btn btn-outline" style="width:100%;margin-top:10px;justify-content:center;">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
