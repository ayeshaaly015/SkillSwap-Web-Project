<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: my_skills.php");
    exit;
}

$skill_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/* CHECK OWNERSHIP */
$query = mysqli_query($conn,"
SELECT * FROM skills 
WHERE id='$skill_id' AND user_id='$user_id'
");

if(mysqli_num_rows($query) > 0){

    /* STEP 1: delete related exchanges first */
    mysqli_query($conn,"
    DELETE FROM exchanges WHERE skill_id='$skill_id'
    ");

    /* STEP 2: delete skill */
    mysqli_query($conn,"
    DELETE FROM skills 
    WHERE id='$skill_id' AND user_id='$user_id'
    ");
}

header("Location: my_skills.php");
exit;
?>