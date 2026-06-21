<?php
require_once '../includes/config.php';
requireAdmin();

// Fetch stats
$total_subjects = $conn->query("SELECT COUNT(*) as c FROM subjects WHERE status='active'")->fetch_assoc()['c'];
$total_lessons = $conn->query("SELECT COUNT(*) as c FROM lessons WHERE status='active'")->fetch_assoc()['c'];
$total_students = $conn->query("SELECT COUNT(*) as c FROM students WHERE status='active'")->fetch_assoc()['c'];
$total_quizzes = $conn->query("SELECT COUNT(*) as c FROM quizzes")->fetch_assoc()['c'];
$total_attempts = $conn->query("SELECT COUNT(*) as c FROM quiz_results")->fetch_assoc()['c'];

// Recent students
$recent_students = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

// Subject lesson count
$subjects_data = $conn->query("
    SELECT s.subject_name, s.subject_code, COUNT(l.lesson_id) as lesson_count,
    s.status
    FROM subjects s
    LEFT JOIN lessons l ON s.subject_id = l.subject_id
    GROUP BY s.subject_id ORDER BY s.subject_name LIMIT 8
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — JS1 LSS Admin</title>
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
                    <h2>Dashboard Overview</h2>
                    <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_name']) ?>! Here is what is happening today.</p>
                </div>
                <div style="font-size:13px; color:#6c757d;">
                    <i class="fas fa-calendar"></i> <?= date('l, d F Y') ?>
                </div>
            </div>

            <!-- STATS CARDS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">📚</div>
                    <div class="stat-info">
                        <h3><?= $total_subjects ?></h3>
                        <p>Total Subjects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">📖</div>
                    <div class="stat-info">
                        <h3><?= $total_lessons ?></h3>
                        <p>Total Lessons</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">👨‍🎓</div>
                    <div class="stat-info">
                        <h3><?= $total_students ?></h3>
                        <p>Registered Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">❓</div>
                    <div class="stat-info">
                        <h3><?= $total_quizzes ?></h3>
                        <p>Quiz Questions</p>
                    </div>
                </div>
            </div>

            <!-- SECOND ROW -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

                <!-- SUBJECTS TABLE -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-book" style="color:var(--primary);margin-right:8px;"></i> Subjects Overview</h5>
                        <a href="subjects.php" class="btn btn-primary btn-sm">Manage</a>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr><th>Subject</th><th>Code</th><th>Lessons</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $subjects_data->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                    <td><span class="badge badge-info"><?= $row['subject_code'] ?></span></td>
                                    <td><?= $row['lesson_count'] ?></td>
                                    <td>
                                        <span class="badge badge-<?= $row['status'] == 'active' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- RECENT STUDENTS -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-users" style="color:var(--secondary);margin-right:8px;"></i> Recent Students</h5>
                        <a href="students.php" class="btn btn-success btn-sm">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr><th>Name</th><th>Reg No</th><th>Gender</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php while ($s = $recent_students->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($s['student_name']) ?></td>
                                    <td style="font-size:12px;"><?= $s['reg_number'] ?></td>
                                    <td><?= $s['gender'] ?></td>
                                    <td><span class="badge badge-success">Active</span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="card" style="margin-top:4px;">
                <div class="card-header">
                    <h5><i class="fas fa-bolt" style="color:var(--accent);margin-right:8px;"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div style="display:flex; gap:14px; flex-wrap:wrap;">
                        <a href="subjects.php?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add Subject</a>
                        <a href="lessons.php?action=add" class="btn btn-success"><i class="fas fa-plus"></i> Add Lesson</a>
                        <a href="quizzes.php?action=add" class="btn btn-warning"><i class="fas fa-plus"></i> Add Quiz Question</a>
                        <a href="students.php?action=add" class="btn btn-info"><i class="fas fa-user-plus"></i> Add Student</a>
                        <a href="reports.php" class="btn btn-outline"><i class="fas fa-chart-bar"></i> View Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
