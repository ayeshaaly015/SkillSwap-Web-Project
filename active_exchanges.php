<?php
include("db.php");
session_start();

$id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT exchanges.*, users.full_name, skills.title
FROM exchanges
JOIN users ON exchanges.sender_id = users.id
JOIN skills ON exchanges.skill_id = skills.id
WHERE (exchanges.sender_id='$id' OR exchanges.receiver_id='$id')
AND exchanges.status='accepted'
");

include("header.php");
?>

<div class="page-header">
    <h2>🔄 Active Exchanges</h2>
</div>

<div class="card-container">

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<div class="card">

    <h3><?php echo $row['title']; ?></h3>
    <p>With: <?php echo $row['full_name']; ?></p>
    <p>Status: Active</p>

    <a href="chat.php?user=<?php echo $row['sender_id']; ?>" class="btn-home">
        Open Chat
    </a>

</div>

<?php } ?>

</div>

<?php include("footer.php"); ?>