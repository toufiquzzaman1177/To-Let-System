<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') { header("Location: login.php"); exit; }

// Booking status update
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if($action == 'confirm'){
        $sql = "UPDATE Bookings SET status='confirmed' WHERE booking_id=$id";
        $conn->query($sql);
        $sql2 = "UPDATE Rooms SET status='booked' WHERE room_id=(SELECT room_id FROM Bookings WHERE booking_id=$id)";
        $conn->query($sql2);
    } elseif($action == 'cancel'){
        $sql = "UPDATE Bookings SET status='cancelled' WHERE booking_id=$id";
        $conn->query($sql);
    }
    header("Location: admin_bookings.php");
    exit;
}
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>All Bookings</h2>
    <table class="data-table">
        <tr>
            <th>Tenant</th>
            <th>House</th>
            <th>Room</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $sql = "SELECT b.*, u.name as tenant, h.title as house, r.room_type 
                FROM Bookings b 
                LEFT JOIN Users u ON b.tenant_id=u.user_id 
                LEFT JOIN Rooms r ON b.room_id=r.room_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id";
        $res = $conn->query($sql);
        while($row=$res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['tenant'])."</td>
                <td>".htmlspecialchars($row['house'])."</td>
                <td>".htmlspecialchars($row['room_type'])."</td>
                <td>".htmlspecialchars($row['booking_date'])."</td>
                <td>".htmlspecialchars($row['status'])."</td>
                <td>";
                if($row['status']=='pending'){
                    echo "<a href='admin_bookings.php?action=confirm&id=".htmlspecialchars($row['booking_id'])."'>Confirm</a> | 
                          <a href='admin_bookings.php?action=cancel&id=".htmlspecialchars($row['booking_id'])."'>Cancel</a>";
                }
            echo "</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
