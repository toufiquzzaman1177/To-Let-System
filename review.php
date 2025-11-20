<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];

// Tenant add review
if ($user['role'] == 'tenant' && isset($_POST['add_review'])) {
    $house_id = $conn->real_escape_string($_POST['house_id']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    $sql = "INSERT INTO Reviews(tenant_id,house_id,rating,comment) 
            VALUES('{$user['user_id']}','$house_id','$rating','$comment')";
    if($conn->query($sql)){
        echo "<script>alert('Review Submitted!');</script>";
    } else {
        echo "<div class='container'><div class='form-container'>Error: ".$conn->error."</div></div>";
    }
}
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>Give Review</h2>
    <?php if($user['role'] == 'tenant'){ ?>
    <form method="post">
        <label>Select House</label>
        <select name="house_id" required>
            <option value="">--Choose--</option>
            <?php
            $sql = "SELECT DISTINCT h.house_id, h.title 
                    FROM Houses h 
                    JOIN Rooms r ON h.house_id=r.house_id 
                    JOIN Bookings b ON r.room_id=b.room_id 
                    WHERE b.tenant_id={$user['user_id']} AND b.status='confirmed'";
            $res = $conn->query($sql);
            while($row=$res->fetch_assoc()){
                echo "<option value='".htmlspecialchars($row['house_id'])."'>".htmlspecialchars($row['title'])."</option>";
            }
            ?>
        </select>
        <select name="rating" required>
            <option value="">--Rating--</option>
            <option value="1">⭐</option>
            <option value="2">⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
        </select>
        <textarea name="comment" placeholder="Your Comment"></textarea>
        <button type="submit" name="add_review">Submit Review</button>
    </form>
    <?php } ?>

    <h2>All Reviews</h2>
    <table class="data-table">
        <tr>
            <th>House</th>
            <th>Tenant</th>
            <th>Rating</th>
            <th>Comment</th>
            <th>Date</th>
        </tr>
        <?php
        $sql = "SELECT r.*, u.name as tenant_name, h.title as house_title 
                FROM Reviews r 
                LEFT JOIN Users u ON r.tenant_id=u.user_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id 
                ORDER BY r.created_at DESC";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['house_title'])."</td>
                <td>".htmlspecialchars($row['tenant_name'])."</td>
                <td>".htmlspecialchars($row['rating'])."⭐</td>
                <td>".htmlspecialchars($row['comment'])."</td>
                <td>".htmlspecialchars($row['created_at'])."</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
