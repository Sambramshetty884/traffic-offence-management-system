<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch vehicles
$vehicles = mysqli_query($conn, "SELECT * FROM vehicles");

// Fetch offences
$offences = mysqli_query($conn, "SELECT * FROM offences");

if (isset($_POST['add'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $offence_id = $_POST['offence_id'];
    $violation_date = $_POST['violation_date'];
    $location = $_POST['location'];

    $query = "INSERT INTO violations 
              (vehicle_id, offence_id, violation_date, location, payment_status)
              VALUES ('$vehicle_id', '$offence_id', '$violation_date', '$location', 'Unpaid')";

    mysqli_query($conn, $query);

    echo "<script>alert('Violation added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Violation</title>
</head>
<body>

<h2>Add Traffic Violation</h2>

<form method="post">
    <label>Vehicle:</label><br>
    <select name="vehicle_id" required>
        <option value="">Select Vehicle</option>
        <?php while ($v = mysqli_fetch_assoc($vehicles)) { ?>
            <option value="<?php echo $v['vehicle_id']; ?>">
                <?php echo $v['vehicle_number']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Offence:</label><br>
    <select name="offence_id" required>
        <option value="">Select Offence</option>
        <?php while ($o = mysqli_fetch_assoc($offences)) { ?>
            <option value="<?php echo $o['offence_id']; ?>">
                <?php echo $o['offence_name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Violation Date:</label><br>
    <input type="date" name="violation_date" required><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" required><br><br>

    <button type="submit" name="add">Add Violation</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
