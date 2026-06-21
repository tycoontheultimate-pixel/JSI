<div class="top-navbar">
    <h5><?= isset($page_title) ? $page_title : 'Dashboard' ?></h5>
    <div class="navbar-right">
        <div class="admin-badge">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin_name'],0,1)) ?></div>
            <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
        </div>
        <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
