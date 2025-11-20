<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') { header("Location: login.php"); exit; }
include('header.php');
?>
<div class="container">
  <div class="form-container">
    <h2>All Reviews</h2>
    <table class="data-table">
        <tr>
            <th>House</th>
            <th>Tenant</th>
            <th>Rating</th>
            <th>Comment</th>
            <th>Date</th>
        </tr>
        <?php
        $sql = "SELECT r.*, u.name as tenant, h.title 
                FROM Reviews r 
                LEFT JOIN Users u ON r.tenant_id=u.user_id 
                LEFT JOIN Houses h ON r.house_id=h.house_id 
                ORDER BY r.created_at DESC";
        $res = $conn->query($sql);
        while($row=$res->fetch_assoc()){
            echo "<tr>
                <td>".htmlspecialchars($row['title'])."</td>
                <td>".htmlspecialchars($row['tenant'])."</td>
                <td>".htmlspecialchars($row['rating'])."⭐</td>
                <td>".htmlspecialchars($row['comment'])."</td>
                <td>".htmlspecialchars($row['created_at'])."</td>
            </tr>";
        }
        ?>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
