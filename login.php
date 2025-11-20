<?php include('db.php'); include('header.php'); session_start(); ?>
<div class="container page-hero">
  <div class="hero-inner">
    <div>
      <h1 class="hero-title">Welcome back</h1>
      <p>Login to access your dashboard.</p>
    </div>
  </div>
</div>
<div class="container">
  <div class="form-container">
    <h2>Login</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p style="margin-top:10px">No account? <a href="register.php">Register</a></p>
  </div>
</div>
<?php include('footer.php'); ?>

<?php
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $pass  = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE email='$email'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            unset($row['password']);
            $_SESSION['user'] = $row;
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<div class=\"container\"><div class=\"form-container\"><p style='color:#b91c1c'>Invalid password!</p></div></div>";
        }
    } else {
        echo "<div class=\"container\"><div class=\"form-container\"><p style='color:#b91c1c'>User not found!</p></div></div>";
    }
}
?>
