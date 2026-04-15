<?php
// nav.php — shared navigation bar
$current = basename($_SERVER['PHP_SELF']);
?>
<nav>
    <a href="index.php" class="nav-brand">
        <div class="logo-circle">BPS</div>
        <div class="brand-text">
            <div class="school-name">Baby's Primary School</div>
            <div class="school-tag">Alvin Management System</div>
        </div>
    </a>
    <ul class="nav-links">
        <li><a href="index.php" class="<?= $current==='index.php' ? 'active' : '' ?>">Home</a></li>
        <li><a href="about.php" class="<?= $current==='about.php' ? 'active' : '' ?>">About</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php" class="<?= $current==='dashboard.php' ? 'active' : '' ?> btn-nav-green">Dashboard</a></li>
            <li><a href="logout.php" class="btn-nav-red">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php" class="<?= $current==='login.php' ? 'active' : '' ?>">Login</a></li>
            <li><a href="register.php" class="<?= $current==='register.php' ? 'active' : '' ?> btn-nav-green">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
