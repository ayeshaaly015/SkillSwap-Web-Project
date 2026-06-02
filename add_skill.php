<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['add'])){

    mysqli_query($conn,"
    INSERT INTO skills(user_id,title,description,category,tags,availability)
    VALUES(
    '{$_SESSION['user_id']}',
    '{$_POST['title']}',
    '{$_POST['description']}',
    '{$_POST['category']}',
    '{$_POST['tags']}',
    '{$_POST['availability']}'
    )
    ");

    header("Location: my_skills.php");
}
?>

<?php include("header.php"); ?>
<!-- 🔥 NEW: TOP NAV BUTTON -->
<div style="padding:15px 20px;">
    <a href="dashboard.php" class="btn-home">← Dashboard</a>
</div>
<div class="form-container">

<h2>Add New Skill</h2>

<form method="POST">

<input type="text" name="title" placeholder="Skill Title">
<textarea name="description" placeholder="Description"></textarea>
<input type="text" name="category" placeholder="Category">
<input type="text" name="tags" placeholder="Tags">
<input type="text" name="availability" placeholder="Availability">

<button class="btn-home" name="add">Save Skill</button>

</form>

</div>

<?php include("footer.php"); ?>