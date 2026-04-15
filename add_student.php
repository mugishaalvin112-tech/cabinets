<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'db.php';

$error = ''; $success = '';
$editing = false;
$student = [
    'student_id' => '', 'full_name' => '', 'date_of_birth' => '', 'gender' => '', 'class' => '',
    'parent_name' => '', 'parent_phone' => '', 'address' => ''
];

// If id provided, load student for editing
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM students WHERE id={$id} LIMIT 1");
    if ($res && $res->num_rows === 1) {
        $editing = true;
        $student = $res->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id  = trim($_POST['student_id']);
    $full_name   = trim($_POST['full_name']);
    $dob         = $_POST['date_of_birth'];
    $gender      = $_POST['gender'];
    $class       = $_POST['class'];
    $parent_name = trim($_POST['parent_name']);
    $parent_phone= trim($_POST['parent_phone']);
    $address     = trim($_POST['address']);

    if (empty($student_id) || empty($full_name) || empty($gender) || empty($class)) {
        $error = "Please fill in all required fields.";
    } else {
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            // Update existing
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("UPDATE students SET student_id=?, full_name=?, date_of_birth=?, gender=?, class=?, parent_name=?, parent_phone=?, address=? WHERE id=?");
            $stmt->bind_param("ssssssssi", $student_id, $full_name, $dob, $gender, $class, $parent_name, $parent_phone, $address, $id);
            if ($stmt->execute()) {
                header("Location: students.php?msg=updated"); exit;
            } else {
                $error = "Failed to update student.";
            }
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, date_of_birth, gender, class, parent_name, parent_phone, address) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param("ssssssss", $student_id, $full_name, $dob, $gender, $class, $parent_name, $parent_phone, $address);
            if ($stmt->execute()) {
                $success = "Student '{$full_name}' has been added successfully!";
                // refresh loaded values to clear form
                $student = ['student_id'=>'','full_name'=>'','date_of_birth'=>'','gender'=>'','class'=>'','parent_name'=>'','parent_phone'=>'','address'=>''];
            } else {
                $error = "Failed to add student. Student ID may already exist.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student — Baby's Primary School</title>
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
            <li><a href="students.php"><span class="icon">👨‍🎓</span> All Students</a></li>
            <li><a href="add_student.php" class="active"><span class="icon">➕</span> Add Student</a></li>
            <li><a href="register_student.php"><span class="icon">📋</span> Register Student</a></li>
            <li style="margin-top:2rem;" class="logout-link"><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <div class="page-header">
            <h1><?= $editing ? 'Edit Student' : 'Add New Student' ?></h1>
            <p><?= $editing ? 'Update the student details below.' : 'Fill in the form below to add a new student to the database.' ?></p>
        </div>

        <?php if ($error): ?><div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div><?php endif; ?>

        <div class="card" style="background:rgba(0,0,0,0.4); border:1px solid rgba(255,255,255,0.12); max-width:750px;">
            <form method="POST" action="<?= $editing ? ('add_student.php?id=' . intval($student['id'])) : 'add_student.php' ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label>Student ID *</label>
                        <input type="text" name="student_id" placeholder="e.g. BPS-2025-001" required value="<?= htmlspecialchars($student['student_id']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" placeholder="Student's full name" required value="<?= htmlspecialchars($student['full_name']) ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?= htmlspecialchars($student['date_of_birth']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">-- Select Gender --</option>
                            <option value="Male" <?= ($student['gender']==='Male') ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($student['gender']==='Female') ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Class / Grade *</label>
                    <select name="class" required>
                        <option value="">-- Select Class --</option>
                        <?php foreach(['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6'] as $cls): ?>
                        <option value="<?= $cls ?>" <?= ($student['class']===$cls) ? 'selected' : '' ?>><?= $cls ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Parent / Guardian Name</label>
                        <input type="text" name="parent_name" placeholder="Parent full name" value="<?= htmlspecialchars($student['parent_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Parent Phone</label>
                        <input type="text" name="parent_phone" placeholder="+250 7XX XXX XXX" value="<?= htmlspecialchars($student['parent_phone']) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Home Address</label>
                    <textarea name="address" placeholder="Student's residential address"><?= htmlspecialchars($student['address']) ?></textarea>
                </div>
                <div style="display:flex; gap:1rem; margin-top:0.5rem;">
                    <button type="submit" class="btn btn-green"><?= $editing ? '✏️ Update Student' : '✅ Save Student' ?></button>
                    <a href="dashboard.php" class="btn btn-outline">← Cancel</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
