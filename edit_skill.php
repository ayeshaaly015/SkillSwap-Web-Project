<?php
include("db.php");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM skills WHERE id='$id'"));

if(isset($_POST['update'])){

    mysqli_query($conn,"
    UPDATE skills SET
    title='{$_POST['title']}',
    description='{$_POST['description']}',
    category='{$_POST['category']}',
    tags='{$_POST['tags']}',
    availability='{$_POST['availability']}'
    WHERE id='$id'
    ");

    header("Location: my_skills.php");
}
?>

<?php include("header.php"); ?>

<div class="form-container">

<h2>Edit Skill</h2>

<form method="POST">

<input type="text" name="title" value="<?php echo $data['title']; ?>">

<textarea name="description"><?php echo $data['description']; ?></textarea>

<input type="text" name="category" value="<?php echo $data['category']; ?>">

<input type="text" name="tags" value="<?php echo $data['tags']; ?>">

<input type="text" name="availability" value="<?php echo $data['availability']; ?>">

<button class="btn-primary" name="update">Update</button>

</form>

</div>

<?php include("footer.php"); ?>