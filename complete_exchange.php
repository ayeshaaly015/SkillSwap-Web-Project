<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    exit;
}

$user_id = $_SESSION['user_id'];
$exchange_id = $_GET['id'];

$exchange = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM exchanges
WHERE id='$exchange_id'
"));

if(!$exchange){
    die("Exchange not found");
}

/* Sender */
if($exchange['sender_id'] == $user_id){

    mysqli_query($conn,"
    UPDATE exchanges
    SET completed_by_sender=1
    WHERE id='$exchange_id'
    ");

}

/* Receiver */
elseif($exchange['receiver_id'] == $user_id){

    mysqli_query($conn,"
    UPDATE exchanges
    SET completed_by_receiver=1
    WHERE id='$exchange_id'
    ");

}

/* Check if both completed */
$updated = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM exchanges
WHERE id='$exchange_id'
"));

if(
    $updated['completed_by_sender']==1 &&
    $updated['completed_by_receiver']==1
){

    mysqli_query($conn,"
    UPDATE exchanges
    SET status='completed'
    WHERE id='$exchange_id'
    ");

}

header("Location: requests.php");
exit;
?>