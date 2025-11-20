<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];

// Owner add house
if ($user['role'] == 'owner' && isset($_POST['add_house'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $location = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    $rent = $conn->real_escape_string($_POST['rent']);
    $available_from = $conn->real_escape_string($_POST['available_from']);

    $sql = "INSERT INTO Houses(owner_id,title,location,description,rent,available_from) 
            VALUES('{$user['user_id']}','$title','$location','$description','$rent','$available_from')";
    if($conn->query($sql)){
        echo "<script>alert('House Added Successfully!');</script>";
    } else {
        echo "<div class='container'><div class='form-container'>Error: ".$conn->error."</div></div>";
    }
}
include('header.php');
?>
<div class="container">
    <div class="form-container">
        <h2>All Houses</h2>
        <?php if($user['role'] == 'owner'){ ?>
        <form method="post">
            <input type="text" name="title" placeholder="House Title" required>
            <input type="text" name="location" placeholder="Location" required>
            <textarea name="description" placeholder="Description"></textarea>
            <input type="number" name="rent" placeholder="Rent (BDT)" required>
            <input type="date" name="available_from" required>
            <button type="submit" name="add_house">Add House</button>
        </form>
        <?php } ?>

        <table class="data-table">
            <tr>
                <th>Title</th>
                <th>Location</th>
                <th>Rent</th>
                <th>Available From</th>
                <th>Owner</th>
            </tr>
            <?php
            $sql = "SELECT h.*, u.name as owner_name FROM Houses h 
                    LEFT JOIN Users u ON h.owner_id=u.user_id";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()){
                echo "<tr>
                    <td>".htmlspecialchars($row['title'])."</td>
                    <td>".htmlspecialchars($row['location'])."</td>
                    <td>".htmlspecialchars($row['rent'])." BDT</td>
                    <td>".htmlspecialchars($row['available_from'])."</td>
                    <td>".htmlspecialchars($row['owner_name'])."</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include('footer.php'); ?>
