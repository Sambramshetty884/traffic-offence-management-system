<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM vehicles";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Vehicles</title>
</head>
<body>

<h2>Vehicle List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Vehicle Number</th>
        <th>Owner Name</th>
        <th>License Number</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['vehicle_id']; ?></td>
        <td><?php echo $row['vehicle_number']; ?></td>
        <td><?php echo $row['owner_name']; ?></td>
        <td><?php echo $row['license_number']; ?></td>
    </tr>
    <?php } ?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
