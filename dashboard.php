<?php include('db.php'); session_start(); include('header.php');
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];
?>
<div class="container page-hero">
  <div class="hero-inner">
    <div>
      <h1 class="hero-title">Dashboard</h1>
      <p>Welcome back, <?php echo htmlspecialchars($user['name']); ?> — manage your listings and bookings from here.</p>
    </div>
    <div>
      <a class="btn" href="houses.php">View Houses</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="form-container">
    <h2>Quick Actions</h2>
    <div class="nav-links">
        <a href="houses.php">Houses</a>
        <a href="rooms.php">Rooms</a>
        <a href="booking.php">My Bookings</a>
        <a href="payment.php">Payments</a>
        <a href="review.php">Reviews</a>
        <?php if($user['role']== 'owner'){ ?>
            <a href="houses.php">Manage Houses</a>
            <a href="rooms.php">Manage Rooms</a>
        <?php } ?>
        <?php if($user['role']== 'admin'){ ?>
            <a href="admin.php">Admin Panel</a>
        <?php } ?>
        <a href="logout.php">Logout</a>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
