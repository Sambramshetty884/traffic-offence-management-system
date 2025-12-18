<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Traffic Offence Management System</h2>

<p>Welcome, <strong><?php echo $_SESSION['admin']; ?></strong></p>

<ul>
    <li><a href="add_vehicle.php">Add Vehicle</a></li>
    <li><a href="view_vehicles.php">View Vehicles</a></li>
    <li><a href="add_offence.php">Add Offence</a></li>
    <li><a href="view_offences.php">View Offences</a></li>
    <li><a href="add_violation.php">Add Violation</a></li>
    <li><a href="view_violations.php">View Violations</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
