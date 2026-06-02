<?php
include("db.php");
session_start();

/* 🔒 LOGIN CHECK */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$sender = $_SESSION['user_id'];

/* 🔥 SAFE INPUT */
$receiver = isset($_GET['receiver']) ? intval($_GET['receiver']) : 0;
$skill_id = isset($_GET['skill_id']) ? intval($_GET['skill_id']) : 0;

/* ❌ INVALID REQUEST */
if($receiver == 0 || $skill_id == 0){
    header("Location: search.php");
    exit;
}

/* ❌ SELF REQUEST BLOCK */
if($sender == $receiver){
    header("Location: search.php");
    exit;
}

/* 🔍 GET SKILL INFO */
$skill = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT title FROM skills WHERE id='$skill_id'
"));

$skill_name = $skill['title'] ?? "Skill";

/* 🔄 CHECK DUPLICATE REQUEST */
$check = mysqli_query($conn,"
SELECT id FROM exchanges 
WHERE sender_id='$sender' 
AND receiver_id='$receiver' 
AND skill_id='$skill_id'
AND status IN ('pending','accepted')
LIMIT 1
");

if(mysqli_num_rows($check) == 0){

    /* ✅ INSERT EXCHANGE */
    mysqli_query($conn,"
    INSERT INTO exchanges(
        sender_id,
        receiver_id,
        skill_id,
        status,
        completed_by_sender,
        completed_by_receiver,
        created_at
    )
    VALUES(
        '$sender',
        '$receiver',
        '$skill_id',
        'pending',
        0,
        0,
        NOW()
    )
    ");

    /* 🔔 NOTIFICATION */
    $message = "New request for skill: ".$skill_name;

    mysqli_query($conn,"
    INSERT INTO notifications(
        user_id,
        type,
        message,
        is_read,
        created_at
    )
    VALUES(
        '$receiver',
        'request',
        '$message',
        0,
        NOW()
    )
    ");
}

/* 🔙 BACK TO SEARCH */
header("Location: search.php");
exit;
?>