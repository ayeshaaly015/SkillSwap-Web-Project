<?php
include("db.php");

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

$data = mysqli_query($conn,"SELECT * FROM skills WHERE user_id='$id'");

include("header.php");
?>

<!-- TOP HEADER -->
<div class="skills-header">

    <div>
        <h2 class="title">My Skills</h2>
        <p class="subtitle">Manage and showcase your expertise</p>
    </div>

    <div class="skills-actions">

        <a href="dashboard.php" class="btn-soft">← Dashboard</a>
       

    </div>

</div>

<!-- SKILLS GRID -->
<div class="skills-container">

<?php if(mysqli_num_rows($data) > 0){ ?>

    <?php while($row=mysqli_fetch_assoc($data)){ ?>

    <div class="skill-card">

    <div class="skill-head">
        <h3><?php echo $row['title']; ?></h3>
        <span class="badge"><?php echo $row['category']; ?></span>
    </div>

    <p class="desc">
        <?php echo substr($row['description'],0,90); ?>...
    </p>

    <div class="skill-footer">

        <span class="tag">
            <?php echo $row['availability']; ?>
        </span>

        <div class="actions">

            <a href="edit_skill.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                Edit
            </a>

            <a href="delete_skill.php?id=<?php echo $row['id']; ?>" 
               onclick="return confirm('Delete this skill?');"
               class="btn-delete">
                Delete
            </a>

        </div>

    </div>

</div>
    <?php } ?>

<?php } else { ?>

    <div class="empty">
        <h3>No Skills Added Yet</h3>
        <p>Start building your profile by adding your first skill</p>
        <br>
        <a href="add_skill.php" class="btn-primary btn-small">+ Add Skill</a>
    </div>

<?php } ?>

</div>

<?php include("footer.php"); ?>