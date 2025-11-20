<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];

// Tenant Payment
if ($user['role'] == 'tenant' && isset($_POST['make_payment'])) {
    $booking_id = $conn->real_escape_string($_POST['booking_id']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $method = $conn->real_escape_string($_POST['method']);

    $sql = "INSERT INTO Payments(booking_id,amount,method) 
            VALUES('$booking_id','$amount','$method')";
    if($conn->query($sql)){
        echo "<script>alert('Payment Successful!');</script>";
    } else {
        echo "<div class='container'><div class='form-container'>Error: ".$conn->error."</div></div>";
    }
}
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>Make a Payment</h2>
    <?php if($user['role'] == 'tenant'){ ?>
    <form method="post">
        <label>Select Booking</label>
        <select name="booking_id" required>
            <option value="">--Choose--</option>
            <?php
            $sql = "SELECT b.booking_id, h.title, r.room_type, r.rent 
                    FROM Bookings b 
                    LEFT JOIN Rooms r ON b.room_id=r.room_id 
                    LEFT JOIN Houses h ON r.house_id=h.house_id 
                    WHERE b.tenant_id={$user['user_id']} AND b.status='confirmed'";
            $res = $conn->query($sql);
            while($row=$res->fetch_assoc()){
                echo "<option value='".htmlspecialchars($row['booking_id'])."'>".htmlspecialchars($row['title'])." - ".htmlspecialchars($row['room_type'])." (".htmlspecialchars($row['rent'])." BDT)</option>";
            }
            ?>
        </select>
        <input type="number" name="amount" placeholder="Amount" required>
        <select name="method" required>
            <option value="cash">Cash</option>
            <option value="bkash">Bkash</option>
            <option value="nagad">Nagad</option>
            <option value="bank">Bank Transfer</option>
        </select>
        <button type="submit" name="make_payment">Pay</button>
    </form>
    <?php } ?>

    <h2>My Payments</h2>
    <table class="data-table">
        <tr>
            <th>Booking</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Date</th>
        </tr>
        <?php
        $sql = "SELECT p.*, h.title, r.room_type 
                FROM Payments p 
                LEFT JOIN Bookings b ON p.booking_id=b.booking_id 
                LEFT JOIN Rooms r ON b.room_id=r.room_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id 
                WHERE b.tenant_id={$user['user_id']}";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['title'])." - ".htmlspecialchars($row['room_type'])."</td>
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
