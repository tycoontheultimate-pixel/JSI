<?php
require_once 'includes/config.php';
$lesson_id = isset($_GET['lesson']) ? (int)$_GET['lesson'] : 0;
if (!$lesson_id) redirect(SITE_URL.'/index.php');

$lesson = $conn->query("SELECT l.*, s.subject_name, s.subject_id FROM lessons l JOIN subjects s ON l.subject_id=s.subject_id WHERE l.lesson_id=$lesson_id")->fetch_assoc();
if (!$lesson) redirect(SITE_URL.'/index.php');

$quizzes = $conn->query("SELECT * FROM quizzes WHERE lesson_id=$lesson_id ORDER BY quiz_id");
$questions = [];
while ($q = $quizzes->fetch_assoc()) $questions[] = $q;
$total = count($questions);
if ($total == 0) redirect(SITE_URL.'/lesson-view.php?id='.$lesson_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz — <?= htmlspecialchars($lesson['lesson_title']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background:#f0f4ff;">
<header class="student-header">
    <div class="brand">
        <div class="logo-box">🎓</div>
        <div>
            <h4>JS1 Learning Support System</h4>
            <span>Quiz Time!</span>
        </div>
    </div>
    <nav>
        <a href="lesson-view.php?id=<?= $lesson_id ?>"><i class="fas fa-arrow-left"></i> Back to Lesson</a>
    </nav>
</header>

<div class="quiz-container">
    <!-- Quiz header -->
    <div class="quiz-header-bar">
        <h3>📝 <?= htmlspecialchars($lesson['lesson_title']) ?></h3>
        <p><?= htmlspecialchars($lesson['subject_name']) ?> &nbsp;|&nbsp; <?= $total ?> Questions</p>
        <div class="quiz-progress-bar">
            <div class="quiz-progress-fill" id="progressFill" style="width:0%"></div>
        </div>
    </div>

    <!-- Questions container -->
    <div class="quiz-body" id="quizBody">
        <?php foreach ($questions as $idx => $q): ?>
        <div class="quiz-question" id="question-<?= $idx ?>" style="display:<?= $idx==0?'block':'none' ?>">
            <div class="question-number">Question <?= $idx+1 ?> of <?= $total ?></div>
            <div class="question-text"><?= htmlspecialchars($q['question']) ?></div>

            <div class="options-list">
                <?php
                $opts = ['A'=>$q['option_a'],'B'=>$q['option_b'],'C'=>$q['option_c'],'D'=>$q['option_d']];
                foreach ($opts as $letter => $text):
                ?>
                <div class="option-item" onclick="selectAnswer(<?= $idx ?>, '<?= $letter ?>', '<?= $q['correct_answer'] ?>', this)" data-letter="<?= $letter ?>">
                    <div class="option-letter"><?= $letter ?></div>
                    <div class="option-text"><?= htmlspecialchars($text) ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="explanation-box" id="exp-<?= $idx ?>">
                <strong>💡 Explanation:</strong> <?= htmlspecialchars($q['explanation']) ?>
            </div>

            <div style="margin-top:24px; display:flex; justify-content:<?= $idx==0?'flex-end':'space-between' ?>;">
                <?php if ($idx > 0): ?>
                <button class="btn btn-outline" onclick="goTo(<?= $idx-1 ?>)"><i class="fas fa-arrow-left"></i> Previous</button>
                <?php endif; ?>
                <?php if ($idx < $total-1): ?>
                <button class="btn btn-primary" id="nextBtn-<?= $idx ?>" onclick="goTo(<?= $idx+1 ?>)" disabled>Next Question <i class="fas fa-arrow-right"></i></button>
                <?php else: ?>
                <button class="btn btn-success" id="nextBtn-<?= $idx ?>" onclick="showResults()" disabled><i class="fas fa-check-circle"></i> See My Results</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- RESULTS PANEL -->
        <div id="resultsPanel" style="display:none;text-align:center;">
            <div class="score-circle" id="scoreCircle">
                <span class="score-num" id="scoreNum">0</span>
                <span class="score-total">/ <?= $total ?></span>
            </div>
            <h3 id="scoreTitle">Well done!</h3>
            <p id="scoreMsg"></p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:10px;">
                <a href="quiz.php?lesson=<?= $lesson_id ?>" class="btn btn-primary"><i class="fas fa-redo"></i> Try Again</a>
                <a href="lesson-view.php?id=<?= $lesson_id ?>" class="btn btn-outline"><i class="fas fa-book"></i> Review Lesson</a>
                <a href="lessons.php?subject=<?= $lesson['subject_id'] ?>" class="btn btn-success"><i class="fas fa-list"></i> More Lessons</a>
            </div>
        </div>
    </div>
</div>

<script>
var answers = {};
var correct = 0;
var total = <?= $total ?>;

function selectAnswer(idx, letter, correctLetter, el) {
    if (answers[idx] !== undefined) return; // already answered
    answers[idx] = letter;

    // Mark all options
    var options = el.parentElement.querySelectorAll('.option-item');
    options.forEach(function(opt) {
        var l = opt.getAttribute('data-letter');
        if (l === correctLetter) opt.classList.add('correct');
        else if (l === letter && letter !== correctLetter) opt.classList.add('wrong');
    });

    // Show explanation
    document.getElementById('exp-' + idx).style.display = 'block';

    // Enable next button
    document.getElementById('nextBtn-' + idx).removeAttribute('disabled');

    if (letter === correctLetter) correct++;

    // Update progress
    var progress = (Object.keys(answers).length / total) * 100;
    document.getElementById('progressFill').style.width = progress + '%';
}

function goTo(idx) {
    document.querySelectorAll('.quiz-question').forEach(function(q) { q.style.display = 'none'; });
    document.getElementById('question-' + idx).style.display = 'block';
    window.scrollTo({top: 0, behavior: 'smooth'});
}

function showResults() {
    document.querySelectorAll('.quiz-question').forEach(function(q) { q.style.display = 'none'; });
    document.getElementById('resultsPanel').style.display = 'block';

    var pct = Math.round(correct / total * 100);
    document.getElementById('scoreNum').textContent = correct;
    var circle = document.getElementById('scoreCircle');
    var title = document.getElementById('scoreTitle');
    var msg = document.getElementById('scoreMsg');

    if (pct >= 80) {
        circle.className = 'score-circle excellent';
        title.textContent = '🏆 Excellent Work!';
        msg.textContent = 'Outstanding! You scored ' + pct + '%. You have a strong understanding of this topic!';
    } else if (pct >= 60) {
        circle.className = 'score-circle good';
        title.textContent = '👍 Good Job!';
        msg.textContent = 'Well done! You scored ' + pct + '%. Review the questions you missed and try again.';
    } else if (pct >= 40) {
        circle.className = 'score-circle fair';
        title.textContent = '📖 Keep Studying!';
        msg.textContent = 'You scored ' + pct + '%. Go back and re-read the lesson, then try the quiz again.';
    } else {
        circle.className = 'score-circle poor';
        title.textContent = '💪 Don\'t Give Up!';
        msg.textContent = 'You scored ' + pct + '%. Take your time to re-read the lesson carefully before trying again.';
    }
    window.scrollTo({top: 0, behavior: 'smooth'});
}
</script>

<footer style="background:var(--primary-dark);color:rgba(255,255,255,0.7);text-align:center;padding:20px;font-size:13px;margin-top:30px;">
    <p>JS1 Learning Support System &copy; <?= date('Y') ?></p>
</footer>
</body>
</html>
