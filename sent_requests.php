<?php
include("db.php");
session_start();

$id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT exchanges.*, skills.title 
FROM exchanges
JOIN skills ON exchanges.skill_id = skills.id
WHERE exchanges.sender_id='$id'
");

include("header.php");
?>

<h2>Sent Requests</h2>

<div class="card-container">

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>
<p>Status: <?php echo $row['status']; ?></p>

</div>

<?php } ?>

</div>

<?php include("footer.php"); ?>