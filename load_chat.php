<?php
include("db.php");
session_start();

$me = $_SESSION['user_id'];
$other = $_GET['user'];

$chat = mysqli_query($conn,"
SELECT * FROM messages
WHERE 
(sender_id='$me' AND receiver_id='$other')
OR 
(sender_id='$other' AND receiver_id='$me')
ORDER BY id ASC
");

while($m = mysqli_fetch_assoc($chat)){

    if($m['sender_id'] == $me){
        echo "<div class='msg me'>{$m['message']}</div>";
    } else {
        echo "<div class='msg other'>{$m['message']}</div>";
    }
}
?>