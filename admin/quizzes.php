<?php
require_once '../includes/config.php';
requireAdmin();
$page_title = "Manage Quiz Questions";
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $lid = (int)$_POST['lesson_id'];
    $q = sanitize($_POST['question']);
    $a = sanitize($_POST['option_a']); $b = sanitize($_POST['option_b']);
    $c = sanitize($_POST['option_c']); $d = sanitize($_POST['option_d']);
    $ans = sanitize($_POST['correct_answer']);
    $exp = sanitize($_POST['explanation']);
    if ($_POST['action'] == 'add') {
        $conn->query("INSERT INTO quizzes (lesson_id,question,option_a,option_b,option_c,option_d,correct_answer,explanation) VALUES ($lid,'$q','$a','$b','$c','$d','$ans','$exp')");
        $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Quiz question added!</div>';
    } elseif ($_POST['action'] == 'edit') {
        $qid = (int)$_POST['quiz_id'];
        $conn->query("UPDATE quizzes SET lesson_id=$lid,question='$q',option_a='$a',option_b='$b',option_c='$c',option_d='$d',correct_answer='$ans',explanation='$exp' WHERE quiz_id=$qid");
        $msg = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Question updated!</div>';
    } elseif ($_POST['action'] == 'delete') {
        $qid = (int)$_POST['quiz_id'];
        $conn->query("DELETE FROM quizzes WHERE quiz_id=$qid");
        $msg = '<div class="alert alert-warning">Question deleted.</div>';
    }
}

$edit_q = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $edit_q = $conn->query("SELECT * FROM quizzes WHERE quiz_id=$eid")->fetch_assoc();
}

$filter_lesson = isset($_GET['lesson']) ? (int)$_GET['lesson'] : 0;
$where = $filter_lesson ? "WHERE q.lesson_id=$filter_lesson" : "";
$quizzes = $conn->query("SELECT q.*, l.lesson_title, s.subject_name FROM quizzes q JOIN lessons l ON q.lesson_id=l.lesson_id JOIN subjects s ON l.subject_id=s.subject_id $where ORDER BY s.subject_name, l.lesson_title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quizzes — JS1 LSS Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        <div class="page-content">
            <div class="page-header"><div><h2>❓ Manage Quiz Questions</h2><p>Add and manage quiz questions with explanations</p></div></div>
            <?= $msg ?>
            <div style="display:grid; grid-template-columns:1fr 420px; gap:24px; align-items:start;">
                <div class="card">
                    <div class="card-header">
                        <h5>Quiz Questions</h5>
                        <span class="badge badge-primary"><?= $quizzes->num_rows ?> Questions</span>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>#</th><th>Question</th><th>Lesson</th><th>Answer</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php $i=1; while($q=$quizzes->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td style="max-width:250px;"><strong><?= htmlspecialchars(substr($q['question'],0,70)) ?>...</strong><br><small style="color:#6c757d;"><?= htmlspecialchars($q['subject_name']) ?></small></td>
                                    <td><?= htmlspecialchars(substr($q['lesson_title'],0,30)) ?>...</td>
                                    <td><span class="badge badge-success">Option <?= $q['correct_answer'] ?></span></td>
                                    <td>
                                        <a href="?edit=<?= $q['quiz_id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="quiz_id" value="<?= $q['quiz_id'] ?>">
                                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5><?= $edit_q ? '✏️ Edit Question' : '➕ Add Question' ?></h5></div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="<?= $edit_q ? 'edit' : 'add' ?>">
                            <?php if ($edit_q): ?><input type="hidden" name="quiz_id" value="<?= $edit_q['quiz_id'] ?>"><?php endif; ?>
                            <div class="form-group">
                                <label class="form-label">Lesson</label>
                                <select name="lesson_id" class="form-control" required>
                                    <option value="">-- Select Lesson --</option>
                                    <?php $ll = $conn->query("SELECT l.*, s.subject_name FROM lessons l JOIN subjects s ON l.subject_id=s.subject_id WHERE l.status='active' ORDER BY s.subject_name"); while($l=$ll->fetch_assoc()): ?>
                                    <option value="<?= $l['lesson_id'] ?>" <?= ($edit_q && $edit_q['lesson_id']==$l['lesson_id'])?'selected':'' ?>><?= htmlspecialchars($l['subject_name'].' — '.$l['lesson_title']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Question</label>
                                <textarea name="question" class="form-control" required><?= $edit_q ? htmlspecialchars($edit_q['question']) : '' ?></textarea>
                            </div>
                            <?php foreach(['a'=>'A','b'=>'B','c'=>'C','d'=>'D'] as $k=>$v): ?>
                            <div class="form-group">
                                <label class="form-label">Option <?= $v ?></label>
                                <input type="text" name="option_<?= $k ?>" class="form-control" value="<?= $edit_q ? htmlspecialchars($edit_q['option_'.$k]) : '' ?>" required>
                            </div>
                            <?php endforeach; ?>
                            <div class="form-group">
                                <label class="form-label">Correct Answer</label>
                                <select name="correct_answer" class="form-control">
                                    <?php foreach(['A','B','C','D'] as $v): ?>
                                    <option value="<?= $v ?>" <?= ($edit_q && $edit_q['correct_answer']==$v)?'selected':'' ?>>Option <?= $v ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Explanation</label>
                                <textarea name="explanation" class="form-control" placeholder="Explain why this answer is correct..."><?= $edit_q ? htmlspecialchars($edit_q['explanation']) : '' ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-save"></i> <?= $edit_q ? 'Update' : 'Add Question' ?></button>
                            <?php if ($edit_q): ?><a href="quizzes.php" class="btn btn-outline" style="width:100%;margin-top:10px;justify-content:center;">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
