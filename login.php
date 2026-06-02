<?php
include("db.php");

if(session_status()==PHP_SESSION_NONE){
    session_start();
}

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($q);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];

        header("Location: dashboard.php");
        exit;

    }else{
        $error = "Invalid email or password";
    }
}
?>

<?php include("header.php"); ?>

<div class="login-wrapper">

<div class="login-card">

<h2>Welcome Back</h2>
<p>Login to continue SkillSwap</p>

<?php if($error){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="form-group">
<label>Email</label>
<input type="email" name="email" placeholder="Enter your email">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter password">
</div>

<button class="btn-primary" name="login">Login</button>

</form>

<a href="register.php" class="link">Don't have an account? Register</a>

</div>

</div>

<?php include("footer.php"); ?>