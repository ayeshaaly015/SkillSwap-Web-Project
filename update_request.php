<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    exit;
}

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn,"
UPDATE exchanges 
SET status='$status' 
WHERE id='$id'
");

echo "success";
?>