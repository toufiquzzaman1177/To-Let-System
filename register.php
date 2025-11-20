<?php include('db.php'); include('header.php'); ?>
<div class="container page-hero">
  <div class="hero-inner">
    <div>
      <h1 class="hero-title">Create your account</h1>
      <p>Register as Owner or Tenant to start using ToLet System.</p>
    </div>
  </div>
</div>
<div class="container">
  <div class="form-container">
    <h2>Register</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number">
        <select name="role">
            <option value="tenant">Tenant</option>
            <option value="owner">Owner</option>
        </select>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Create Account</button>
    </form>
    <p style="margin-top:10px">Already have account? <a href="login.php">Login</a></p>
  </div>
</div>
<?php include('footer.php'); ?>

<?php
if (isset($_POST['register'])) {
    $name  = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $role  = $conn->real_escape_string($_POST['role']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO Users(name,email,phone,role,password) 
            VALUES('$name','$email','$phone','$role','$password')";
    if ($conn->query($sql)) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "<div class=\"form-container\">Error: " . $conn->error . "</div>";
    }
}
?>
