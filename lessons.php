<?php
require_once 'includes/config.php';

$subject_id = isset($_GET['subject']) ? (int)$_GET['subject'] : 0;
if (!$subject_id) redirect(SITE_URL . '/index.php');

$subject = $conn->query("SELECT * FROM subjects WHERE subject_id=$subject_id AND status='active'")->fetch_assoc();
if (!$subject) redirect(SITE_URL . '/index.php');

$lessons = $conn->query("SELECT * FROM lessons WHERE subject_id=$subject_id AND status='active' ORDER BY term, week_number");

$emojis = ['ENG101'=>'📝','MTH101'=>'🔢','BSC101'=>'🔬','SST101'=>'🌍','CST101'=>'💻','CIV101'=>'⚖️','CRS101'=>'✝️','IRS101'=>'☪️','BTC101'=>'🔧','PHE101'=>'🏃'];
$emoji = $emojis[$subject['subject_code']] ?? '📘';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($subject['subject_name']) ?> — JS1 LSS</title>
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
        <a href="subjects.php" class="active"><i class="fas fa-book"></i> Subjects</a>
        <a href="login.php"><i class="fas fa-user"></i> Student Login</a>
    </nav>
    <div class="header-right">
        <a href="admin/login.php" class="btn btn-warning btn-sm"><i class="fas fa-lock"></i> Admin</a>
    </div>
</header>

<div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));padding:30px 40px;color:white;">
    <a href="index.php" style="color:rgba(255,255,255,0.7);font-size:13px;"><i class="fas fa-arrow-left"></i> Back to Subjects</a>
    <h1 style="font-size:26px;font-weight:700;margin:12px 0 4px;"><?= $emoji ?> <?= htmlspecialchars($subject['subject_name']) ?></h1>
    <p style="color:rgba(255,255,255,0.75);font-size:13px;"><?= htmlspecialchars($subject['description']) ?></p>
</div>

<div style="max-width:900px;margin:36px auto;padding:0 20px;">
    <?php if ($lessons->num_rows == 0): ?>
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> No lessons available for this subject yet. Check back soon!</div>
    <?php else: ?>
    <h3 style="font-size:17px;font-weight:700;margin-bottom:20px;">Available Lessons (<?= $lessons->num_rows ?>)</h3>
    <?php
    $current_term = '';
    while ($l = $lessons->fetch_assoc()):
        if ($l['term'] != $current_term):
            if ($current_term != '') echo '</div>';
            $current_term = $l['term'];
            echo '<h4 style="font-size:14px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:1px;margin:24px 0 12px;">📅 '.$current_term.'</h4>';
            echo '<div style="display:flex;flex-direction:column;gap:12px;">';
        endif;

        $quiz_count = $conn->query("SELECT COUNT(*) as c FROM quizzes WHERE lesson_id={$l['lesson_id']}")->fetch_assoc()['c'];
    ?>
    <a href="lesson-view.php?id=<?= $l['lesson_id'] ?>" style="text-decoration:none;">
        <div style="background:white;border-radius:12px;padding:20px 24px;box-shadow:0 2px 12px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;transition:all 0.2s;" onmouseover="this.style.transform='translateX(6px)'" onmouseout="this.style.transform='none'">
            <div style="width:46px;height:46px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:20px;flex-shrink:0;">📖</div>
            <div style="flex:1;">
                <h4 style="font-size:15px;font-weight:600;color:var(--dark);margin-bottom:4px;"><?= htmlspecialchars($l['lesson_title']) ?></h4>
                <p style="font-size:12px;color:#6c757d;">Week <?= $l['week_number'] ?> &nbsp;|&nbsp; <?= $quiz_count ?> Quiz Question(s)</p>
            </div>
            <span style="color:var(--primary);font-size:20px;font-weight:700;">›</span>
        </div>
    </a>
    <?php endwhile; echo '</div>'; ?>
    <?php endif; ?>
</div>

<footer style="background:var(--primary-dark);color:rgba(255,255,255,0.7);text-align:center;padding:20px;font-size:13px;margin-top:40px;">
    <p>JS1 Learning Support System &copy; <?= date('Y') ?></p>
</footer>
</body>
</html>
