<?php
include("db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$from_user = $_SESSION['user_id'];

/* ================= SAFE CHECK ================= */
if(!isset($_GET['exchange']) || empty($_GET['exchange'])){
    include("header.php");
    echo "
    <div class='form-container'>
        <h2>⚠ Invalid Request</h2>
        <p>Exchange ID missing. Please open review from completed requests.</p>
        <a href='dashboard.php' class='btn-primary'>← Go Back</a>
    </div>";
    include("footer.php");
    exit;
}

$exchange_id = $_GET['exchange'];

/* ================= GET EXCHANGE ================= */
$ex = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM exchanges WHERE id='$exchange_id'
"));

if(!$ex){
    include("header.php");
    echo "
    <div class='form-container'>
        <h2>⚠ Not Found</h2>
        <p>This exchange does not exist.</p>
        <a href='dashboard.php' class='btn-primary'>← Go Back</a>
    </div>";
    include("footer.php");
    exit;
}

if($ex['status'] != 'completed'){
    include("header.php");
    echo "
    <div class='form-container'>
        <h2>⚠ Review Not Allowed</h2>
        <p>You can only review completed exchanges.</p>
        <a href='requests.php' class='btn-primary'>← Back to Requests</a>
    </div>";
    include("footer.php");
    exit;
}

/* ================= USERS ================= */
$to_user = ($ex['sender_id'] == $from_user)
    ? $ex['receiver_id']
    : $ex['sender_id'];

$message = "";

/* ================= SUBMIT REVIEW ================= */
if(isset($_POST['submit'])){

    $rating = $_POST['rating'];
    $review = $_POST['review_text'];

    /* duplicate check */
    $check = mysqli_query($conn,"
    SELECT * FROM reviews
    WHERE exchange_id='$exchange_id'
    AND from_user='$from_user'
    ");

    if(mysqli_num_rows($check) > 0){
        $message = "⚠ You already submitted review.";
    }
    else {

        mysqli_query($conn,"
        INSERT INTO reviews(
            exchange_id,
            from_user,
            to_user,
            rating,
            review_text
        )
        VALUES(
            '$exchange_id',
            '$from_user',
            '$to_user',
            '$rating',
            '$review'
        )
        ");

        $message = "✅ Review submitted successfully!";
    }
}

/* ================= REVIEWS LIST ================= */
$reviews = mysqli_query($conn,"
SELECT reviews.*, users.full_name
FROM reviews
JOIN users ON users.id = reviews.from_user
WHERE reviews.to_user='$to_user'
ORDER BY reviews.id DESC
");

include("header.php");
?>

<div class="review-page">

    <!-- ================= FORM ================= -->
    <div class="form-container">

        <h2>⭐ Leave Review</h2>

        <?php if($message){ ?>
            <div class="success"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">

            <label>Rating</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>

            <label>Review</label>
            <textarea name="review_text" required></textarea>

            <button type="submit" name="submit" class="btn-primary">
                Submit Review
            </button>

        </form>

    </div>

   

</div>

<?php include("footer.php"); ?>