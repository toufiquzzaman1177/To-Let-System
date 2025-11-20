<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') { header("Location: login.php"); exit; }
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>All Payments</h2>
    <table class="data-table">
        <tr>
            <th>Tenant</th>
            <th>House</th>
            <th>Room</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Date</th>
        </tr>
        <?php
        $sql = "SELECT p.*, u.name as tenant, h.title, r.room_type 
                FROM Payments p 
                LEFT JOIN Bookings b ON p.booking_id=b.booking_id 
                LEFT JOIN Users u ON b.tenant_id=u.user_id 
                LEFT JOIN Rooms r ON b.room_id=r.room_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id";
        $res = $conn->query($sql);
        while($row=$res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['tenant'])."</td>
                <td>".htmlspecialchars($row['title'])."</td>
                <td>".htmlspecialchars($row['room_type'])."</td>
                <td>".htmlspecialchars($row['amount'])." BDT</td>
                <td>".htmlspecialchars($row['method'])."</td>
                <td>".htmlspecialchars($row['payment_date'])."</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
