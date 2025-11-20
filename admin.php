<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];
if($user['role'] != 'admin'){ header("Location: dashboard.php"); exit; }
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>Admin Panel</h2>
    <div class="nav-links">
        <a href="admin_users.php">Manage Users</a>
        <a href="admin_bookings.php">Manage Bookings</a>
        <a href="admin_payments.php">View Payments</a>
        <a href="admin_reviews.php">View Reviews</a>
        <a href="logout.php">Logout</a>
    </div>
  </div>
</div>
<?php include('footer.php'); ?>
