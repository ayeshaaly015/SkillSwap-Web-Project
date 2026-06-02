<?php
include("db.php");
session_start();

$me = $_SESSION['user_id'];
$other = $_POST['user'];
$msg = $_POST['message'];

/* SAVE MESSAGE */
mysqli_query($conn,"
INSERT INTO messages(sender_id,receiver_id,message,is_read)
VALUES('$me','$other','$msg',0)
");

/* GET NAME */
$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT full_name FROM users WHERE id='$me'
"));

$name = $user['full_name'];

/* NOTIFICATION */
$notification = $name." sent you a message";

mysqli_query($conn,"
INSERT INTO notifications(user_id,type,message,is_read,created_at)
VALUES('$other','message','$notification',0,NOW())
");

echo "success";
?>