<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['user'])){
    header("Location: dashboard.php");
    exit;
}

$user_id = $_GET['user'];

/* USER INFO */
$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users WHERE id='$user_id'
"));

/* REVIEWS */
$reviews = mysqli_query($conn,"
SELECT reviews.*, users.full_name
FROM reviews
JOIN users ON users.id = reviews.from_user
WHERE reviews.to_user='$user_id'
ORDER BY reviews.id DESC
");

include("header.php");
?>

<div class="review-page">

    <div class="form-container">
        <h2>⭐ Reviews of <?php echo $user['full_name']; ?></h2>
        <a href="profile.php" class="btn-primary">← Back</a>
    </div>

    <div class="review-list-box">

        <?php if(mysqli_num_rows($reviews)==0){ ?>
            <p>No reviews yet.</p>
        <?php } ?>

        <?php while($r=mysqli_fetch_assoc($reviews)){ ?>

        <div class="review-card">

            <b><?php echo $r['full_name']; ?></b><br>

            <?php echo str_repeat("⭐",$r['rating']); ?>

            <p><?php echo $r['review_text']; ?></p>

        </div>

        <?php } ?>

    </div>

</div>

<?php include("footer.php"); ?>