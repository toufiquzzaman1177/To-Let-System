<?php
session_start();
session_unset();   // সব session data clear করবে
session_destroy(); // session destroy করবে

header("Location: login.php"); // লগইন পেজে রিডাইরেক্ট করবে
exit;
?>
