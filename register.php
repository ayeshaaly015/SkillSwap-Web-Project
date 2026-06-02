<?php include("header.php"); include("db.php"); ?>

<?php

$error = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($name == "" || $email == "" || $password == ""){
        $error = "All fields are required";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format";
    }
    elseif(strlen($password) < 8){
        $error = "Password must be 8+ characters";
    }
    elseif($password != $confirm){
        $error = "Passwords do not match";
    }
    else{

        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already exists";
        }
        else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            mysqli_query($conn,"INSERT INTO users(full_name,email,password)
            VALUES('$name','$email','$hash')");

            header("Location: login.php");
            exit;
        }
    }
}

?>

<div class="form-container">

<h2>Create Account</h2>

<?php if($error){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password">
</div>

<div class="form-group">
<label>Confirm Password</label>
<input type="password" name="confirm">
</div>

<button class="btn-primary" name="register">Register</button>

</form>

<!-- HOME BUTTON -->
<a href="index.php" class="btn-home">← Back to Home</a>

</div>

<?php include("footer.php"); ?>