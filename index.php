<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home — Baby's Primary School</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">Welcome to Our School</span>
        <h1>Baby's <span>Primary</span> School</h1>
        <p>A nurturing environment where young minds grow, explore, and thrive. Quality education powered by the Alvin Student Management System — built for excellence.</p>
        <div class="hero-btns">
            <a href="register.php" class="btn btn-green">📋 Register Now</a>
            <a href="about.php" class="btn btn-outline">Learn More →</a>
        </div>
    </div>
    <div class="hero-image-block">
        <div class="stat-row">
            <div class="stat-card">
                <h3>450+</h3>
                <p>Enrolled Students</p>
            </div>
            <div class="stat-card">
                <h3>32</h3>
                <p>Expert Teachers</p>
            </div>
        </div>
        <div class="stat-card">
            <h3>15+</h3>
            <p>Years of Educational Excellence in our Community</p>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section">
    <div class="section-title">Why Choose <span>Us?</span></div>
    <div class="section-divider"></div>
    <p class="section-sub">We combine modern technology with passionate teaching.</p>
    <div class="grid-3">
        <div class="card card-red">
            <div class="card-icon card-icon-red">🎓</div>
            <h3>Quality Education</h3>
            <p>Our curriculum is nationally accredited and designed to nurture every child's unique potential from early childhood through primary education.</p>
        </div>
        <div class="card card-green">
            <div class="card-icon card-icon-green">🏫</div>
            <h3>Modern Facilities</h3>
            <p>Equipped with state-of-the-art classrooms, a well-stocked library, computer lab, and safe recreational spaces for holistic development.</p>
        </div>
        <div class="card card-red">
            <div class="card-icon card-icon-red">💻</div>
            <h3>Digital Management</h3>
            <p>Our Alvin Student Management System ensures efficient record-keeping, transparent communication, and quick access to student information.</p>
        </div>
        <div class="card card-green">
            <div class="card-icon card-icon-green">👨‍👩‍👧</div>
            <h3>Parent Partnership</h3>
            <p>We believe in strong school-home collaboration. Regular updates, open days, and parent-teacher meetings keep families involved.</p>
        </div>
        <div class="card card-red">
            <div class="card-icon card-icon-red">🏆</div>
            <h3>Award-Winning</h3>
            <p>Recognized regionally for academic excellence, sports achievements, and outstanding student welfare programs.</p>
        </div>
        <div class="card card-green">
            <div class="card-icon card-icon-green">🌱</div>
            <h3>Character Building</h3>
            <p>Beyond academics, we instill values of respect, integrity, hard work, and community service in every student.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section" style="text-align:center; padding-top:2rem;">
    <div class="card" style="max-width:680px; margin:0 auto; background:linear-gradient(135deg, rgba(192,57,43,0.25), rgba(30,132,73,0.25)); border:2px solid rgba(244,208,63,0.4);">
        <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.5rem; letter-spacing:2px; color:var(--gold); margin-bottom:1rem;">Ready to Enroll?</h2>
        <p style="color:rgba(255,255,255,0.75); margin-bottom:2rem;">Join the Baby's Primary School family today. Create your account and register your student in minutes.</p>
        <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            <a href="register.php" class="btn btn-red">Create Account</a>
            <a href="login.php" class="btn btn-green">Sign In</a>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section" style="padding-top:2rem;">
    <div class="section-title">Contact <span>Us</span></div>
    <div class="section-divider"></div>
    <div class="grid-3">
        <div class="card card-green">
            <div class="card-icon card-icon-green">📍</div>
            <h3>Location</h3>
            <p>123 School Road, Green Valley District, Kigali, Rwanda</p>
        </div>
        <div class="card card-red">
            <div class="card-icon card-icon-red">📞</div>
            <h3>Phone Numbers</h3>
            <p>Main Office: +250 788 123 456<br>Admin: +250 722 987 654<br>Emergencies: +250 788 000 111</p>
        </div>
        <div class="card card-green">
            <div class="card-icon card-icon-green">📧</div>
            <h3>Email & Hours</h3>
            <p>info@babyprimaryschool.rw<br>Mon – Fri: 7:00 AM – 5:00 PM<br>Sat: 8:00 AM – 12:00 PM</p>
        </div>
    </div>
</section>

<footer>
    <p>© <?= date('Y') ?> Baby's Primary School — Alvin Management System. All rights reserved.</p>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</footer>
</body>
</html>
