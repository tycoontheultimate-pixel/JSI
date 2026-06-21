<?php
require_once 'includes/config.php';
requireStudent();
$sid = $_SESSION['student_id'];
$student = $conn->query("SELECT * FROM students WHERE student_id=$sid")->fetch_assoc();
$attempts = $conn->query("SELECT COUNT(*) as c FROM quiz_results WHERE student_id=$sid")->fetch_assoc()['c'];
$correct = $conn->query("SELECT SUM(is_correct) as c FROM quiz_results WHERE student_id=$sid")->fetch_assoc()['c'];
$subjects_active = $conn->query("SELECT * FROM subjects WHERE status='active' ORDER BY subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>My Dashboard — JS1 LSS</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="student-header">
<div class="brand"><div class="logo-box">🎓</div><div><h4>JS1 Learning Support System</h4><span>Student Dashboard</span></div></div>
<nav><a href="index.php"><i class="fas fa-home"></i> Home</a><a href="student-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></nav>
<div class="header-right"><span style="color:rgba(255,255,255,0.8);font-size:13px;">👋 <?= htmlspecialchars($student['student_name']) ?></span>
<a href="student-logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</header>
<div class="student-hero" style="padding:30px 40px;">
<h1>Hello, <?= htmlspecialchars(explode(' ',$student['student_name'])[0]) ?>! 👋</h1>
<p>Reg: <?= $student['reg_number'] ?> &nbsp;|&nbsp; Ready to learn something new today?</p>
<div class="hero-stats">
<div class="hero-stat"><strong><?= $attempts ?></strong><span>Quiz Attempts</span></div>
<div class="hero-stat"><strong><?= $correct ?: 0 ?></strong><span>Correct Answers</span></div>
<div class="hero-stat"><strong><?= $attempts>0?round($correct/$attempts*100,1):0 ?>%</strong><span>My Score</span></div>
</div></div>
<div class="student-body">
<h3 style="font-size:17px;font-weight:700;margin-bottom:20px;">📚 Continue Learning</h3>
<div class="subjects-grid">
<?php
$emojis=['ENG101'=>'📝','MTH101'=>'🔢','BSC101'=>'🔬','SST101'=>'🌍','CST101'=>'💻','CIV101'=>'⚖️','CRS101'=>'✝️','IRS101'=>'☪️','BTC101'=>'🔧','PHE101'=>'🏃'];
while($s=$subjects_active->fetch_assoc()):
$code=$s['subject_code']; $emoji=$emojis[$code]??'📘';
$lcount=$conn->query("SELECT COUNT(*) as c FROM lessons WHERE subject_id={$s['subject_id']} AND status='active'")->fetch_assoc()['c'];
?>
<a href="lessons.php?subject=<?= $s['subject_id'] ?>" style="text-decoration:none;">
<div class="subject-card">
<div class="subject-card-top"><span class="subject-emoji"><?= $emoji ?></span>
<h4><?= htmlspecialchars($s['subject_name']) ?></h4><p><?= $s['subject_code'] ?></p></div>
<div class="subject-card-bottom"><span><?= $lcount ?> Lesson(s)</span><span class="arrow">→</span></div>
</div></a>
<?php endwhile; ?>
</div></div>
<footer style="background:var(--primary-dark);color:rgba(255,255,255,0.7);text-align:center;padding:20px;font-size:13px;margin-top:40px;">
<p>JS1 Learning Support System &copy; <?= date('Y') ?></p></footer>
</body></html>
