<?php
require_once 'includes/config.php';
$lesson_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$lesson_id) redirect(SITE_URL.'/index.php');

$lesson = $conn->query("SELECT l.*, s.subject_name, s.subject_code, s.subject_id FROM lessons l JOIN subjects s ON l.subject_id=s.subject_id WHERE l.lesson_id=$lesson_id AND l.status='active'")->fetch_assoc();
if (!$lesson) redirect(SITE_URL.'/index.php');

$quiz_count = $conn->query("SELECT COUNT(*) as c FROM quizzes WHERE lesson_id=$lesson_id")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($lesson['lesson_title']) ?> — JS1 LSS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="student-header">
    <div class="brand">
        <div class="logo-box">🎓</div>
        <div>
            <h4>JS1 Learning Support System</h4>
            <span>Blackboard & Moodle Integration</span>
        </div>
    </div>
    <nav>
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="lessons.php?subject=<?= $lesson['subject_id'] ?>"><i class="fas fa-arrow-left"></i> Back to Lessons</a>
    </nav>
    <div class="header-right">
        <a href="admin/login.php" class="btn btn-warning btn-sm"><i class="fas fa-lock"></i> Admin</a>
    </div>
</header>

<div class="lesson-container">
    <div class="lesson-card">
        <div class="lesson-card-header">
            <span class="subject-tag">📚 <?= htmlspecialchars($lesson['subject_name']) ?></span>
            <h2><?= htmlspecialchars($lesson['lesson_title']) ?></h2>
            <p><?= $lesson['term'] ?> &nbsp;•&nbsp; Week <?= $lesson['week_number'] ?> &nbsp;•&nbsp; <?= $quiz_count ?> Quiz Questions</p>
        </div>

        <div class="lesson-card-body">
            <?php if ($lesson['lesson_objectives']): ?>
            <div class="lesson-objectives">
                <h5>🎯 LEARNING OBJECTIVES</h5>
                <p><?= nl2br(htmlspecialchars($lesson['lesson_objectives'])) ?></p>
            </div>
            <?php endif; ?>

            <div class="lesson-content-text">
                <?= nl2br(htmlspecialchars($lesson['lesson_content'])) ?>
            </div>
        </div>

        <div class="lesson-footer">
            <a href="lessons.php?subject=<?= $lesson['subject_id'] ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to <?= htmlspecialchars($lesson['subject_name']) ?></a>
            <?php if ($quiz_count > 0): ?>
            <a href="quiz.php?lesson=<?= $lesson_id ?>" class="btn btn-primary"><i class="fas fa-question-circle"></i> Take Quiz (<?= $quiz_count ?> Questions)</a>
            <?php else: ?>
            <span style="color:#6c757d;font-size:13px;"><i class="fas fa-info-circle"></i> No quiz available yet</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer style="background:var(--primary-dark);color:rgba(255,255,255,0.7);text-align:center;padding:20px;font-size:13px;margin-top:20px;">
    <p>JS1 Learning Support System &copy; <?= date('Y') ?></p>
</footer>
</body>
</html>
