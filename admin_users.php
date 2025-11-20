<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') { header("Location: login.php"); exit; }
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>All Users</h2>
    <table class="data-table">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
        </tr>
        <?php
        $sql = "SELECT * FROM Users";
        $res = $conn->query($sql);
        while($row=$res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['name'])."</td>
                <td>".htmlspecialchars($row['email'])."</td>
                <td>".htmlspecialchars($row['phone'])."</td>
                <td>".htmlspecialchars($row['role'])."</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
