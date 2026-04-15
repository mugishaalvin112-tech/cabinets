<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'db.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: students.php?msg=deleted");
    exit;
}

$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Students — Baby's Primary School</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'], 0, 2)) ?></div>
            <h4><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
            <span>● Online — Admin Staff</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="students.php" class="active"><span class="icon">👨‍🎓</span> All Students</a></li>
            <li><a href="add_student.php"><span class="icon">➕</span> Add Student</a></li>
            <li><a href="register_student.php"><span class="icon">📋</span> Register Student</a></li>
            <li style="margin-top:2rem;" class="logout-link"><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <div class="page-header" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1>All Students</h1>
                <p>Complete list of registered students at Baby's Primary School.</p>
            </div>
            <div style="display:flex; gap:1rem;">
                <a href="add_student.php" class="btn btn-red">➕ Add Student</a>
                <a href="register_student.php" class="btn btn-green">📋 Register New</a>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg']==='deleted'): ?>
        <div class="alert alert-error">🗑️ Student record has been deleted.</div>
        <?php endif; ?>

        <div class="card" style="background:rgba(0,0,0,0.4); border:1px solid rgba(255,255,255,0.1); padding:0; overflow:hidden; border-radius:16px;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Class</th>
                            <th>Gender</th>
                            <th>Parent</th>
                            <th>Phone</th>
                            <th>Enrolled</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students && $students->num_rows > 0):
                            $i = 1;
                            while ($s = $students->fetch_assoc()): ?>
                        <tr>
                            <td style="color:rgba(255,255,255,0.4);"><?= $i++ ?></td>
                            <td><span class="badge badge-green"><?= htmlspecialchars($s['student_id']) ?></span></td>
                            <td style="font-weight:700;"><?= htmlspecialchars($s['full_name']) ?></td>
                            <td><?= htmlspecialchars($s['class']) ?></td>
                            <td><span class="badge <?= $s['gender']==='Male' ? 'badge-green' : 'badge-red' ?>"><?= $s['gender'] ?></span></td>
                            <td><?= htmlspecialchars($s['parent_name']) ?></td>
                            <td><?= htmlspecialchars($s['parent_phone']) ?></td>
                            <td><?= date('M j, Y', strtotime($s['enrolled_date'])) ?></td>
                            <td>
                                          <a href="add_student.php?id=<?= $s['id'] ?>" 
                                              style="color:var(--gold); margin-right:0.6rem; font-size:0.8rem; text-decoration:none; font-weight:700;">✏️ Edit</a>
                                          <a href="students.php?delete=<?= $s['id'] ?>" 
                                              onclick="return confirm('Delete this student record? This cannot be undone.')"
                                              style="color:#ff6b6b; font-size:0.8rem; text-decoration:none; font-weight:700;">🗑 Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr><td colspan="9" style="text-align:center; padding:3rem; color:rgba(255,255,255,0.4);">
                            No students registered yet. <a href="add_student.php" style="color:var(--gold);">Add the first student →</a>
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
