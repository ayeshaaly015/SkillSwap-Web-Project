<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

/* 🔔 NOTIFICATIONS COUNT */
$notif = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM notifications 
WHERE user_id='$id' AND is_read=0
"));

/* 📩 RECEIVED REQUESTS COUNT */
$req = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM exchanges 
WHERE receiver_id='$id' AND status='pending'
"));

/* 💬 MESSAGES COUNT */
$msg = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM messages 
WHERE receiver_id='$id'
"));

include("header.php");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500&display=swap');

  :root {
    --royal: #2550A7;
    --royal-dark: #1A3A7C;
    --royal-light: #3A69C7;
    --royal-pale: #E8EEF9;
    --royal-mid: #5B82D4;
    --grey-bg: #F4F5F8;
    --grey-card: #FFFFFF;
    --grey-border: #DDE1EC;
    --grey-muted: #8892AA;
    --grey-dark: #2A2F3E;
    --grey-label: #6B7490;
    --accent: #F0B429;
    --accent-soft: #FEF6E4;
    --success: #1B8C59;
    --success-soft: #E4F5EE;
    --danger: #C0392B;
    --danger-soft: #FDECEA;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--grey-bg);
    color: var(--grey-dark);
  }

  .dash-wrap {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem 4rem;
  }

  /* ── HERO BANNER ── */
  .dash-hero {
    background: linear-gradient(135deg, var(--royal-dark) 0%, var(--royal) 55%, var(--royal-light) 100%);
    border-radius: 20px;
    padding: 2.2rem 2.5rem;
    margin-bottom: 2.2rem;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
  }

  .dash-hero::before {
    content: '';
    position: absolute;
    right: -60px; top: -60px;
    width: 260px; height: 260px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
  }
  .dash-hero::after {
    content: '';
    position: absolute;
    right: 60px; bottom: -80px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
  }

  .hero-text { position: relative; z-index: 1; }
  .hero-text h2 {
    font-family: 'Sora', sans-serif;
    font-size: 1.7rem;
    font-weight: 700;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 0.35rem;
  }
  .hero-text .sub {
    color: rgba(255,255,255,0.72);
    font-size: 0.92rem;
    font-weight: 400;
    letter-spacing: 0.02em;
  }
  .hero-badge {
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 50px;
    padding: 0.45rem 1.1rem;
    color: rgba(255,255,255,0.9);
    font-size: 0.78rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    white-space: nowrap;
    position: relative; z-index: 1;
  }

  /* ── SECTION TITLE ── */
  .section-title {
    font-family: 'Sora', sans-serif;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--grey-muted);
    margin: 2rem 0 0.85rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--grey-border);
  }

  /* ── CARDS GRID ── */
  .card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
  }

  /* ── BASE CARD ── */
  .card {
    background: var(--grey-card);
    border: 1px solid var(--grey-border);
    border-radius: 16px;
    padding: 1.4rem 1.4rem 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
  }
  .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(37, 80, 167, 0.12);
  }

  .card-icon {
    width: 42px; height: 42px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    margin-bottom: 0.3rem;
    flex-shrink: 0;
  }
  .icon-blue  { background: var(--royal-pale); }
  .icon-gold  { background: var(--accent-soft); }
  .icon-green { background: var(--success-soft); }
  .icon-red   { background: var(--danger-soft); }

  .card h3 {
    font-family: 'Sora', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--grey-dark);
  }

  .card .card-meta {
    font-size: 0.8rem;
    color: var(--grey-label);
  }

  /* ── STAT CARD ── */
  .stat-card {
    border-top: 3px solid var(--royal);
  }
  .stat-card .stat-num {
    font-family: 'Sora', sans-serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--royal);
    line-height: 1;
  }

  /* ── BUTTON ── */
  .btn-home {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: auto;
    padding: 0.45rem 1rem;
    background: var(--royal-pale);
    color: var(--royal);
    border: 1px solid rgba(37,80,167,0.18);
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.16s, color 0.16s;
    align-self: flex-start;
  }
  .btn-home:hover {
    background: var(--royal);
    color: #fff;
  }
  .btn-home::after { content: '→'; }

  /* ── NOTIFICATION BADGE on card ── */
  .card-badge {
    position: absolute;
    top: 1.1rem; right: 1.1rem;
    background: var(--royal);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 600;
    border-radius: 20px;
    padding: 2px 8px;
    min-width: 22px;
    text-align: center;
  }
  .card-badge.badge-gold { background: var(--accent); color: #5a3a00; }

  /* ── QUICK ACTIONS ROW ── */
  .quick-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 0.75rem;
    margin-top: 0.25rem;
  }
  .quick-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 1rem 0.5rem;
    background: #fff;
    border: 1px solid var(--grey-border);
    border-radius: 14px;
    text-decoration: none;
    color: var(--grey-dark);
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.18s;
    text-align: center;
  }
  .quick-btn:hover {
    border-color: var(--royal-mid);
    color: var(--royal);
    background: var(--royal-pale);
  }
  .quick-btn .qb-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: var(--royal-pale);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    transition: background 0.18s;
  }
  .quick-btn:hover .qb-icon { background: var(--royal); }
  .quick-btn:hover .qb-icon span { filter: brightness(10); }

  @media (max-width: 600px) {
    .dash-hero { flex-direction: column; align-items: flex-start; padding: 1.6rem 1.5rem; }
    .hero-text h2 { font-size: 1.35rem; }
    .dash-wrap { padding: 1.5rem 1rem 3rem; }
    .stat-card .stat-num { font-size: 1.6rem; }
  }
</style>

<div class="dash-wrap">

  <!-- HERO BANNER -->
  <div class="dash-hero">
    <div class="hero-text">
      <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h2>
      <p class="sub">Here's what's happening in your SkillSwap space today.</p>
    </div>
    <div class="hero-badge">⚡ Control Center</div>
  </div>

  <!-- STATS ROW -->
  <p class="section-title">At a glance</p>
  <div class="card-container">

    <div class="card stat-card">
      <div class="card-icon icon-blue">🔔</div>
      <h3>Notifications</h3>
      <div class="stat-num"><?php echo $notif['total']; ?></div>
      <p class="card-meta">Unread alerts</p>
      <a href="notifications.php" class="btn-home">View all</a>
    </div>

    <div class="card stat-card" style="border-top-color: var(--accent);">
      <div class="card-icon icon-gold">🔄</div>
      <h3>Requests</h3>
      <div class="stat-num" style="color: var(--accent);"><?php echo $req['total']; ?></div>
      <p class="card-meta">Pending exchanges</p>
      <a href="requests.php" class="btn-home">Review</a>
    </div>

    <div class="card stat-card" style="border-top-color: var(--success);">
      <div class="card-icon icon-green">💬</div>
      <h3>Messages</h3>
      <div class="stat-num" style="color: var(--success);"><?php echo $msg['total']; ?></div>
      <p class="card-meta">In your inbox</p>
      <a href="messages.php" class="btn-home">Open chat</a>
    </div>

  </div>

  <!-- PROFILE SECTION -->
  <p class="section-title">👤 Profile</p>
  <div class="card-container">

    <div class="card">
      <div class="card-icon icon-blue">🪪</div>
      <h3>View Profile</h3>
      <p class="card-meta">See your public page</p>
      <a href="profile.php" class="btn-home">Open</a>
    </div>

    <div class="card">
      <div class="card-icon icon-blue">✏️</div>
      <h3>Edit Profile</h3>
      <p class="card-meta">Update info &amp; photo</p>
      <a href="edit_profile.php" class="btn-home">Edit</a>
    </div>

  </div>

  <!-- SKILLS SECTION -->
  <p class="section-title">🛠 Skill Management</p>
  <div class="card-container">

    <div class="card">
      <div class="card-icon icon-blue">📋</div>
      <h3>My Skills</h3>
      <p class="card-meta">All your listed skills</p>
      <a href="my_skills.php" class="btn-home">Open</a>
    </div>

    <div class="card">
      <div class="card-icon icon-green">➕</div>
      <h3>Add Skill</h3>
      <p class="card-meta">Share a new skill</p>
      <a href="add_skill.php" class="btn-home">Add</a>
    </div>

  </div>

  <!-- EXCHANGE SYSTEM -->
  <p class="section-title">🔄 Exchange System</p>
  <div class="card-container">

    <div class="card">
      <div class="card-icon icon-blue">🔍</div>
      <h3>Search Skills</h3>
      <p class="card-meta">Find people to swap with</p>
      <a href="search.php" class="btn-home">Search</a>
    </div>

    <div class="card">
      <div class="card-icon icon-gold">📥</div>
      <?php if($req['total'] > 0): ?>
        <span class="card-badge badge-gold"><?php echo $req['total']; ?></span>
      <?php endif; ?>
      <h3>Requests</h3>
      <p class="card-meta">Incoming &amp; sent</p>
      <a href="requests.php" class="btn-home">View</a>
    </div>

    <div class="card">
      <div class="card-icon icon-green">💌</div>
      <?php if($msg['total'] > 0): ?>
        <span class="card-badge"><?php echo $msg['total']; ?></span>
      <?php endif; ?>
      <h3>Messages</h3>
      <p class="card-meta">Chat with swappers</p>
      <a href="messages.php" class="btn-home">Chat inbox</a>
    </div>

  </div>

</div>

<?php include("footer.php"); ?>