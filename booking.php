<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];

// Tenant booking
if ($user['role'] == 'tenant' && isset($_POST['book_room'])) {
    $room_id = $conn->real_escape_string($_POST['room_id']);
    $sql = "INSERT INTO Bookings(tenant_id,room_id,status) 
            VALUES('{$user['user_id']}','$room_id','pending')";
    if($conn->query($sql)){
        echo "<script>alert('Room Booking Request Sent!');</script>";
    } else {
        echo "<div class='container'><div class='form-container'>Error: ".$conn->error."</div></div>";
    }
}
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>Book a Room</h2>
    <?php if($user['role'] == 'tenant'){ ?>
    <form method="post">
        <label>Select Room</label>
        <select name="room_id" required>
            <option value="">--Choose--</option>
            <?php
            $sql = "SELECT r.*, h.title as house_title 
                    FROM Rooms r 
                    LEFT JOIN Houses h ON r.house_id=h.house_id 
                    WHERE r.status='available'";
            $res = $conn->query($sql);
            while($row=$res->fetch_assoc()){
                echo "<option value='".htmlspecialchars($row['room_id'])."'>".htmlspecialchars($row['house_title'])." - ".htmlspecialchars($row['room_type'])." (".htmlspecialchars($row['rent'])." BDT)</option>";
            }
            ?>
        </select>
        <button type="submit" name="book_room">Book</button>
    </form>
    <?php } ?>

    <h2>My Bookings</h2>
    <table class="data-table">
        <tr>
            <th>Room</th>
            <th>House</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php
        $sql = "SELECT b.*, r.room_type, h.title as house_title 
                FROM Bookings b 
                LEFT JOIN Rooms r ON b.room_id=r.room_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id 
                WHERE b.tenant_id={$user['user_id']}";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['room_type'])."</td>
                <td>".htmlspecialchars($row['house_title'])."</td>
                <td>".htmlspecialchars($row['booking_date'])."</td>
                <td>".htmlspecialchars($row['status'])."</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
