<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'db.php';

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id   = trim($_POST['student_id']);
    $full_name    = trim($_POST['full_name']);
    $dob          = $_POST['date_of_birth'];
    $gender       = $_POST['gender'];
    $class        = $_POST['class'];
    $parent_name  = trim($_POST['parent_name']);
    $parent_phone = trim($_POST['parent_phone']);
    $address      = trim($_POST['address']);

    if (empty($student_id) || empty($full_name) || empty($gender) || empty($class) || empty($parent_name) || empty($parent_phone)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, date_of_birth, gender, class, parent_name, parent_phone, address) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssss", $student_id, $full_name, $dob, $gender, $class, $parent_name, $parent_phone, $address);
        if ($stmt->execute()) {
            $success = "Student '{$full_name}' has been formally registered with ID: {$student_id}.";
        } else {
            $error = "Registration failed. The Student ID may already be in use.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Student — Baby's Primary School</title>
<link rel="stylesheet" href="style.css">
<style>
.reg-form-header {
    background: linear-gradient(135deg, rgba(192,57,43,0.25), rgba(30,132,73,0.25));
    border: 1px solid rgba(244,208,63,0.3);
    border-radius: 12px;
    padding: 1.75rem 2rem;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
}
.reg-form-header .school-seal {
    width: 70px; height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--red), var(--green));
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    border: 3px solid var(--gold);
    flex-shrink: 0;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.2rem;
    color: white;
    text-align: center;
    line-height: 1.1;
}
.section-label {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.1rem;
    letter-spacing: 2px;
    color: var(--gold);
    border-bottom: 2px solid rgba(244,208,63,0.3);
    padding-bottom: 8px;
    margin-bottom: 1.25rem;
    margin-top: 1.5rem;
}
</style>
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
            <li><a href="add_student.php"><span class="icon">➕</span> Add Student</a></li>
            <li><a href="register_student.php" class="active"><span class="icon">📋</span> Register Student</a></li>
            <li style="margin-top:2rem;" class="logout-link"><a href="logout.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <div class="page-header">
            <h1>Register New Student</h1>
            <p>Complete formal student registration for Baby's Primary School.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success">✅ <?= htmlspecialchars($success) ?> <a href="students.php" style="color:var(--green-light); font-weight:700;">View all students →</a></div><?php endif; ?>

        <div class="card" style="background:rgba(0,0,0,0.45); border:1px solid rgba(255,255,255,0.12); max-width:780px;">
            <!-- Form Header -->
            <div class="reg-form-header">
                <div class="school-seal">BPS<br><span style="font-size:0.55rem;">OFFICIAL</span></div>
                <div>
                    <div style="font-family:'Bebas Neue',sans-serif; font-size:1.5rem; color:var(--gold); letter-spacing:2px;">STUDENT REGISTRATION FORM</div>
                    <div style="color:rgba(255,255,255,0.6); font-size:0.85rem;">Baby's Primary School — Academic Year <?= date('Y') ?></div>
                    <div style="color:rgba(255,255,255,0.45); font-size:0.75rem; margin-top:3px;">📞 +250 788 123 456 | info@babyprimaryschool.rw</div>
                </div>
            </div>

            <form method="POST" action="">
                <div class="section-label">📌 Student Information</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Student ID * <span style="color:rgba(255,255,255,0.4); font-size:0.7rem;">(e.g. BPS-2025-001)</span></label>
                        <input type="text" name="student_id" placeholder="BPS-<?= date('Y') ?>-001" required>
                    </div>
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" placeholder="Student's full name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth">
                    </div>
                    <div class="form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">-- Select --</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Class / Grade *</label>
                    <select name="class" required>
                        <option value="">-- Select Grade --</option>
                        <?php foreach(['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6'] as $cls): ?>
                        <option value="<?= $cls ?>"><?= $cls ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="section-label">👨‍👩‍👧 Parent / Guardian Information</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Parent / Guardian Name *</label>
                        <input type="text" name="parent_name" placeholder="Full name of parent/guardian" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="parent_phone" placeholder="+250 7XX XXX XXX" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Residential Address</label>
                    <textarea name="address" placeholder="Street, District, City..."></textarea>
                </div>

                <div style="background:rgba(244,208,63,0.08); border:1px solid rgba(244,208,63,0.3); border-radius:8px; padding:1rem 1.25rem; margin:1.5rem 0; font-size:0.82rem; color:rgba(255,255,255,0.6);">
                    ℹ️ By submitting this form, you confirm that all information provided is accurate and that you have parental/guardian consent to enroll this student at Baby's Primary School.
                </div>

                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-red">📋 Submit Registration</button>
                    <a href="students.php" class="btn btn-outline">👨‍🎓 View Students</a>
                    <a href="dashboard.php" class="btn" style="background:rgba(255,255,255,0.07); color:rgba(255,255,255,0.6);">← Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
