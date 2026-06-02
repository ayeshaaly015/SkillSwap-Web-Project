<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

/* mark as read */
mysqli_query($conn,"
UPDATE notifications 
SET is_read=1 
WHERE user_id='$id'
");

/* get notifications */
$data = mysqli_query($conn,"
SELECT * FROM notifications 
WHERE user_id='$id'
ORDER BY id DESC
");

include("header.php");
?>

<!-- NAV -->
<div style="padding:10px; display:flex; gap:10px;">
    <a href="dashboard.php" class="btn-home">← Dashboard</a>
    <a href="requests.php" class="btn-home">🔄 Requests</a>
    <a href="messages.php" class="btn-home">💬 Messages</a>
</div>

<div class="dash-wrap">

<h2>🔔 Notifications</h2>

<div class="card-container">

<?php while($n = mysqli_fetch_assoc($data)){ ?>

<?php
$link = "#";

/* 🔥 ROUTING LOGIC */
if($n['type'] == "request"){
    $link = "requests.php";
}
elseif($n['type'] == "message"){
    /* simple redirect to inbox */
    $link = "messages.php";
}
?>

<!-- CLICKABLE CARD -->
<a href="<?php echo $link; ?>" style="text-decoration:none; color:inherit;">

<div class="card">

    <p><?php echo $n['message']; ?></p>
    <small><?php echo $n['created_at']; ?></small>

</div>

</a>

<?php } ?>

</div>

</div>

<?php include("footer.php"); ?>