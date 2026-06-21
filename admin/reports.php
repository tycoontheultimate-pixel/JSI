<?php
require_once '../includes/config.php';
requireAdmin();
$page_title = "Reports";

// Top performing students
$top_students = $conn->query("
    SELECT s.student_name, s.reg_number,
    COUNT(r.result_id) as attempts,
    SUM(r.is_correct) as correct,
    ROUND(SUM(r.is_correct)/COUNT(r.result_id)*100,1) as score_pct
    FROM students s JOIN quiz_results r ON s.student_id=r.student_id
    GROUP BY s.student_id ORDER BY score_pct DESC LIMIT 10
");

// Subject performance
$subject_perf = $conn->query("
    SELECT s.subject_name, COUNT(r.result_id) as attempts,
    SUM(r.is_correct) as correct
    FROM subjects s
    JOIN lessons l ON s.subject_id=l.subject_id
    JOIN quiz_results r ON l.lesson_id=r.lesson_id
    GROUP BY s.subject_id ORDER BY attempts DESC
");

$total_attempts = $conn->query("SELECT COUNT(*) as c FROM quiz_results")->fetch_assoc()['c'];
$total_correct = $conn->query("SELECT SUM(is_correct) as c FROM quiz_results")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports — JS1 LSS Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/navbar.php'; ?>
        <div class="page-content">
            <div class="page-header"><div><h2>📈 Reports & Analytics</h2><p>Student performance and learning activity overview</p></div></div>

            <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
                <div class="stat-card"><div class="stat-icon blue">📝</div><div class="stat-info"><h3><?= $total_attempts ?></h3><p>Total Quiz Attempts</p></div></div>
                <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><h3><?= $total_correct ?: 0 ?></h3><p>Correct Answers</p></div></div>
                <div class="stat-card"><div class="stat-icon orange">📊</div><div class="stat-info"><h3><?= $total_attempts > 0 ? round($total_correct/$total_attempts*100,1) : 0 ?>%</h3><p>Overall Pass Rate</p></div></div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <div class="card">
                    <div class="card-header"><h5>🏆 Top Performing Students</h5></div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Rank</th><th>Student</th><th>Attempts</th><th>Score</th></tr></thead>
                            <tbody>
                                <?php if($top_students->num_rows > 0): $i=1; while($r=$top_students->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i == 1 ? '🥇' : ($i==2?'🥈':($i==3?'🥉':$i)) ?></td>
                                    <td><strong><?= htmlspecialchars($r['student_name']) ?></strong><br><small><?= $r['reg_number'] ?></small></td>
                                    <td><?= $r['attempts'] ?></td>
                                    <td><span class="badge badge-<?= $r['score_pct']>=70?'success':($r['score_pct']>=50?'warning':'danger') ?>"><?= $r['score_pct'] ?>%</span></td>
                                </tr>
                                <?php $i++; endwhile;
                                else: ?>
                                <tr><td colspan="4" style="text-align:center;color:#6c757d;padding:30px;">No quiz attempts yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5>📚 Subject Performance</h5></div>
                    <div class="table-responsive">
                        <table>
                            <thead><tr><th>Subject</th><th>Attempts</th><th>Correct</th><th>Rate</th></tr></thead>
                            <tbody>
                                <?php if($subject_perf->num_rows > 0): while($r=$subject_perf->fetch_assoc()): $rate=$r['attempts']>0?round($r['correct']/$r['attempts']*100,1):0; ?>
                                <tr>
                                    <td><?= htmlspecialchars($r['subject_name']) ?></td>
                                    <td><?= $r['attempts'] ?></td>
                                    <td><?= $r['correct'] ?></td>
                                    <td><span class="badge badge-<?= $rate>=70?'success':($rate>=50?'warning':'danger') ?>"><?= $rate ?>%</span></td>
                                </tr>
                                <?php endwhile;
                                else: ?>
                                <tr><td colspan="4" style="text-align:center;color:#6c757d;padding:30px;">No data yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
