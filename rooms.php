<?php 
include('db.php'); 
session_start(); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user = $_SESSION['user'];

// Owner add room
if ($user['role'] == 'owner' && isset($_POST['add_room'])) {
    $house_id = $conn->real_escape_string($_POST['house_id']);
    $room_type = $conn->real_escape_string($_POST['room_type']);
    $size_sqft = $conn->real_escape_string($_POST['size_sqft']);
    $rent = $conn->real_escape_string($_POST['rent']);

    $sql = "INSERT INTO Rooms(house_id,room_type,size_sqft,rent,status) 
            VALUES('$house_id','$room_type','$size_sqft','$rent','available')";
    if($conn->query($sql)){
        echo "<script>alert('Room Added Successfully!');</script>";
    } else {
        echo "<div class='container'><div class='form-container'>Error: ".$conn->error."</div></div>";
    }
}
include('header.php');
?>
<div class="container">
    <div class="form-container">
        <h2>All Rooms</h2>
        <?php if($user['role'] == 'owner'){ ?>
        <form method="post">
            <label>Select House</label>
            <select name="house_id" required>
                <option value="">--Choose--</option>
                <?php
                $sql = "SELECT * FROM Houses WHERE owner_id={$user['user_id']}";
                $res = $conn->query($sql);
                while($row=$res->fetch_assoc()){
                    echo "<option value='".htmlspecialchars($row['house_id'])."'>".htmlspecialchars($row['title'])." (".htmlspecialchars($row['location']).")</option>";
                }
                ?>
            </select>
            <select name="room_type" required>
                <option value="single">Single</option>
                <option value="double">Double</option>
                <option value="family">Family</option>
            </select>
            <input type="number" name="size_sqft" placeholder="Size (sqft)" required>
            <input type="number" name="rent" placeholder="Rent (BDT)" required>
            <button type="submit" name="add_room">Add Room</button>
        </form>
        <?php } ?>

        <table class="data-table">
            <tr>
                <th>House</th>
                <th>Room Type</th>
                <th>Size</th>
                <th>Rent</th>
                <th>Status</th>
            </tr>
            <?php
            $sql = "SELECT r.*, h.title as house_title FROM Rooms r 
                    LEFT JOIN Houses h ON r.house_id=h.house_id";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()){
                echo "<tr>
                    <td>".htmlspecialchars($row['house_title'])."</td>
                    <td>".htmlspecialchars($row['room_type'])."</td>
                    <td>".htmlspecialchars($row['size_sqft'])." sqft</td>
                    <td>".htmlspecialchars($row['rent'])." BDT</td>
                    <td>".htmlspecialchars($row['status'])."</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include('footer.php'); ?>
