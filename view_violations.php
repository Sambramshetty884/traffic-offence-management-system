<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "
SELECT v.violation_id,
       ve.vehicle_number,
       o.offence_name,
       o.fine_amount,
       v.violation_date,
       v.location,
       v.payment_status
FROM violations v
JOIN vehicles ve ON v.vehicle_id = ve.vehicle_id
JOIN offences o ON v.offence_id = o.offence_id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Violations</title>
</head>
<body>

<h2>Violation Records</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Vehicle Number</th>
        <th>Offence</th>
        <th>Fine</th>
        <th>Date</th>
        <th>Location</th>
        <th>Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['violation_id']; ?></td>
        <td><?php echo $row['vehicle_number']; ?></td>
        <td><?php echo $row['offence_name']; ?></td>
        <td><?php echo $row['fine_amount']; ?></td>
        <td><?php echo $row['violation_date']; ?></td>
        <td><?php echo $row['location']; ?></td>
        <td><?php echo $row['payment_status']; ?></td>
    </tr>
    <?php } ?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
