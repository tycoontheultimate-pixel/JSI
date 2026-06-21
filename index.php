<?php
require_once 'includes/config.php';

$subjects = $conn->query("SELECT s.*, COUNT(l.lesson_id) as lesson_count FROM subjects s LEFT JOIN lessons l ON s.subject_id=l.subject_id AND l.status='active' WHERE s.status='active' GROUP BY s.subject_id ORDER BY s.subject_name");

$subject_emojis = [
    'ENG101'=>'📝','MTH101'=>'🔢','BSC101'=>'🔬','SST101'=>'🌍',
    'CST101'=>'💻','CIV101'=>'⚖️','CRS101'=>'✝️','IRS101'=>'☪️',
    'BTC101'=>'🔧','PHE101'=>'🏃'
];

$subject_colors = [
    'ENG101'=>'#2C3E8C','MTH101'=>'#27AE60','BSC101'=>'#E74C3C',
    'SST101'=>'#F39C12','CST101'=>'#8E44AD','CIV101'=>'#1ABC9C',
    'CRS101'=>'#3498DB','IRS101'=>'#16A085','BTC101'=>'#E67E22','PHE101'=>'#2ECC71'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JS1 Learning Support System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- HEADER -->
<header class="student-header">
    <div class="brand">
        <div class="logo-box">🎓</div>
        <div>
            <h4>JS1 Learning Support System</h4>
            <span>Blackboard & Moodle Integration</span>
        </div>
    </div>
    <nav>
        <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="subjects.php"><i class="fas fa-book"></i> Subjects</a>
        <a href="login.php"><i class="fas fa-user"></i> Student Login</a>
        <a href="student-register.php"><i class="fas fa-user-plus"></i> Register</a>
    </nav>
    <div class="header-right">
        <a href="admin/login.php" class="btn btn-warning btn-sm"><i class="fas fa-lock"></i> Admin</a>
    </div>
</header>

<!-- HERO -->
<div class="student-hero">
    <h1>Welcome to JS1 Learning Support System 🎓</h1>
    <p>Your curriculum-aligned digital learning companion — study at your own pace, test yourself, and track your progress.</p>
    <div class="hero-stats">
        <div class="hero-stat">
            <strong><?= $conn->query("SELECT COUNT(*) as c FROM subjects WHERE status='active'")->fetch_assoc()['c'] ?></strong>
            <span>Subjects</span>
        </div>
        <div class="hero-stat">
            <strong><?= $conn->query("SELECT COUNT(*) as c FROM lessons WHERE status='active'")->fetch_assoc()['c'] ?></strong>
            <span>Lessons</span>
        </div>
        <div class="hero-stat">
            <strong><?= $conn->query("SELECT COUNT(*) as c FROM quizzes")->fetch_assoc()['c'] ?></strong>
            <span>Quiz Questions</span>
        </div>
        <div class="hero-stat">
            <strong><?= $conn->query("SELECT COUNT(*) as c FROM students WHERE status='active'")->fetch_assoc()['c'] ?></strong>
            <span>Students</span>
        </div>
    </div>
</div>

<!-- SUBJECTS -->
<div class="student-body">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h2 style="font-size:20px; font-weight:700;">📚 Browse Subjects</h2>
            <p style="color:#6c757d; font-size:13px; margin-top:3px;">Select any subject to start learning</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Student Login</a>
            <a href="student-register.php" class="btn btn-outline"><i class="fas fa-user-plus"></i> Register Now</a>
        </div>
    </div>

    <div class="subjects-grid">
        <?php while($s = $subjects->fetch_assoc()):
            $code = $s['subject_code'];
            $emoji = $subject_emojis[$code] ?? '📘';
            $color = $subject_colors[$code] ?? '#2C3E8C';
        ?>
        <a href="lessons.php?subject=<?= $s['subject_id'] ?>" style="text-decoration:none;">
            <div class="subject-card">
                <div class="subject-card-top" style="background:linear-gradient(135deg, <?= $color ?>18, <?= $color ?>08);">
                    <span class="subject-emoji"><?= $emoji ?></span>
                    <h4><?= htmlspecialchars($s['subject_name']) ?></h4>
                    <p><?= $s['subject_code'] ?></p>
                </div>
                <div class="subject-card-bottom">
                    <span><?= $s['lesson_count'] ?> Lesson(s) available</span>
                    <span class="arrow">→</span>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>

    <!-- HOW IT WORKS -->
    <div style="margin-top:50px; text-align:center;">
        <h2 style="font-size:20px; font-weight:700; margin-bottom:30px;">How It Works</h2>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:24px; max-width:800px; margin:0 auto;">
            <?php
            $steps = [
                ['icon'=>'📚','title'=>'1. Choose a Subject','desc'=>'Browse all JS1 secondary school subjects aligned with the NERDC curriculum'],
                ['icon'=>'📖','title'=>'2. Study the Lesson','desc'=>'Read through the curriculum-aligned lesson content at your own pace'],
                ['icon'=>'✅','title'=>'3. Take the Quiz','desc'=>'Test your understanding with interactive questions and get instant feedback'],
            ];
            foreach($steps as $step): ?>
            <div style="background:white;padding:28px 20px;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.07);">
                <div style="font-size:40px;margin-bottom:12px;"><?= $step['icon'] ?></div>
                <h4 style="font-size:15px;font-weight:700;margin-bottom:8px;"><?= $step['title'] ?></h4>
                <p style="font-size:13px;color:#6c757d;line-height:1.6;"><?= $step['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer style="background:var(--primary-dark);color:rgba(255,255,255,0.7);text-align:center;padding:24px;font-size:13px;margin-top:50px;">
    <p>JS1 Learning Support System &copy; <?= date('Y') ?> — Built with PHP, MySQL & XAMPP | Blackboard & Moodle Integration</p>
</footer>
</body>
</html>
