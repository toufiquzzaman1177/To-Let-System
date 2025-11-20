<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>ToLet System</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <div class="logo">
      <a href="dashboard.php">ToLet<span class="accent">System</span></a>
    </div>

    <nav class="main-nav">
      <a href="dashboard.php">Home</a>
      <a href="houses.php">Houses</a>
      <a href="rooms.php">Rooms</a>
      <a href="booking.php">Bookings</a>
      <a href="payment.php">Payments</a>
      <a href="review.php">Reviews</a>
      <?php if(isset($_SESSION['user']) && $_SESSION['user']['role']=='admin'){ echo '<a href="admin.php">Admin</a>'; } ?>
    </nav>

    <div class="header-right">
      <?php if(isset($_SESSION['user'])){ ?>
        <span class="user-name">Hello, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
        <a class="btn small" href="logout.php">Logout</a>
      <?php } else { ?>
        <a class="btn small" href="login.php">Login</a>
        <a class="btn small ghost" href="register.php">Register</a>
      <?php } ?>
    </div>
  </div>
</header>
<main>
