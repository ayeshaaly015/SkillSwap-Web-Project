<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$me = $_SESSION['user_id'];

/* GET UNIQUE CHAT USERS */
$users = mysqli_query($conn,"
SELECT DISTINCT 
CASE 
    WHEN sender_id = '$me' THEN receiver_id
    ELSE sender_id
END as chat_user
FROM messages
WHERE sender_id='$me' OR receiver_id='$me'
");

include("header.php");
?>

<!-- NAV -->
<div style="padding:10px;">
    <a href="dashboard.php" class="btn-home">← Dashboard</a>
    <a href="requests.php" class="btn-home">🔄 Requests</a>
</div>

<div class="dash-wrap">

<h2>💬 Messages Inbox</h2>

<div class="card-container">

<?php while($u = mysqli_fetch_assoc($users)){ 

$user_id = $u['chat_user'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT full_name FROM users WHERE id='$user_id'
"));

/* 🔔 UNREAD COUNT */
$unread = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM messages 
WHERE sender_id='$user_id' 
AND receiver_id='$me' 
AND is_read=0
"));
?>

<a href="chat.php?user=<?php echo $user_id; ?>" style="text-decoration:none; color:inherit;">

<div class="card">

    <h3><?php echo $user['full_name']; ?></h3>

    <p>
        <?php echo $unread['total']; ?> New Messages
    </p>

    <span class="btn-home">Open Chat</span>

</div>

</a>

<?php } ?>

</div>

</div>

<?php include("footer.php"); ?>