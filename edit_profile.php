<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users WHERE id='$id'
"));

if(isset($_POST['update'])){

    $bio = $_POST['bio'];
    $location = $_POST['location'];

    $image = $user['image']; // default old image

    /* ================= IMAGE UPLOAD SAFE CHECK ================= */
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = "uploads/" . $fileName;

        // move file
        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)){
            $image = $targetPath;
        }
    }

    /* ================= UPDATE QUERY ================= */
    mysqli_query($conn,"
        UPDATE users SET 
        bio='$bio',
        location='$location',
        image='$image'
        WHERE id='$id'
    ");

    header("Location: profile.php");
    exit;
}

include("header.php");
?>

<div class="form-container">

<h2>Edit Profile</h2>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="image">

<textarea name="bio" placeholder="Bio"><?php echo $user['bio']; ?></textarea>

<input type="text" name="location" placeholder="Location"
value="<?php echo $user['location']; ?>">

<button class="btn-primary" name="update">Update Profile</button>

</form>

<a href="profile.php" class="btn-home">Back</a>

</div>

<?php include("footer.php"); ?>