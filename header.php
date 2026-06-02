<?php
if(session_status()==PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>SkillSwap</title>

<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="main-content">

<div class="container nav-content">

<div class="logo">
    <a href="index.php" class="logo-link">
        <img src="images/sx-exchnage-logo.jpeg" alt="SX Exchange logo" class="site-logo">
    </a>
</div>

<div class="nav-links">

<a href="index.php">Home</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="logout.php" class="btn btn-login">Logout</a>

<?php }else{ ?>

<a href="login.php" class="btn btn-login">Login</a>
<a href="register.php" class="btn btn-register">Register</a>

<?php } ?>

</div>

</div>

</nav>