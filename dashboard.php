<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'db.php';

$user_name = $_SESSION['user_name'];

// Get stats
$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'] ?? 0;
$male_count = $conn->query("SELECT COUNT(*) as c FROM students WHERE gender='Male'")->fetch_assoc()['c'] ?? 0;
$female_count = $conn->query("SELECT COUNT(*) as c FROM students WHERE gender='Female'")->fetch_assoc()['c'] ?? 0;

// Get recent students
$recent = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Baby's Primary School</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<div class="dashboard-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="avatar"><?= strtoupper(substr($user_name, 0, 2)) ?></div>
            <h4><?= htmlspecialchars($user_name) ?></h4>
            <span>● Online — Admin Staff</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="students.php"><span class="icon">👨‍🎓</span> All Students</a></li>
            <li><a href="add_student.php"><span class="icon">➕</span> Add Student</a></li>
            <li><a href="register_student.php"><span class="icon">📋</span> Register Student</a></li>
            <li style="margin-top:2rem;" class="logout-link"><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <!-- WELCOME BANNER -->
        <div class="welcome-banner">
            <div class="welcome-icon">🎉</div>
            <div>
                <h2>Welcome back, <?= htmlspecialchars(explode(' ', $user_name)[0]) ?>!</h2>
                <p>You are logged into the Baby's Primary School — Alvin Student Management System. Today is <strong><?= date('l, F j, Y') ?></strong>.</p>
            </div>
        </div>

        <div class="page-header">
            <h1>Dashboard Overview</h1>
            <p>Monitor student registrations and school data at a glance.</p>
        </div>

        <!-- STATS -->
        <div class="stats-row">
            <div class="stat-box stat-box-green">
                <div class="number"><?= $total_students ?></div>
                <div class="label">Total Students</div>
            </div>
            <div class="stat-box stat-box-red">
                <div class="number"><?= $male_count ?></div>
                <div class="label">Male Students</div>
            </div>
            <div class="stat-box stat-box-gold">
                <div class="number"><?= $female_count ?></div>
                <div class="label">Female Students</div>
            </div>
            <div class="stat-box stat-box-green">
                <div class="number">6</div>
                <div class="label">Classes</div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div style="display:flex; gap:1rem; margin-bottom:2.5rem; flex-wrap:wrap;">
            <a href="add_student.php" class="btn btn-red">➕ Add New Student</a>
            <a href="register_student.php" class="btn btn-green">📋 Register Student</a>
            <a href="students.php" class="btn btn-outline">👨‍🎓 View All Students</a>
            <a href="logout.php" class="btn" style="background:rgba(192,57,43,0.3); border:2px solid var(--red); color:#ff8a80;">🚪 Logout</a>
        </div>

        <!-- RECENT STUDENTS TABLE -->
        <div class="card" style="border:none; background:rgba(255,255,255,0.04); border-radius:16px; padding:0; overflow:hidden;">
            <div style="padding:1.5rem 2rem; border-bottom:1px solid rgba(255,255,255,0.1); display:flex; justify-content:space-between; align-items:center;">
                <h3 style="font-family:'Bebas Neue',sans-serif; font-size:1.4rem; letter-spacing:2px; color:var(--gold);">Recent Students</h3>
                <a href="students.php" style="color:var(--green-light); font-size:0.85rem; text-decoration:none; font-weight:700;">View All →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Class</th>
                            <th>Gender</th>
                            <th>Parent Phone</th>
                            <th>Enrolled</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recent && $recent->num_rows > 0): ?>
                            <?php while ($s = $recent->fetch_assoc()): ?>
                            <tr>
                                <td><span class="badge badge-green"><?= htmlspecialchars($s['student_id']) ?></span></td>
                                <td><?= htmlspecialchars($s['full_name']) ?></td>
                                <td><?= htmlspecialchars($s['class']) ?></td>
                                <td><span class="badge <?= $s['gender']==='Male' ? 'badge-green' : 'badge-red' ?>"><?= $s['gender'] ?></span></td>
                                <td><?= htmlspecialchars($s['parent_phone']) ?></td>
                                <td><?= date('M j, Y', strtotime($s['enrolled_date'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:3rem; color:rgba(255,255,255,0.4);">No students registered yet. <a href="add_student.php" style="color:var(--gold);">Add one now →</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
