<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$me = $_SESSION['user_id'];
$other = $_GET['user'];

/* GET USER INFO */
$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users WHERE id='$other'
"));

/* 🔥 MARK AS READ (IMPORTANT) */
mysqli_query($conn,"
UPDATE messages 
SET is_read=1 
WHERE sender_id='$other' 
AND receiver_id='$me'
");

include("header.php");
?>

<!-- NAVIGATION -->
<div style="padding:10px; display:flex; gap:10px;">
    <a href="dashboard.php" class="btn-home">← Dashboard</a>
    <a href="messages.php" class="btn-home">💬 Inbox</a>
    <a href="requests.php" class="btn-home">🔄 Requests</a>
</div>

<div class="chat-container">

<h2>💬 Chat with <?php echo $user['full_name']; ?></h2>

<!-- CHAT BOX -->
<div id="chatBox" class="chat-box"></div>

<!-- INPUT -->
<div class="chat-form">
    <input type="text" id="msg" placeholder="Type message...">
    <button onclick="sendMessage()">Send</button>
</div>

</div>

<script>

/* LOAD CHAT MESSAGES */
function loadChat(){

    var xhr = new XMLHttpRequest();
    xhr.open("GET","load_chat.php?user=<?php echo $other; ?>",true);

    xhr.onload = function(){
        document.getElementById("chatBox").innerHTML = this.responseText;
        document.getElementById("chatBox").scrollTop = document.getElementById("chatBox").scrollHeight;
    };

    xhr.send();
}

/* SEND MESSAGE */
function sendMessage(){

    var msg = document.getElementById("msg").value;

    if(msg.trim() == "") return;

    var xhr = new XMLHttpRequest();
    xhr.open("POST","send_message.php",true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");

    xhr.onload = function(){
        document.getElementById("msg").value = "";
        loadChat();
    };

    xhr.send("message="+encodeURIComponent(msg)+"&user=<?php echo $other; ?>");
}

/* REAL TIME AUTO REFRESH */
setInterval(loadChat, 2000);

/* INITIAL LOAD */
loadChat();

</script>

<?php include("footer.php"); ?>