<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* GET USER ID */
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

$profile_id = $_GET['id'];

/* USER INFO */
$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM users WHERE id='$profile_id'
"));

/* USER SKILLS */
$skills = mysqli_query($conn,"
SELECT * FROM skills WHERE user_id='$profile_id'
");

include("header.php");
?>

<div class="profile-wrap">

    <div class="profile-card-premium">

        <!-- TOP -->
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

        <!-- INFO -->
        <h2 class="name"><?php echo $user['full_name']; ?></h2>
        <p class="email"><?php echo $user['email']; ?></p>

        <!-- EXTRA INFO -->
        <div class="info-grid">

            <div class="info-card">
                <span>Bio</span>
                <p><?php echo !empty($user['bio']) ? $user['bio'] : 'No bio added'; ?></p>
            </div>

            <div class="info-card">
                <span>Location</span>
                <p><?php echo !empty($user['location']) ? $user['location'] : 'Not set'; ?></p>
            </div>

        </div>

        <!-- SKILLS SECTION -->
        <div style="padding:15px; text-align:left;">

            <h3 style="color:#1e3a8a; margin-bottom:10px;">Skills</h3>

            <?php if(mysqli_num_rows($skills) > 0){ ?>

                <?php while($s = mysqli_fetch_assoc($skills)){ ?>

                    <div style="
                        background:#f3f4f6;
                        padding:10px;
                        border-radius:8px;
                        margin-bottom:8px;
                    ">
                        <b><?php echo $s['title']; ?></b><br>
                        <small><?php echo $s['category']; ?></small>
                    </div>

                <?php } ?>

            <?php } else { ?>
                <p>No skills added</p>
            <?php } ?>

        </div>

        <!-- ACTION -->
        <div class="profile-buttons">

            <a href="search.php" class="btn-light">← Back</a>

            <a href="send_request.php?skill_id=<?php echo $s['id']; ?>&receiver=<?php echo $profile_id; ?>" 
   class="btn-primary">
   Request This Skill
</a>

        </div>

    </div>

</div>

<?php include("footer.php"); ?>