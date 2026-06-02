<?php
include("db.php");
include("header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkillSwap – Exchange Skills, Grow Together</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --royal:       #1a3a8f;
  --royal-deep:  #0f2460;
  --royal-mid:   #254fb8;
  --royal-bright:#3461d1;
  --accent:      #4f8ef7;
  --accent-soft: rgba(79,142,247,.12);
  --grey-bg:     #f0f2f8;
  --grey-card:   #f7f8fc;
  --grey-border: #e2e6f0;
  --text-dark:   #0d1b3e;
  --text-mid:    #4a5578;
  --text-light:  #8b95b5;
  --white:       #ffffff;
  --radius:      16px;
  --shadow-sm:   0 2px 12px rgba(26,58,143,.07);
  --shadow-md:   0 8px 32px rgba(26,58,143,.13);
  --shadow-lg:   0 20px 60px rgba(26,58,143,.18);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--white);
  color: var(--text-dark);
  overflow-x: hidden;
}


/* ================= NAV LINKS ================= */
.nav-links a{
    text-decoration:none;
    margin-left:12px;
    font-weight:600;
    font-size:14px;
}

/* ================= LOGIN BUTTON (CLEAR + ALWAYS VISIBLE) ================= */
.btn-login{
    background:#ffffff;
    color:#1e3a8a;
    padding:9px 16px;
    border-radius:8px;
    border:2px solid #ffffff;
    display:inline-block;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
    transition:0.2s ease-in-out;
}

.btn-login:hover{
    background:#f3f4f6;
    transform:translateY(-1px);
}

/* ================= REGISTER BUTTON (PRIMARY CTA) ================= */
.btn-register{
    background:#14b8a6;
    color:#ffffff;
    padding:9px 16px;
    border-radius:8px;
    border:2px solid #14b8a6;
    display:inline-block;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
    transition:0.2s ease-in-out;
}

.btn-register:hover{
    background:#d97706;
    border-color:#d97706;
    transform:translateY(-1px);
}

/* ================= LOGOUT BUTTON ================= */
.btn-login{
    background:#14b8a6;
    color:#ffffff;
    padding:9px 16px;
    border-radius:8px;
    border:2px solid #14b8a6;
    display:inline-block;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
    transition:0.2s ease-in-out;
}

.btn-login:hover{
    background:#d97706;
    border-color:#d97706;
    transform:translateY(-1px);
}
/* ─── HERO ─── */
.hero {
  min-height: 100vh;
  background: linear-gradient(145deg, var(--royal-deep) 0%, var(--royal) 45%, var(--royal-mid) 80%, #3a6be0 100%);
  display: flex; align-items: center; justify-content: center;
  flex-direction: column;
  text-align: center;
  padding: 120px 6vw 80px;
  position: relative;
  overflow: hidden;
}

/* geometric BG shapes */
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 600px 500px at 10% 20%, rgba(79,142,247,.18) 0%, transparent 70%),
    radial-gradient(ellipse 400px 400px at 90% 80%, rgba(79,142,247,.14) 0%, transparent 70%);
  pointer-events: none;
}
.hero-grid {
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}

.hero-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(255,255,255,.1);
  border: 1px solid rgba(255,255,255,.2);
  border-radius: 40px;
  padding: 7px 16px;
  font-size: 12px; font-weight: 500;
  color: rgba(255,255,255,.85);
  letter-spacing: .5px;
  margin-bottom: 28px;
  animation: fadeUp .5s ease both;
}
.hero-badge-dot {
  width: 7px; height: 7px;
  background: #4feab2;
  border-radius: 50%;
  box-shadow: 0 0 8px #4feab2;
  animation: pulse 2s infinite;
}
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

.hero h1 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(38px, 6vw, 72px);
  font-weight: 800;
  color: var(--white);
  line-height: 1.1;
  letter-spacing: -1.5px;
  max-width: 820px;
  margin-bottom: 22px;
  animation: fadeUp .55s .1s ease both;
}
.hero h1 em {
  font-style: normal;
  background: linear-gradient(90deg, #7ab4ff, #a8d4ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.hero-sub {
  font-size: 18px;
  color: rgba(255,255,255,.72);
  max-width: 520px;
  line-height: 1.6;
  margin-bottom: 44px;
  font-weight: 300;
  animation: fadeUp .55s .2s ease both;
}

/* Search box */
.search-wrap {
  width: 100%; max-width: 580px;
  animation: fadeUp .55s .3s ease both;
  margin-bottom: 48px;
}
.search-box {
  display: flex;
  background: white;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(15,36,96,.35), 0 0 0 1px rgba(255,255,255,.15);
}
.search-box input {
  flex: 1;
  border: none; outline: none;
  padding: 17px 22px;
  font-size: 15px;
  font-family: 'DM Sans', sans-serif;
  color: var(--text-dark);
  background: transparent;
}
.search-box input::placeholder { color: var(--text-light); }
.search-box button {
  background: linear-gradient(135deg, var(--royal), var(--accent));
  color: white;
  border: none;
  padding: 0 28px;
  font-size: 14px; font-weight: 600;
  font-family: 'Syne', sans-serif;
  letter-spacing: .5px;
  cursor: pointer;
  transition: opacity .2s;
}
.search-box button:hover { opacity: .88; }

/* Hero stats */
.hero-stats {
  display: flex; gap: 36px;
  animation: fadeUp .55s .4s ease both;
}
.hero-stat {
  text-align: center;
}
.hero-stat strong {
  display: block;
  font-family: 'Syne', sans-serif;
  font-size: 28px; font-weight: 800;
  color: white;
  letter-spacing: -1px;
}
.hero-stat span {
  font-size: 12px;
  color: rgba(255,255,255,.5);
  font-weight: 400;
  letter-spacing: .3px;
}
.hero-stat-divider {
  width: 1px;
  background: rgba(255,255,255,.15);
  align-self: stretch;
}

/* wave */
.hero-wave {
  position: absolute; bottom: -2px; left: 0; right: 0;
  line-height: 0;
}
.hero-wave svg { display: block; }

/* ─── SECTION SHARED ─── */
section { padding: 88px 6vw; }
.section-tag {
  display: inline-flex; align-items: center; gap: 7px;
  background: var(--accent-soft);
  border: 1px solid rgba(79,142,247,.2);
  border-radius: 40px;
  padding: 5px 14px;
  font-size: 11px; font-weight: 600;
  color: var(--royal-bright);
  letter-spacing: 1px;
  text-transform: uppercase;
  margin-bottom: 14px;
}
.section-title {
  font-family: 'Syne', sans-serif;
  font-size: clamp(26px, 3.5vw, 42px);
  font-weight: 800;
  color: var(--text-dark);
  letter-spacing: -1px;
  line-height: 1.15;
  margin-bottom: 14px;
}
.section-sub {
  font-size: 16px;
  color: var(--text-mid);
  max-width: 520px;
  line-height: 1.65;
}
.text-center { text-align: center; }
.text-center .section-sub { margin: 0 auto; }

/* ─── HOW IT WORKS ─── */
.how-section {
  background: var(--grey-bg);
}
.steps-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-top: 56px;
  position: relative;
}
/* connector line */
.steps-grid::before {
  content: '';
  position: absolute;
  top: 44px;
  left: calc(12.5% + 20px);
  right: calc(12.5% + 20px);
  height: 2px;
  background: linear-gradient(90deg, var(--accent), rgba(79,142,247,.2));
  pointer-events: none;
}

.step-card {
  background: var(--white);
  border-radius: var(--radius);
  padding: 30px 24px;
  border: 1px solid var(--grey-border);
  box-shadow: var(--shadow-sm);
  text-align: center;
  position: relative;
  transition: transform .22s, box-shadow .22s;
}
.step-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.step-number {
  position: absolute; top: -16px; left: 50%; transform: translateX(-50%);
  width: 32px; height: 32px;
  background: linear-gradient(135deg, var(--royal), var(--accent));
  color: white;
  border-radius: 50%;
  font-family: 'Syne', sans-serif;
  font-size: 13px; font-weight: 800;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 4px 14px rgba(26,58,143,.3);
  border: 3px solid var(--grey-bg);
}
.step-icon {
  width: 56px; height: 56px;
  border-radius: 14px;
  background: var(--accent-soft);
  color: var(--royal-bright);
  font-size: 22px;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 18px;
}
.step-card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 16px; font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 10px;
}
.step-card p {
  font-size: 13px;
  color: var(--text-mid);
  line-height: 1.6;
}

/* ─── FEATURES ─── */
.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  margin-top: 56px;
}
.feature-card {
  padding: 30px;
  border-radius: var(--radius);
  border: 1px solid var(--grey-border);
  background: var(--white);
  box-shadow: var(--shadow-sm);
  transition: transform .22s, box-shadow .22s;
  position: relative;
  overflow: hidden;
}
.feature-card::after {
  content: '';
  position: absolute; bottom: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--royal), var(--accent));
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .3s ease;
}
.feature-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
.feature-card:hover::after { transform: scaleX(1); }
.feature-icon {
  width: 52px; height: 52px;
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  margin-bottom: 20px;
}
.fi-blue  { background: var(--accent-soft);           color: var(--royal-bright); }
.fi-green { background: rgba(26,179,122,.12);          color: #1ab37a; }
.fi-amber { background: rgba(247,164,64,.12);          color: #e8911a; }
.fi-violet{ background: rgba(130,80,255,.1);           color: #8250ff; }
.fi-rose  { background: rgba(237,73,113,.1);           color: #ed4971; }
.fi-teal  { background: rgba(20,184,166,.1);           color: #14b8a6; }
.feature-card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 17px; font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 10px;
}
.feature-card p {
  font-size: 14px;
  color: var(--text-mid);
  line-height: 1.65;
}

/* ─── SKILLS SECTION ─── */
.skills-section { background: var(--grey-bg); }

.skills-header {
  display: flex; align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 36px;
}
.view-all-link {
  text-decoration: none;
  font-size: 14px; font-weight: 500;
  color: var(--accent);
  display: flex; align-items: center; gap: 5px;
  transition: gap .2s;
}
.view-all-link:hover { gap: 9px; }

.card-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}
.skill-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1px solid var(--grey-border);
  box-shadow: var(--shadow-sm);
  padding: 26px;
  transition: transform .22s, box-shadow .22s;
  position: relative;
  overflow: hidden;
}
.skill-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--royal), var(--accent));
}
.skill-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
.skill-cat {
  display: inline-block;
  font-size: 11px; font-weight: 600;
  letter-spacing: .8px;
  text-transform: uppercase;
  color: var(--royal-bright);
  background: var(--accent-soft);
  padding: 4px 10px;
  border-radius: 20px;
  margin-bottom: 14px;
}
.skill-card h3 {
  font-family: 'Syne', sans-serif;
  font-size: 17px; font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 10px;
}
.skill-card p {
  font-size: 13px;
  color: var(--text-mid);
  line-height: 1.65;
  margin-bottom: 18px;
}
.skill-footer {
  display: flex; align-items: center; justify-content: space-between;
  padding-top: 14px;
  border-top: 1px solid var(--grey-border);
}
.skill-avail {
  display: flex; align-items: center; gap: 6px;
  font-size: 12px; color: var(--text-light);
}
.skill-avail i { color: #1ab37a; font-size: 10px; }
.skill-btn {
  background: var(--accent-soft);
  color: var(--royal-bright);
  border: 1px solid rgba(79,142,247,.25);
  border-radius: 8px;
  padding: 6px 14px;
  font-size: 12px; font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: all .2s;
}
.skill-btn:hover {
  background: var(--royal);
  color: white;
  border-color: var(--royal);
}

.no-skills {
  grid-column: 1/-1;
  text-align: center;
  padding: 60px 0;
  color: var(--text-light);
  font-size: 15px;
}
.no-skills i {
  display: block;
  font-size: 40px;
  margin-bottom: 14px;
  color: var(--grey-border);
}

/* ─── CTA ─── */
.cta-section {
  background: linear-gradient(135deg, var(--royal-deep) 0%, var(--royal) 55%, var(--royal-mid) 100%);
  text-align: center;
  padding: 100px 6vw;
  position: relative;
  overflow: hidden;
}
.cta-section::before {
  content: '';
  position: absolute; inset: 0;
  background: radial-gradient(ellipse 700px 400px at 50% 50%, rgba(79,142,247,.18) 0%, transparent 70%);
  pointer-events: none;
}
.cta-section h2 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(28px, 4vw, 48px);
  font-weight: 800;
  color: white;
  letter-spacing: -1px;
  margin-bottom: 16px;
  position: relative;
}
.cta-section p {
  font-size: 17px;
  color: rgba(255,255,255,.65);
  margin-bottom: 40px;
  max-width: 480px;
  margin-left: auto; margin-right: auto;
  line-height: 1.6;
  position: relative;
}
.cta-btns {
  display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;
  position: relative;
}
.btn-cta-primary {
  background: white;
  color: var(--royal);
  border: none;
  padding: 15px 32px;
  border-radius: 12px;
  font-family: 'Syne', sans-serif;
  font-weight: 700; font-size: 15px;
  cursor: pointer;
  text-decoration: none;
  box-shadow: 0 8px 28px rgba(0,0,0,.18);
  transition: transform .2s, box-shadow .2s;
}
.btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 36px rgba(0,0,0,.24); }
.btn-cta-ghost {
  background: rgba(255,255,255,.1);
  color: white;
  border: 1.5px solid rgba(255,255,255,.3);
  padding: 15px 32px;
  border-radius: 12px;
  font-family: 'Syne', sans-serif;
  font-weight: 600; font-size: 15px;
  cursor: pointer;
  text-decoration: none;
  transition: all .2s;
  backdrop-filter: blur(8px);
}
.btn-cta-ghost:hover { background: rgba(255,255,255,.18); }

/* ─── TESTIMONIALS ─── */
.testimonials-section { background: var(--white); }
.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3,1fr);
  gap: 24px;
  margin-top: 52px;
}
.testi-card {
  background: var(--grey-card);
  border: 1px solid var(--grey-border);
  border-radius: var(--radius);
  padding: 28px;
  box-shadow: var(--shadow-sm);
  transition: transform .22s;
}
.testi-card:hover { transform: translateY(-4px); }
.testi-stars {
  color: #f7a440;
  font-size: 13px;
  letter-spacing: 2px;
  margin-bottom: 14px;
}
.testi-text {
  font-size: 14px;
  color: var(--text-mid);
  line-height: 1.7;
  font-style: italic;
  margin-bottom: 20px;
}
.testi-author {
  display: flex; align-items: center; gap: 11px;
}
.testi-avatar {
  width: 40px; height: 40px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--royal), var(--accent));
  display: flex; align-items: center; justify-content: center;
  font-family: 'Syne', sans-serif;
  font-size: 15px; font-weight: 700;
  color: white;
  flex-shrink: 0;
}
.testi-name {
  font-family: 'Syne', sans-serif;
  font-size: 14px; font-weight: 700;
  color: var(--text-dark);
}
.testi-role {
  font-size: 12px;
  color: var(--text-light);
}

/* ─── FOOTER ─── */
.footer {
  background: var(--royal-deep);
  padding: 60px 6vw 28px;
  color: rgba(255,255,255,.5);
}
.footer-inner {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 40px;
  margin-bottom: 48px;
}
.footer-brand .logo-text {
  font-family: 'Syne', sans-serif;
  font-weight: 800; font-size: 20px;
  color: white;
  margin-bottom: 12px;
}
.footer-brand .logo-text span { color: var(--accent); }
.footer-brand p {
  font-size: 13px; line-height: 1.7;
  max-width: 260px;
  color: rgba(255,255,255,.45);
}
.footer-col h4 {
  font-family: 'Syne', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: rgba(255,255,255,.9);
  margin-bottom: 18px;
}
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
.footer-col ul li a {
  text-decoration: none;
  font-size: 13px;
  color: rgba(255,255,255,.42);
  transition: color .2s;
}
.footer-col ul li a:hover { color: rgba(255,255,255,.85); }
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,.08);
  padding-top: 24px;
  display: flex; align-items: center; justify-content: space-between;
  font-size: 12px;
}

/* ─── ANIMATIONS ─── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity .55s ease, transform .55s ease;
}
.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ─── RESPONSIVE ─── */
@media(max-width:900px) {
  .steps-grid, .features-grid, .card-container, .testimonials-grid { grid-template-columns: 1fr 1fr; }
  .steps-grid::before { display:none; }
  .footer-inner { grid-template-columns: 1fr 1fr; }
}
@media(max-width:600px) {
  .steps-grid, .features-grid, .card-container, .testimonials-grid, .footer-inner { grid-template-columns: 1fr; }
  .hero-stats { gap:20px; }
  .skills-header { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>
</head>
<body>



<!-- HERO -->
<div class="hero">
  <div class="hero-grid"></div>

  <div class="hero-badge">
    <span class="hero-badge-dot"></span>
    100% Free Skill Exchange Platform
  </div>

  <h1>Exchange Skills.<br><em>No Money Needed.</em></h1>

  <p class="hero-sub">Connect with people who have what you want to learn — and teach what you know. Pure skill-for-skill exchange.</p>

  <div class="search-wrap">
    <form method="GET" action="">
      <div class="search-box">
        <input type="text" name="search" placeholder="Search skills — e.g. Graphic Design, PHP, Marketing…"
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit"><i class="fa-solid fa-magnifying-glass" style="margin-right:8px;"></i>Search</button>
      </div>
    </form>
  </div>

  <div class="hero-stats">
    <div class="hero-stat">
      <strong>500+</strong>
      <span>Skills Listed</span>
    </div>
    <div class="hero-stat-divider"></div>
    <div class="hero-stat">
      <strong>300+</strong>
      <span>Active Users</span>
    </div>
    <div class="hero-stat-divider"></div>
    <div class="hero-stat">
      <strong>1,200+</strong>
      <span>Exchanges Done</span>
    </div>
  </div>

  <div class="hero-wave">
    <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width:100%;height:80px;">
      <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="#ffffff"/>
    </svg>
  </div>
</div>

<!-- SEARCH RESULTS (shown only if searching) -->
<?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
<?php
  $search = mysqli_real_escape_string($conn, $_GET['search']);
  $query = mysqli_query($conn,"
    SELECT * FROM skills
    WHERE title LIKE '%$search%'
    OR description LIKE '%$search%'
    OR category LIKE '%$search%'
    OR tags LIKE '%$search%'
  ");
?>
<section class="skills-section">
  <div class="section-tag"><i class="fa-solid fa-magnifying-glass"></i> Search Results</div>
  <div class="section-title">Results for "<em style="color:var(--royal-bright);font-style:normal;"><?php echo htmlspecialchars($search); ?></em>"</div>
  <div class="card-container" style="margin-top:32px;">
  <?php if(mysqli_num_rows($query) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($query)): ?>
      <div class="skill-card">
        <span class="skill-cat"><?php echo htmlspecialchars($row['category']); ?></span>
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars(substr($row['description'],0,110)); ?>…</p>
        <div class="skill-footer">
          <span class="skill-avail"><i class="fa-solid fa-circle"></i><?php echo htmlspecialchars($row['availability']); ?></span>
          <a href="login.php" class="skill-btn">Request</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="no-skills">
      <i class="fa-solid fa-face-meh"></i>
      No skills found matching "<strong><?php echo htmlspecialchars($search); ?></strong>". Try different keywords.
    </div>
  <?php endif; ?>
  </div>
</section>
<?php else: ?>

<!-- ─── HOW IT WORKS ─── -->
<section class="how-section" id="how-it-works">
  <div class="text-center">
    <div class="section-tag" style="margin:0 auto 14px;"><i class="fa-regular fa-lightbulb"></i>&nbsp; How It Works</div>
    <h2 class="section-title">Simple. Free. Powerful.</h2>
    <p class="section-sub">Four steps to start exchanging skills with people around the world.</p>
  </div>

  <div class="steps-grid">
    <div class="step-card reveal">
      <div class="step-number">1</div>
      <div class="step-icon"><i class="fa-solid fa-user-plus"></i></div>
      <h3>Create Account</h3>
      <p>Register for free and set up your profile in under two minutes.</p>
    </div>
    <div class="step-card reveal">
      <div class="step-number">2</div>
      <div class="step-icon"><i class="fa-solid fa-wand-sparkles"></i></div>
      <h3>Add Your Skills</h3>
      <p>List what you can teach — design, coding, languages, music, and more.</p>
    </div>
    <div class="step-card reveal">
      <div class="step-number">3</div>
      <div class="step-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
      <h3>Send Exchange Request</h3>
      <p>Browse skills you want to learn and send a request to the right person.</p>
    </div>
    <div class="step-card reveal">
      <div class="step-number">4</div>
      <div class="step-icon"><i class="fa-solid fa-star"></i></div>
      <h3>Learn & Review</h3>
      <p>Exchange, grow, and leave reviews to build your community reputation.</p>
    </div>
  </div>
</section>

<!-- ─── FEATURES ─── -->
<section>
  <div class="text-center">
    <div class="section-tag" style="margin:0 auto 14px;"><i class="fa-solid fa-bolt"></i>&nbsp; Features</div>
    <h2 class="section-title">Everything You Need to Swap Skills</h2>
    <p class="section-sub">A complete platform designed to make skill exchange seamless and enjoyable.</p>
  </div>

  <div class="features-grid">
    <div class="feature-card reveal">
      <div class="feature-icon fi-blue"><i class="fa-solid fa-magnifying-glass"></i></div>
      <h3>Smart Skill Discovery</h3>
      <p>Search and filter skills by category, tags, and availability to find the perfect match for what you want to learn.</p>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon fi-green"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
      <h3>Exchange Requests</h3>
      <p>Send requests to specific users, accept or reject incoming ones, and manage all your exchanges from one clean dashboard.</p>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon fi-amber"><i class="fa-solid fa-message"></i></div>
      <h3>Real-time Chat</h3>
      <p>Chat directly with your exchange partners to coordinate sessions, share resources, and build a connection.</p>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon fi-violet"><i class="fa-solid fa-star-half-stroke"></i></div>
      <h3>Ratings & Reviews</h3>
      <p>After every exchange, leave and receive honest reviews to build credibility and a trusted reputation on the platform.</p>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon fi-rose"><i class="fa-solid fa-user-pen"></i></div>
      <h3>Rich Profiles</h3>
      <p>Showcase your skills, bio, availability, and reviews so others can immediately understand what you offer.</p>
    </div>
    <div class="feature-card reveal">
      <div class="feature-icon fi-teal"><i class="fa-solid fa-shield-halved"></i></div>
      <h3>Secure & Free</h3>
      <p>No payments, no hidden fees. SkillSwap is 100% free — just pure value exchanged between real people.</p>
    </div>
  </div>
</section>

<!-- ─── POPULAR SKILLS ─── -->
<section class="skills-section" id="skills">
  <div class="skills-header">
    <div>
      <div class="section-tag"><i class="fa-solid fa-fire"></i>&nbsp; Browse Skills</div>
      <h2 class="section-title" style="margin-top:10px;">Popular Skills Right Now</h2>
    </div>
    <a href="login.php" class="view-all-link">View all skills <i class="fa-solid fa-arrow-right"></i></a>
  </div>

  <div class="card-container">
  <?php
    $query = mysqli_query($conn,"SELECT * FROM skills ORDER BY created_at DESC LIMIT 6");
    if(mysqli_num_rows($query) > 0):
      while($row = mysqli_fetch_assoc($query)):
  ?>
    <div class="skill-card reveal">
      <span class="skill-cat"><?php echo htmlspecialchars($row['category']); ?></span>
      <h3><?php echo htmlspecialchars($row['title']); ?></h3>
      <p><?php echo htmlspecialchars(substr($row['description'],0,110)); ?>…</p>
      <div class="skill-footer">
        <span class="skill-avail"><i class="fa-solid fa-circle"></i><?php echo htmlspecialchars($row['availability']); ?></span>
        <a href="login.php" class="skill-btn">Request Swap</a>
      </div>
    </div>
  <?php endwhile; else: ?>
    <div class="no-skills">
      <i class="fa-solid fa-seedling"></i>
      No skills added yet. <a href="register.php" style="color:var(--accent);">Be the first!</a>
    </div>
  <?php endif; ?>
  </div>
</section>

<!-- ─── TESTIMONIALS ─── -->
<section class="testimonials-section">
  <div class="text-center">
    <div class="section-tag" style="margin:0 auto 14px;"><i class="fa-regular fa-comment-dots"></i>&nbsp; Testimonials</div>
    <h2 class="section-title">What Our Users Say</h2>
    <p class="section-sub">Real experiences from people already swapping skills on the platform.</p>
  </div>
  <div class="testimonials-grid">
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"I traded my Python skills for UI design lessons. Within a month I redesigned my entire portfolio. This platform is genuinely life-changing."</p>
      <div class="testi-author">
        <div class="testi-avatar">A</div>
        <div>
          <div class="testi-name">Ayesha Raza</div>
          <div class="testi-role">Python Developer</div>
        </div>
      </div>
    </div>
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★★</div>
      <p class="testi-text">"Found a Urdu tutor in exchange for my Excel coaching. The chat feature made coordination super easy. Highly recommended!"</p>
      <div class="testi-author">
        <div class="testi-avatar" style="background:linear-gradient(135deg,#1ab37a,#4feab2);">H</div>
        <div>
          <div class="testi-name">Hassan Mirza</div>
          <div class="testi-role">Finance Analyst</div>
        </div>
      </div>
    </div>
    <div class="testi-card reveal">
      <div class="testi-stars">★★★★☆</div>
      <p class="testi-text">"Great concept and very clean interface. I've already done 4 exchanges and each one was smooth, professional, and mutually beneficial."</p>
      <div class="testi-author">
        <div class="testi-avatar" style="background:linear-gradient(135deg,#f7a440,#ffd07b);color:var(--text-dark);">S</div>
        <div>
          <div class="testi-name">Sara Malik</div>
          <div class="testi-role">Graphic Designer</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── CTA ─── -->
<section class="cta-section">
  <h2>Ready to Start Swapping Skills?</h2>
  <p>Join hundreds of learners and teachers already growing together — for free.</p>
  <div class="cta-btns">
    <a href="register.php" class="btn-cta-primary">Create Free Account</a>
    <a href="#how-it-works" class="btn-cta-ghost">Learn How It Works</a>
  </div>
</section>

<?php endif; ?>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo-text">Skill<span>Swap</span></div>
      <p>A free platform where knowledge is the only currency. Exchange skills, build connections, and grow without limits.</p>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <ul>
        <li><a href="register.php">Get Started</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="#skills">Browse Skills</a></li>
        <li><a href="#how-it-works">How It Works</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Features</h4>
      <ul>
        <li><a href="#">Skill Exchange</a></li>
        <li><a href="#">Live Chat</a></li>
        <li><a href="#">Reviews</a></li>
        <li><a href="#">Profile Builder</a></li>
      </ul>
    </div>

  </div>
  <div class="footer-bottom">
    <span>© 2026 SkillSwap. All rights reserved.</span>
    <span>Made with <i class="fa-solid fa-heart" style="color:#e5484d;"></i> for learners everywhere</span>
  </div>
</footer>

<!-- Scroll reveal script -->
<script>
  const reveals = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if(e.isIntersecting) {
        e.target.style.transitionDelay = (Array.from(reveals).indexOf(e.target) % 3) * 0.08 + 's';
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  reveals.forEach(r => io.observe(r));
</script>

</body>
</html>
<?php include("footer.php"); ?>