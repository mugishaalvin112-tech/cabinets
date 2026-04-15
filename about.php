<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About — Baby's Primary School</title>
<link rel="stylesheet" href="style.css">
<style>
.timeline { position: relative; padding-left: 2rem; margin-top: 2rem; }
.timeline::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--red), var(--green));
    border-radius: 3px;
}
.timeline-item {
    position: relative;
    margin-bottom: 2rem;
    padding-left: 1.5rem;
}
.timeline-item::before {
    content: '';
    position: absolute;
    left: -2.35rem;
    top: 5px;
    width: 14px; height: 14px;
    border-radius: 50%;
    background: var(--gold);
    border: 3px solid var(--dark);
}
.timeline-item h4 { font-size: 1rem; font-weight: 800; color: var(--gold); margin-bottom: 3px; }
.timeline-item p { font-size: 0.88rem; color: rgba(255,255,255,0.65); }

.skill-bar { margin-bottom: 1.25rem; }
.skill-bar .skill-label {
    display: flex; justify-content: space-between;
    margin-bottom: 6px;
    font-size: 0.85rem; font-weight: 700;
}
.skill-bar .bar { height: 8px; border-radius: 4px; background: rgba(255,255,255,0.1); }
.skill-bar .fill {
    height: 100%;
    border-radius: 4px;
    animation: growBar 1.5s ease forwards;
}
@keyframes growBar { from { width: 0; } }
.fill-red { background: linear-gradient(90deg, var(--red), var(--red-light)); }
.fill-green { background: linear-gradient(90deg, var(--green), var(--green-light)); }

.team-card {
    background: rgba(255,255,255,0.06);
    border-radius: 16px;
    padding: 2rem 1.5rem;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.1);
    transition: transform 0.3s;
}
.team-card:hover { transform: translateY(-6px); }
.team-avatar {
    width: 80px; height: 80px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2rem;
    border: 3px solid var(--gold);
}
.avatar-red { background: linear-gradient(135deg, var(--red-dark), var(--red)); }
.avatar-green { background: linear-gradient(135deg, var(--green-dark), var(--green)); }
.team-card h4 { font-size: 1.05rem; font-weight: 800; margin-bottom: 3px; }
.team-card span { font-size: 0.8rem; color: var(--gold); }
.team-card p { font-size: 0.82rem; color: rgba(255,255,255,0.6); margin-top: 8px; }
</style>
</head>
<body>
<?php include 'nav.php'; ?>

<!-- ABOUT HERO -->
<section class="about-hero">
    <div>
        <span class="hero-eyebrow">About the School</span>
        <h1 style="font-family:'Bebas Neue',sans-serif; font-size:clamp(3rem,6vw,5rem); letter-spacing:3px; color:white; text-shadow:4px 4px 0 rgba(0,0,0,0.4); margin-bottom:1.5rem; line-height:0.95;">
            Baby's <span style="color:var(--gold);">Primary</span> School
        </h1>
        <div class="section-divider"></div>
        <p style="color:rgba(255,255,255,0.75); font-size:1.05rem; line-height:1.8; margin-bottom:2rem;">
            Founded with a passion for nurturing young minds, Baby's Primary School has been a cornerstone of quality early education in our community for over 15 years. We are committed to academic excellence, character development, and the holistic growth of every child entrusted to our care.
        </p>
        <div style="display:flex; gap:2rem; flex-wrap:wrap;">
            <div>
                <div style="font-family:'Bebas Neue',sans-serif; font-size:2.5rem; color:var(--red-light);">2009</div>
                <div style="font-size:0.8rem; color:rgba(255,255,255,0.6); text-transform:uppercase; letter-spacing:1px;">Year Founded</div>
            </div>
            <div>
                <div style="font-family:'Bebas Neue',sans-serif; font-size:2.5rem; color:var(--green-light);">450+</div>
                <div style="font-size:0.8rem; color:rgba(255,255,255,0.6); text-transform:uppercase; letter-spacing:1px;">Students</div>
            </div>
            <div>
                <div style="font-family:'Bebas Neue',sans-serif; font-size:2.5rem; color:var(--gold);">32</div>
                <div style="font-size:0.8rem; color:rgba(255,255,255,0.6); text-transform:uppercase; letter-spacing:1px;">Teachers</div>
            </div>
        </div>
    </div>
    <div class="about-img">
        <div class="about-img-frame">
            <div class="initials">BPS</div>
        </div>
        <div class="about-img-badge">Est. 2009 🏫</div>
    </div>
</section>

<!-- SCHOOL PROGRAMS & JOURNEY -->
<section class="section">
    <div class="section-title">About Our <span>Programs</span></div>
    <div class="section-divider"></div>
    <p class="section-sub">A warm, safe, and stimulating learning environment for Early Years through Primary 6.</p>
    <div class="grid-2">
        <div class="card card-red" style="padding:2.5rem;">
            <h3 style="font-family:'Bebas Neue',sans-serif; font-size:1.4rem; color:var(--gold); margin-bottom:0.75rem;">Curriculum Highlights</h3>
            <ul style="color:rgba(255,255,255,0.78); line-height:1.8; margin:0; padding-left:1.25rem;">
                <li>Balanced program: Literacy, Numeracy, Science, Social Studies</li>
                <li>Strong foundations in phonics and early reading</li>
                <li>Interactive, play-based learning in Early Years</li>
                <li>Emphasis on social-emotional development and critical thinking</li>
            </ul>
        </div>

        <div class="card card-green" style="padding:2.5rem;">
            <h3 style="font-family:'Bebas Neue',sans-serif; font-size:1.4rem; color:var(--gold); margin-bottom:0.75rem;">Facilities & Safety</h3>
            <p style="color:rgba(255,255,255,0.78); line-height:1.8; margin:0;">Spacious classrooms, secure campus access, well-stocked library, computer lab, children's playground, and an on-site health room. We follow strict safety and hygiene protocols and maintain low teacher-to-student ratios.</p>
        </div>
    </div>

    <div style="margin-top:3rem;" class="grid-2">
        <div>
            <h3 style="font-family:'Bebas Neue',sans-serif; font-size:1.8rem; color:var(--gold); margin-bottom:0.5rem;">Our Journey</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <h4>🏫 2009 — School Founded</h4>
                    <p>Baby's Primary School opens its doors with a small, dedicated team of teachers and a vision for nurturing young learners.</p>
                </div>
                <div class="timeline-item">
                    <h4>📚 2012 — Library Established</h4>
                    <p>Community-supported expansion added a library and reading programs for students.</p>
                </div>
                <div class="timeline-item">
                    <h4>🎨 2016 — Arts & Sports Programs</h4>
                    <p>Introduced structured arts, music, and sports activities to encourage holistic development.</p>
                </div>
                <div class="timeline-item">
                    <h4>💻 2020 — Digital Learning</h4>
                    <p>Enhanced classrooms with digital resources and teacher training for blended learning.</p>
                </div>
                <div class="timeline-item">
                    <h4>🏅 2024 — Community Recognition</h4>
                    <p>Recognized for excellence in early childhood education and community engagement.</p>
                </div>
            </div>
        </div>
        <div>
            <h3 style="font-family:'Bebas Neue',sans-serif; font-size:1.8rem; color:var(--gold); margin-bottom:0.5rem;">Parent & Community</h3>
            <div class="card card-red" style="margin-bottom:1rem;">
                <h4 style="color:var(--gold); margin-bottom:8px;">🤝 Parent Partnership</h4>
                <p>We work closely with parents through regular meetings, workshops, and an active parent-teacher association to support each child's learning journey.</p>
            </div>
            <div class="card card-green">
                <h4 style="color:var(--gold); margin-bottom:8px;">🎓 Scholarships & Support</h4>
                <p>Means-based scholarships and community sponsorships help ensure access to education for children from vulnerable households.</p>
            </div>
        </div>
    </div>
</section>

<!-- TEACHING TEAM -->
<section class="section" style="padding-top:2rem;">
    <div class="section-title">Our <span>Team</span></div>
    <div class="section-divider"></div>
    <div class="grid-3">
        <div class="team-card">
            <div class="team-avatar avatar-red">HN</div>
            <h4>Mrs. Hope Nakamura</h4>
            <span>Headmistress</span>
            <p>15 years in educational leadership. Champion of inclusive learning environments.</p>
        </div>
        <div class="team-card">
            <div class="team-avatar avatar-green">JM</div>
            <h4>Mr. John Mugisha</h4>
            <span>Deputy Head / Mathematics</span>
            <p>Award-winning educator passionate about making mathematics fun and accessible.</p>
        </div>
        <div class="team-card">
            <div class="team-avatar avatar-red">GK</div>
            <h4>Ms. Grace Kayitesi</h4>
            <span>English & Literature</span>
            <p>Published author and literacy advocate with 10 years teaching experience.</p>
        </div>
    </div>
</section>

<footer>
    <p>© <?= date('Y') ?> Baby's Primary School. All rights reserved.</p>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</footer>
</body>
</html>
