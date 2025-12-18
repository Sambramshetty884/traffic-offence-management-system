<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $vehicle_number = $_POST['vehicle_number'];
    $owner_name = $_POST['owner_name'];
    $license_number = $_POST['license_number'];

    $query = "INSERT INTO vehicles (vehicle_number, owner_name, license_number)
              VALUES ('$vehicle_number', '$owner_name', '$license_number')";

    mysqli_query($conn, $query);

    echo "<script>alert('Vehicle added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
</head>
<body>

<h2>Add Vehicle</h2>

<form method="post">
    <label>Vehicle Number:</label><br>
    <input type="text" name="vehicle_number" required><br><br>

    <label>Owner Name:</label><br>
    <input type="text" name="owner_name" required><br><br>

    <label>License Number:</label><br>
    <input type="text" name="license_number" required><br><br>

    <button type="submit" name="add">Add Vehicle</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
