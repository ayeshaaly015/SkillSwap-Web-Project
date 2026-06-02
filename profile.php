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

/* ⭐ RATING */
$rating = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT AVG(rating) as avg_rating,
COUNT(*) as total_reviews
FROM reviews
WHERE to_user='$id'
"));

include("header.php");
?>

<div class="profile-wrap">

    <div class="profile-card-premium">

        <!-- HEADER GRADIENT -->
        <div class="profile-topbar"></div>

        <!-- AVATAR -->
        <div class="avatar-box">

            <?php if(!empty($user['image'])){ ?>
                <img src="<?php echo $user['image']; ?>">
            <?php } else { ?>
                <div class="avatar-fallback">
                    <?php echo strtoupper(substr($user['full_name'],0,1)); ?>
                </div>
            <?php } ?>

        </div>

        <!-- NAME -->
        <h2 class="name"><?php echo $user['full_name']; ?></h2>
        <p class="email"><?php echo $user['email']; ?></p>

        <!-- ⭐ RATING SECTION -->
        <div class="rating-box">

            <div class="stars">
                ⭐ <?php echo round($rating['avg_rating'],1) ?? 0; ?>/5
            </div>

            <div class="review-count">
                (<?php echo $rating['total_reviews'] ?? 0; ?> Reviews)
            </div>

        </div>

<!-- ⭐ REVIEWS BUTTON -->
<div style="margin-top:10px;">
    <a href="reviews.php?user=<?php echo $user['id']; ?>" class="btn-review-btn">
        ⭐ View Reviews
    </a>
</div>
        <!-- INFO GRID -->
        <div class="info-grid">

            <div class="info-card">
                <span>Bio</span>
                <p>
                    <?php echo !empty($user['bio']) ? $user['bio'] : 'No bio added yet'; ?>
                </p>
            </div>

            <div class="info-card">
                <span>Location</span>
                <p>
                    <?php echo !empty($user['location']) ? $user['location'] : 'Not set'; ?>
                </p>
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="profile-buttons">

            <a href="dashboard.php" class="btn-light">← Dashboard</a>
            <a href="edit_profile.php" class="btn-main">Edit Profile</a>

        </div>

    </div>

</div>

<?php include("footer.php"); ?>