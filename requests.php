<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

/* RECEIVED */
$received = mysqli_query($conn,"
SELECT exchanges.*, users.full_name, skills.title
FROM exchanges
JOIN users ON exchanges.sender_id = users.id
JOIN skills ON exchanges.skill_id = skills.id
WHERE exchanges.receiver_id='$id'
ORDER BY exchanges.id DESC
");

/* SENT */
$sent = mysqli_query($conn,"
SELECT exchanges.*, users.full_name, skills.title
FROM exchanges
JOIN users ON exchanges.receiver_id = users.id
JOIN skills ON exchanges.skill_id = skills.id
WHERE exchanges.sender_id='$id'
ORDER BY exchanges.id DESC
");

include("header.php");
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap');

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
  --green:        #16A34A;
  --green-soft:   #DCFCE7;
  --orange:       #D97706;
  --orange-soft:  #FEF3C7;
  --red:          #DC2626;
  --red-soft:     #FEE2E2;
  --shadow-sm:    0 2px 8px rgba(35,72,200,.10);
  --shadow-md:    0 8px 32px rgba(35,72,200,.14);
  --shadow-lg:    0 20px 56px rgba(35,72,200,.18);
  --radius:       14px;
  --radius-lg:    22px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--grey-bg); font-family: 'DM Sans', sans-serif; color: var(--text-main); }

/* ── PAGE SHELL ── */
.ec-page { max-width: 1100px; margin: 0 auto; padding: 0 24px 80px; }

/* ── TOP BAR ── */
.ec-topbar { display: flex; align-items: center; gap: 12px; padding: 28px 0 0; flex-wrap: wrap; }

.btn-home {
  display: inline-flex; align-items: center; gap: 7px;
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  color: var(--royal); background: var(--royal-soft);
  border: 1.5px solid var(--grey-border); padding: 9px 18px;
  border-radius: 40px; text-decoration: none; letter-spacing: .02em;
  transition: background .2s, color .2s, box-shadow .2s, transform .15s;
}
.btn-home:hover {
  background: var(--royal); color: #fff; border-color: var(--royal);
  box-shadow: var(--shadow-sm); transform: translateY(-1px);
}

/* ── HERO ── */
.ec-hero {
  position: relative; margin: 28px 0 32px;
  border-radius: var(--radius-lg);
  background: linear-gradient(135deg, var(--royal-deep) 0%, var(--royal) 55%, var(--royal-light) 100%);
  padding: 48px 52px 44px; overflow: hidden;
  box-shadow: var(--shadow-lg);
}
.ec-hero::before {
  content: '';
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse 60% 80% at 85% 50%, rgba(255,255,255,.06) 0%, transparent 70%),
    radial-gradient(circle 200px at 8% 90%, rgba(240,192,64,.13) 0%, transparent 60%);
  pointer-events: none;
}
.ec-hero::after {
  content: ''; position: absolute;
  right: -50px; top: -50px; width: 300px; height: 300px;
  border-radius: 50%; border: 50px solid rgba(255,255,255,.045);
  pointer-events: none;
}
.ec-hero-eyebrow {
  font-family: 'Sora', sans-serif; font-size: 11px; font-weight: 700;
  letter-spacing: .14em; text-transform: uppercase; color: var(--accent);
  margin-bottom: 14px; display: flex; align-items: center; gap: 8px; position: relative;
}
.ec-hero-eyebrow span { display: inline-block; width: 28px; height: 2px; background: var(--accent); border-radius: 2px; }
.ec-hero h1 {
  font-family: 'Sora', sans-serif;
  font-size: clamp(26px, 3.5vw, 38px); font-weight: 700;
  color: #fff; line-height: 1.18; max-width: 500px; position: relative;
}
.ec-hero-sub {
  margin-top: 10px; font-size: 15px; color: rgba(255,255,255,.70);
  max-width: 380px; line-height: 1.6; position: relative;
}
.ec-hero-pills {
  position: absolute; right: 52px; top: 50%; transform: translateY(-50%);
  display: flex; flex-direction: column; gap: 10px;
}
.ec-hero-pill {
  background: rgba(255,255,255,.13); backdrop-filter: blur(8px);
  border: 1px solid rgba(255,255,255,.18);
  border-radius: 40px; padding: 9px 20px;
  font-family: 'Sora', sans-serif; font-size: 12.5px; font-weight: 600;
  color: #fff; display: flex; align-items: center; gap: 8px; white-space: nowrap;
}

/* ── TAB BAR ── */
.ec-tabs {
  display: flex; align-items: center; gap: 6px;
  background: var(--grey-card); border: 1px solid var(--grey-border);
  border-radius: 50px; padding: 5px; width: fit-content;
  margin-bottom: 36px; box-shadow: var(--shadow-sm);
}
.ec-tab {
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  padding: 9px 22px; border-radius: 40px; border: none;
  background: transparent; color: var(--grey-muted); cursor: pointer;
  transition: background .2s, color .2s, box-shadow .2s;
  letter-spacing: .02em;
}
.ec-tab:hover { color: var(--royal); background: var(--royal-soft); }
.ec-tab.active {
  background: var(--royal); color: #fff;
  box-shadow: 0 4px 14px rgba(35,72,200,.28);
}

/* ── SECTION HEADER ── */
.ec-section-head {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 18px; padding-bottom: 14px;
  border-bottom: 2px solid var(--grey-border);
}
.ec-section-head h3 {
  font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700;
  color: var(--text-main); display: flex; align-items: center; gap: 9px;
}
.ec-section-head h3 .section-icon {
  width: 34px; height: 34px; border-radius: 9px;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
}
.section-icon.recv { background: var(--royal-soft); }
.section-icon.sent { background: #F0FDF4; }

/* ── REQUEST CARDS ── */
.request-container { display: flex; flex-direction: column; gap: 14px; margin-bottom: 44px; }

.request-card {
  background: var(--grey-card); border: 1px solid var(--grey-border);
  border-radius: var(--radius); padding: 22px 24px;
  display: flex; align-items: center; justify-content: space-between;
  gap: 20px; flex-wrap: wrap;
  position: relative; overflow: hidden;
  transition: transform .2s cubic-bezier(.34,1.56,.64,1), box-shadow .2s;
  animation: cardIn .35s ease both;
}
.request-card::before {
  content: ''; position: absolute; left: 0; top: 0; bottom: 0;
  width: 4px; border-radius: 4px 0 0 4px;
  background: var(--grey-border);
  transition: background .2s;
}
.request-card.pending::before  { background: var(--orange); }
.request-card.accepted::before { background: var(--royal); }
.request-card.completed::before{ background: var(--green); }
.request-card.rejected::before { background: var(--red); }

.request-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

@keyframes cardIn {
  from { opacity:0; transform: translateY(14px); }
  to   { opacity:1; transform: translateY(0); }
}
.request-card:nth-child(1) { animation-delay:.04s }
.request-card:nth-child(2) { animation-delay:.08s }
.request-card:nth-child(3) { animation-delay:.12s }
.request-card:nth-child(4) { animation-delay:.16s }
.request-card:nth-child(5) { animation-delay:.20s }

/* Card left section */
.card-left { display: flex; align-items: center; gap: 16px; min-width: 0; }

.card-avatar {
  width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
  background: linear-gradient(135deg, var(--royal) 0%, var(--royal-light) 100%);
  display: flex; align-items: center; justify-content: center;
  font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700; color: #fff;
}

.card-info { min-width: 0; }
.card-name {
  font-family: 'Sora', sans-serif; font-size: 14.5px; font-weight: 700;
  color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.card-skill {
  font-size: 13px; color: var(--text-sub); margin-top: 3px;
  display: flex; align-items: center; gap: 5px;
}
.card-skill svg { flex-shrink:0; color: var(--grey-muted); }

/* Status badge */
.status-badge {
  display: inline-flex; align-items: center; gap: 5px;
  font-family: 'Sora', sans-serif; font-size: 11px; font-weight: 700;
  letter-spacing: .06em; text-transform: uppercase;
  padding: 4px 11px; border-radius: 20px; margin-top: 7px; width: fit-content;
}
.status-badge.pending  { background: var(--orange-soft); color: var(--orange); }
.status-badge.accepted { background: var(--royal-soft);  color: var(--royal); }
.status-badge.completed{ background: var(--green-soft);  color: var(--green); }
.status-badge.rejected { background: var(--red-soft);    color: var(--red); }

/* ── ACTION BUTTONS ── */
.req-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex-shrink: 0; }

.btn-accept, .btn-reject {
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  padding: 9px 20px; border-radius: 9px; border: none; cursor: pointer;
  display: inline-flex; align-items: center; gap: 7px; letter-spacing: .02em;
  transition: background .2s, transform .15s, box-shadow .2s;
}
.btn-accept {
  background: var(--royal); color: #fff;
  box-shadow: 0 3px 12px rgba(35,72,200,.25);
}
.btn-accept:hover { background: var(--royal-deep); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(35,72,200,.35); }

.btn-reject {
  background: var(--red-soft); color: var(--red);
  border: 1.5px solid rgba(220,38,38,.15);
}
.btn-reject:hover { background: var(--red); color: #fff; transform: translateY(-1px); }

.btn-chat {
  display: inline-flex; align-items: center; gap: 7px;
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  color: var(--royal); background: var(--royal-soft);
  border: 1.5px solid rgba(35,72,200,.18); padding: 9px 18px;
  border-radius: 9px; text-decoration: none; letter-spacing: .02em;
  transition: background .2s, color .2s, transform .15s, box-shadow .2s;
}
.btn-chat:hover {
  background: var(--royal); color: #fff;
  box-shadow: var(--shadow-sm); transform: translateY(-1px);
}

.btn-complete {
  display: inline-flex; align-items: center; gap: 7px;
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  color: var(--green); background: var(--green-soft);
  border: 1.5px solid rgba(22,163,74,.20); padding: 9px 18px;
  border-radius: 9px; text-decoration: none; letter-spacing: .02em;
  transition: background .2s, color .2s, transform .15s;
}
.btn-complete:hover { background: var(--green); color: #fff; transform: translateY(-1px); }

.btn-review {
  display: inline-flex; align-items: center; gap: 7px;
  font-family: 'Sora', sans-serif; font-size: 13px; font-weight: 600;
  color: var(--orange); background: var(--orange-soft);
  border: 1.5px solid rgba(217,119,6,.20); padding: 9px 18px;
  border-radius: 9px; text-decoration: none; letter-spacing: .02em;
  transition: background .2s, color .2s, transform .15s;
}
.btn-review:hover { background: var(--orange); color: #fff; transform: translateY(-1px); }

.waiting-badge {
  display: inline-flex; align-items: center; gap: 6px;
  font-family: 'Sora', sans-serif; font-size: 12px; font-weight: 600;
  color: var(--orange); background: var(--orange-soft);
  border: 1px solid rgba(217,119,6,.18); padding: 8px 16px; border-radius: 9px;
}
.completed-badge {
  display: inline-flex; align-items: center; gap: 6px;
  font-family: 'Sora', sans-serif; font-size: 12px; font-weight: 600;
  color: var(--green); background: var(--green-soft);
  border: 1px solid rgba(22,163,74,.18); padding: 8px 16px; border-radius: 9px;
}

/* ── DIVIDER ── */
.ec-divider { height: 1px; background: var(--grey-border); margin: 8px 0 36px; }

/* ── EMPTY STATE ── */
.ec-empty {
  text-align: center; padding: 52px 20px;
  background: var(--grey-card); border: 1px solid var(--grey-border);
  border-radius: var(--radius);
}
.ec-empty-icon {
  width: 60px; height: 60px; background: var(--royal-soft);
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  margin: 0 auto 14px; font-size: 26px;
}
.ec-empty h4 { font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; margin-bottom: 6px; }
.ec-empty p  { font-size: 14px; color: var(--grey-muted); }

/* ── RESPONSIVE ── */
@media(max-width:720px){
  .ec-hero { padding: 36px 24px 140px; }
  .ec-hero-pills { position: static; transform: none; margin-top: 24px; flex-direction: row; flex-wrap: wrap; }
  .ec-tabs { width: 100%; justify-content: center; }
  .request-card { flex-direction: column; align-items: flex-start; }
  .req-actions { width: 100%; }
}
</style>

<div class="ec-page">

  <!-- TOP BAR -->
  <div class="ec-topbar">
    <a href="dashboard.php" class="btn-home">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
      Dashboard
    </a>
    <a href="messages.php" class="btn-home">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      Messages
    </a>
  </div>

  <!-- HERO -->
  <div class="ec-hero">
    <div class="ec-hero-eyebrow"><span></span> SkillSwap</div>
    <h1>Exchange Center</h1>
    <p class="ec-hero-sub">Track every skill swap — from first request to completed exchange.</p>
   
  </div>

  <!-- TAB BAR -->
  <div class="ec-tabs">
    <button class="ec-tab active" onclick="showTab('all',this)">All</button>
    <button class="ec-tab" onclick="showTab('pending',this)">Pending</button>
    <button class="ec-tab" onclick="showTab('accepted',this)">Active</button>
    <button class="ec-tab" onclick="showTab('completed',this)">Completed</button>
  </div>

  <!-- ===== RECEIVED ===== -->
  <div class="ec-section-head">
    <h3>
      <span class="section-icon recv">📩</span>
      Received Requests
    </h3>
  </div>

  <div class="request-container" id="received">
  <?php
  $recv_rows = [];
  while($row = mysqli_fetch_assoc($received)) $recv_rows[] = $row;

  if(count($recv_rows) > 0):
    foreach($recv_rows as $row):
      $init = strtoupper(substr($row['full_name'],0,1));
      $pos  = strpos($row['full_name'],' ');
      $init .= $pos !== false ? strtoupper(substr($row['full_name'],$pos+1,1)) : '';
  ?>

  <div class="request-card tab-item <?php echo $row['status']; ?>">

    <div class="card-left">
      <div class="card-avatar"><?php echo $init; ?></div>
      <div class="card-info">
        <div class="card-name"><?php echo htmlspecialchars($row['full_name']); ?></div>
        <div class="card-skill">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h10M4 18h6"/></svg>
          <?php echo htmlspecialchars($row['title']); ?>
        </div>
        <span class="status-badge <?php echo $row['status']; ?>">
          <?php
            $dot = ['pending'=>'🟠','accepted'=>'🔵','completed'=>'🟢','rejected'=>'🔴'];
            echo ($dot[$row['status']] ?? '⚪') . ' ' . ucfirst($row['status']);
          ?>
        </span>
      </div>
    </div>

    <div class="req-actions">

      <?php if($row['status']=='pending'): ?>
        <button onclick="updateRequest(<?php echo $row['id']; ?>,'accepted')" class="btn-accept">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
          Accept
        </button>
        <button onclick="updateRequest(<?php echo $row['id']; ?>,'rejected')" class="btn-reject">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          Reject
        </button>
      <?php endif; ?>

      <?php if($row['status']=='accepted'): ?>
        <a href="chat.php?user=<?php echo $row['sender_id']; ?>" class="btn-chat">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          Chat
        </a>
        <?php if($row['completed_by_receiver']==0): ?>
          <a href="complete_exchange.php?id=<?php echo $row['id']; ?>" class="btn-complete">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            Complete
          </a>
        <?php else: ?>
          <span class="waiting-badge">⏳ Waiting for other user</span>
        <?php endif; ?>
      <?php endif; ?>

      <?php if($row['status']=='completed'): ?>
        <span class="completed-badge">✅ Completed</span>
        <a href="review.php?exchange=<?php echo $row['id']; ?>" class="btn-review">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          Review
        </a>
      <?php endif; ?>

      <?php if($row['status']=='rejected'): ?>
        <span class="status-badge rejected">🔴 Rejected</span>
      <?php endif; ?>

    </div>
  </div>

  <?php endforeach; else: ?>
  <div class="ec-empty">
    <div class="ec-empty-icon">📭</div>
    <h4>No received requests yet</h4>
    <p>When someone sends you a skill request, it'll appear here.</p>
  </div>
  <?php endif; ?>
  </div><!-- /#received -->

  <div class="ec-divider"></div>

  <!-- ===== SENT ===== -->
  <div class="ec-section-head">
    <h3>
      <span class="section-icon sent">📤</span>
      Sent Requests
    </h3>
  </div>

  <div class="request-container">
  <?php
  $sent_rows = [];
  while($row = mysqli_fetch_assoc($sent)) $sent_rows[] = $row;

  if(count($sent_rows) > 0):
    foreach($sent_rows as $row):
      $init = strtoupper(substr($row['full_name'],0,1));
      $pos  = strpos($row['full_name'],' ');
      $init .= $pos !== false ? strtoupper(substr($row['full_name'],$pos+1,1)) : '';
  ?>

  <div class="request-card tab-item <?php echo $row['status']; ?>">

    <div class="card-left">
      <div class="card-avatar"><?php echo $init; ?></div>
      <div class="card-info">
        <div class="card-name">To: <?php echo htmlspecialchars($row['full_name']); ?></div>
        <div class="card-skill">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h10M4 18h6"/></svg>
          <?php echo htmlspecialchars($row['title']); ?>
        </div>
        <span class="status-badge <?php echo $row['status']; ?>">
          <?php
            echo ($dot[$row['status']] ?? '⚪') . ' ' . ucfirst($row['status']);
          ?>
        </span>
      </div>
    </div>

    <div class="req-actions">

      <?php if($row['status']=='pending'): ?>
        <span class="waiting-badge">⏳ Awaiting Response</span>
      <?php endif; ?>

      <?php if($row['status']=='accepted'): ?>
        <a href="chat.php?user=<?php echo $row['receiver_id']; ?>" class="btn-chat">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          Chat
        </a>
        <?php if($row['completed_by_sender']==0): ?>
          <a href="complete_exchange.php?id=<?php echo $row['id']; ?>" class="btn-complete">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            Complete
          </a>
        <?php else: ?>
          <span class="waiting-badge">⏳ Waiting for other user</span>
        <?php endif; ?>
      <?php endif; ?>

      <?php if($row['status']=='completed'): ?>
        <span class="completed-badge">✅ Completed</span>
        <a href="review.php?exchange=<?php echo $row['id']; ?>" class="btn-review">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          Review
        </a>
      <?php endif; ?>

      <?php if($row['status']=='rejected'): ?>
        <span class="status-badge rejected">🔴 Rejected</span>
      <?php endif; ?>

    </div>
  </div>

  <?php endforeach; else: ?>
  <div class="ec-empty">
    <div class="ec-empty-icon">📤</div>
    <h4>No sent requests yet</h4>
    <p>Find a skill you need and send your first request!</p>
  </div>
  <?php endif; ?>
  </div><!-- /.request-container -->

</div><!-- /.ec-page -->

<!-- ===== JS ===== -->
<script>
function updateRequest(id, status){
  var xhr = new XMLHttpRequest();
  xhr.open("POST","update_request.php",true);
  xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
  xhr.onload = function(){
    if(this.responseText.trim()==="success"){ location.reload(); }
  };
  xhr.send("id="+id+"&status="+status);
}

function showTab(tab, btn){
  document.querySelectorAll('.ec-tab').forEach(b => b.classList.remove('active'));
  if(btn) btn.classList.add('active');

  document.querySelectorAll('.tab-item').forEach(item => {
    item.style.display = (tab === 'all' || item.classList.contains(tab)) ? 'flex' : 'none';
  });
}
</script>

<?php include("footer.php"); ?>