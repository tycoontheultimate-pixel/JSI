<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🎓</div>
        <h4>JS1 Learning<br>Support System</h4>
        <span>Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <div class="nav-item"><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"><span class="nav-icon">📊</span> Dashboard</a></div>

        <div class="nav-section-title">Content Management</div>
        <div class="nav-item"><a href="subjects.php" class="<?= basename($_SERVER['PHP_SELF'])=='subjects.php'?'active':'' ?>"><span class="nav-icon">📚</span> Subjects</a></div>
        <div class="nav-item"><a href="lessons.php" class="<?= basename($_SERVER['PHP_SELF'])=='lessons.php'?'active':'' ?>"><span class="nav-icon">📖</span> Lessons</a></div>
        <div class="nav-item"><a href="quizzes.php" class="<?= basename($_SERVER['PHP_SELF'])=='quizzes.php'?'active':'' ?>"><span class="nav-icon">❓</span> Quiz Questions</a></div>

        <div class="nav-section-title">Users</div>
        <div class="nav-item"><a href="students.php" class="<?= basename($_SERVER['PHP_SELF'])=='students.php'?'active':'' ?>"><span class="nav-icon">👨‍🎓</span> Students</a></div>
        <div class="nav-item"><a href="reports.php" class="<?= basename($_SERVER['PHP_SELF'])=='reports.php'?'active':'' ?>"><span class="nav-icon">📈</span> Reports</a></div>

        <div class="nav-section-title">System</div>
        <div class="nav-item"><a href="settings.php" class="<?= basename($_SERVER['PHP_SELF'])=='settings.php'?'active':'' ?>"><span class="nav-icon">⚙️</span> Settings</a></div>
        <div class="nav-item"><a href="logout.php"><span class="nav-icon">🚪</span> Logout</a></div>
    </nav>
</div>
