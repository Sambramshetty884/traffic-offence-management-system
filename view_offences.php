<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM offences";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Offences</title>
</head>
<body>

<h2>Traffic Offences List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Offence Name</th>
        <th>Fine Amount</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['offence_id']; ?></td>
        <td><?php echo $row['offence_name']; ?></td>
        <td><?php echo $row['fine_amount']; ?></td>
    </tr>
    <?php } ?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
