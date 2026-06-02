<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include("header.php");

$keyword = "";
$category = "";
$location = "";

/* FIX: check submit button */
if(isset($_GET['btn_search'])){
    $keyword = $_GET['keyword'];
    $category = $_GET['category'];
    $location = $_GET['location'];
}

/* BASE QUERY */
$query = "
SELECT skills.*, users.full_name, users.location as user_location
FROM skills
JOIN users ON skills.user_id = users.id
WHERE 1=1
";

/* APPLY FILTERS ONLY IF SEARCH HAPPENED */
if($keyword != ""){
    $query .= " AND skills.title LIKE '%$keyword%'";
}
if($category != ""){
    $query .= " AND skills.category LIKE '%$category%'";
}
if($location != ""){
    $query .= " AND users.location LIKE '%$location%'";
}

$result = mysqli_query($conn, $query);
$count   = mysqli_num_rows($result);
?>

<style>
  /* ── Google Fonts ── */
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap');

  /* ── Design tokens ── */
  :root {
    --royal:        #2348C8;
    --royal-deep:   #162E8A;
    --royal-light:  #3B63E8;
    --royal-soft:   #EEF2FF;
    --grey-bg:      #F4F6FA;
    --grey-card:    #FFFFFF;
    --grey-border:  #DDE3F0;
    --grey-muted:   #8898BB;
    --text-main:    #111827;
    --text-sub:     #4B5A7A;
    --accent:       #F0C040;
    --shadow-sm:    0 2px 8px rgba(35,72,200,.10);
    --shadow-md:    0 8px 32px rgba(35,72,200,.14);
    --shadow-lg:    0 20px 56px rgba(35,72,200,.18);
    --radius:       14px;
    --radius-lg:    22px;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--grey-bg);
    font-family: 'DM Sans', sans-serif;
    color: var(--text-main);
    min-height: 100vh;
  }

  /* ── Page shell ── */
  .ss-page {
    max-width: 1160px;
    margin: 0 auto;
    padding: 0 24px 80px;
  }

  /* ── Top bar ── */
  .ss-topbar {
    display: flex;
    align-items: center;
    padding: 28px 0 0;
    gap: 16px;
  }

  .btn-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Sora', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--royal);
    background: var(--royal-soft);
    border: 1.5px solid var(--grey-border);
    padding: 9px 18px;
    border-radius: 40px;
    text-decoration: none;
    letter-spacing: .02em;
    transition: background .2s, box-shadow .2s, transform .15s;
  }
  .btn-home:hover {
    background: var(--royal);
    color: #fff;
    border-color: var(--royal);
    box-shadow: var(--shadow-sm);
    transform: translateY(-1px);
  }
  .btn-home svg { width:15px; height:15px; flex-shrink:0; }

  /* ── Hero banner ── */
  .ss-hero {
    position: relative;
    margin: 28px 0 36px;
    border-radius: var(--radius-lg);
    background: linear-gradient(135deg, var(--royal-deep) 0%, var(--royal) 55%, var(--royal-light) 100%);
    padding: 52px 52px 44px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
  }
  .ss-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 60% 80% at 85% 50%, rgba(255,255,255,.06) 0%, transparent 70%),
      radial-gradient(circle 220px at 10% 90%, rgba(240,192,64,.12) 0%, transparent 60%);
    pointer-events: none;
  }
  .ss-hero::after {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 280px; height: 280px;
    border-radius: 50%;
    border: 40px solid rgba(255,255,255,.05);
    pointer-events: none;
  }

  .ss-hero-label {
    font-family: 'Sora', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .ss-hero-label span {
    display: inline-block;
    width: 28px; height: 2px;
    background: var(--accent);
    border-radius: 2px;
  }

  .ss-hero h1 {
    font-family: 'Sora', sans-serif;
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 700;
    color: #fff;
    line-height: 1.18;
    max-width: 540px;
    position: relative;
  }

  .ss-hero-sub {
    margin-top: 12px;
    font-size: 15px;
    color: rgba(255,255,255,.72);
    font-weight: 400;
    max-width: 420px;
    line-height: 1.6;
    position: relative;
  }

  .ss-hero-badge {
    position: absolute;
    right: 52px; bottom: 44px;
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50px;
    padding: 10px 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Sora', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: #fff;
  }
  .ss-hero-badge svg { opacity:.9; }

  /* ── Search form card ── */
  .ss-search-card {
    background: var(--grey-card);
    border: 1px solid var(--grey-border);
    border-radius: var(--radius-lg);
    padding: 32px 36px;
    box-shadow: var(--shadow-sm);
    margin-bottom: 40px;
  }

  .ss-search-card h2 {
    font-family: 'Sora', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .ss-search-card h2 svg {
    color: var(--royal);
    flex-shrink: 0;
  }

  .search-form {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 14px;
    align-items: end;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
  }
  .form-group label {
    font-family: 'Sora', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--grey-muted);
  }

  .search-form input {
    height: 48px;
    border: 1.5px solid var(--grey-border);
    border-radius: 10px;
    padding: 0 16px 0 42px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14.5px;
    color: var(--text-main);
    background: var(--grey-bg);
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    width: 100%;
  }
  .search-form input::placeholder { color: var(--grey-muted); }
  .search-form input:focus {
    border-color: var(--royal);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(35,72,200,.10);
  }

  .input-wrap {
    position: relative;
  }
  .input-wrap svg {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--grey-muted);
    pointer-events: none;
    transition: color .2s;
  }
  .input-wrap:focus-within svg { color: var(--royal); }

  .btn-search {
    height: 48px;
    padding: 0 30px;
    background: var(--royal);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Sora', sans-serif;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 9px;
    letter-spacing: .02em;
    white-space: nowrap;
    transition: background .2s, transform .15s, box-shadow .2s;
    box-shadow: 0 4px 16px rgba(35,72,200,.28);
  }
  .btn-search:hover {
    background: var(--royal-deep);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(35,72,200,.36);
  }
  .btn-search:active { transform: translateY(0); }

  /* ── Results header ── */
  .ss-results-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
  }
  .ss-results-header h3 {
    font-family: 'Sora', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--text-main);
  }
  .ss-count-badge {
    background: var(--royal-soft);
    color: var(--royal);
    font-family: 'Sora', sans-serif;
    font-size: 12px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
    border: 1px solid rgba(35,72,200,.15);
  }

  /* ── Skill cards grid ── */
  .skills-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 22px;
  }

  .skill-card {
    background: var(--grey-card);
    border: 1px solid var(--grey-border);
    border-radius: var(--radius);
    padding: 26px 26px 22px;
    position: relative;
    overflow: hidden;
    transition: transform .22s cubic-bezier(.34,1.56,.64,1), box-shadow .22s;
    animation: cardIn .4s ease both;
  }
  .skill-card:nth-child(1)  { animation-delay: .05s }
  .skill-card:nth-child(2)  { animation-delay: .10s }
  .skill-card:nth-child(3)  { animation-delay: .15s }
  .skill-card:nth-child(4)  { animation-delay: .20s }
  .skill-card:nth-child(5)  { animation-delay: .25s }
  .skill-card:nth-child(6)  { animation-delay: .30s }

  @keyframes cardIn {
    from { opacity:0; transform: translateY(18px); }
    to   { opacity:1; transform: translateY(0); }
  }

  .skill-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--royal) 0%, var(--royal-light) 100%);
    opacity: 0;
    transition: opacity .22s;
  }
  .skill-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
  .skill-card:hover::before { opacity: 1; }

  .skill-card-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-family: 'Sora', sans-serif;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--royal);
    background: var(--royal-soft);
    padding: 4px 11px;
    border-radius: 20px;
    margin-bottom: 13px;
    border: 1px solid rgba(35,72,200,.12);
  }

  .skill-card h3 {
    font-family: 'Sora', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 10px;
    line-height: 1.3;
  }

  .skill-card p {
    font-size: 14px;
    color: var(--text-sub);
    line-height: 1.65;
    margin-bottom: 18px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .skill-card-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 13px 0 18px;
    border-top: 1px solid var(--grey-border);
    margin-bottom: 18px;
  }

  .meta-avatar {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--royal) 0%, var(--royal-light) 100%);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Sora', sans-serif;
    font-size: 13px; font-weight: 700;
    color: #fff;
    flex-shrink: 0;
  }

  .meta-info {
    display: flex; flex-direction: column; gap: 2px;
  }
  .meta-name {
    font-family: 'Sora', sans-serif;
    font-size: 13px; font-weight: 600;
    color: var(--text-main);
  }
  .meta-loc {
    font-size: 12px;
    color: var(--grey-muted);
    display: flex; align-items: center; gap: 4px;
  }
  .meta-loc svg { flex-shrink:0; }

  .btn-request {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    background: var(--royal);
    color: #fff;
    border-radius: 9px;
    font-family: 'Sora', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    letter-spacing: .02em;
    transition: background .2s, box-shadow .2s, transform .15s;
    box-shadow: 0 3px 12px rgba(35,72,200,.22);
  }
  .btn-request:hover {
    background: var(--royal-deep);
    box-shadow: 0 6px 20px rgba(35,72,200,.32);
    transform: translateY(-1px);
  }

  /* ── Empty state ── */
  .ss-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 70px 20px;
  }
  .ss-empty-icon {
    width: 72px; height: 72px;
    background: var(--royal-soft);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    font-size: 32px;
  }
  .ss-empty h4 {
    font-family: 'Sora', sans-serif;
    font-size: 18px; font-weight: 700;
    color: var(--text-main);
    margin-bottom: 8px;
  }
  .ss-empty p { font-size: 14px; color: var(--grey-muted); }

  /* ── Responsive ── */
  @media (max-width: 780px) {
    .search-form { grid-template-columns: 1fr; }
    .ss-hero { padding: 36px 28px 120px; }
    .ss-hero-badge { right: 28px; bottom: 28px; }
    .ss-search-card { padding: 24px 20px; }
    .btn-search { width: 100%; justify-content: center; }
  }
</style>

<div class="ss-page">

  <!-- TOP BAR -->
  <div class="ss-topbar">
    <a href="dashboard.php" class="btn-home">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10 12L6 8l4-4"/>
      </svg>
      Dashboard
    </a>
  </div>

  <!-- HERO BANNER -->
  <div class="ss-hero">
    <div class="ss-hero-label">
      <span></span>
      SkillSwap Directory
    </div>
    <h1>Discover &amp; Exchange Skills</h1>
    <p class="ss-hero-sub">Find talented people in your community. Learn something new, teach what you know.</p>
    <div class="ss-hero-badge">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
      </svg>
      Skills available 24/7
    </div>
  </div>

  <!-- SEARCH FORM -->
  <div class="ss-search-card">
    <h2>
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
      </svg>
      Filter Skills
    </h2>

    <form method="GET" class="search-form">

      <div class="form-group">
        <label>Keyword</label>
        <div class="input-wrap">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          </svg>
          <input type="text" name="keyword" placeholder="e.g. Web Design…"
                 value="<?php echo htmlspecialchars($keyword); ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Category</label>
        <div class="input-wrap">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h10M4 18h6"/>
          </svg>
          <input type="text" name="category" placeholder="e.g. Technology…"
                 value="<?php echo htmlspecialchars($category); ?>">
        </div>
      </div>

      <div class="form-group">
        <label>Location</label>
        <div class="input-wrap">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
            <circle cx="12" cy="9" r="2.5"/>
          </svg>
          <input type="text" name="location" placeholder="e.g. Lahore…"
                 value="<?php echo htmlspecialchars($location); ?>">
        </div>
      </div>

      <div class="form-group">
        <label>&nbsp;</label>
        <button name="btn_search" class="btn-search">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          </svg>
          Search
        </button>
      </div>

    </form>
  </div>

  <!-- RESULTS HEADER -->
  <div class="ss-results-header">
    <h3>Available Skills</h3>
    <span class="ss-count-badge"><?php echo $count; ?> result<?php echo $count != 1 ? 's' : ''; ?></span>
  </div>

  <!-- SKILL CARDS -->
  <div class="skills-container">

    <?php if($count > 0): ?>

      <?php while($row = mysqli_fetch_assoc($result)):
        $initials = strtoupper(substr($row['full_name'], 0, 1));
        $second   = strpos($row['full_name'], ' ') !== false
                    ? strtoupper(substr($row['full_name'], strpos($row['full_name'],' ')+1, 1))
                    : '';
      ?>

      <div class="skill-card">

        <?php if(!empty($row['category'])): ?>
        <div class="skill-card-tag">
          <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h10M4 18h6"/>
          </svg>
          <?php echo htmlspecialchars($row['category']); ?>
        </div>
        <?php endif; ?>

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars($row['description']); ?></p>

        <div class="skill-card-meta">
          <div class="meta-avatar"><?php echo $initials.$second; ?></div>
          <div class="meta-info">
            <span class="meta-name"><?php echo htmlspecialchars($row['full_name']); ?></span>
            <span class="meta-loc">
              <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                <circle cx="12" cy="9" r="2.5"/>
              </svg>
              <?php echo htmlspecialchars($row['user_location']); ?>
            </span>
          </div>
        </div>

        <a href="send_request.php?skill_id=<?php echo $row['id']; ?>&receiver=<?php echo $row['user_id']; ?>"
           class="btn-request">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
          </svg>
          Send Request
        </a>

      </div>

      <?php endwhile; ?>

    <?php else: ?>

      <div class="ss-empty">
        <div class="ss-empty-icon">😕</div>
        <h4>No skills found</h4>
        <p>Try adjusting your filters or search with a different keyword.</p>
      </div>

    <?php endif; ?>

  </div><!-- /.skills-container -->

</div><!-- /.ss-page -->

<?php include("footer.php"); ?>