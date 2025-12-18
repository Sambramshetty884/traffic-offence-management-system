<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $offence_name = $_POST['offence_name'];
    $fine_amount = $_POST['fine_amount'];

    $query = "INSERT INTO offences (offence_name, fine_amount)
              VALUES ('$offence_name', '$fine_amount')";

    mysqli_query($conn, $query);

    echo "<script>alert('Offence added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Offence</title>
</head>
<body>

<h2>Add Traffic Offence</h2>

<form method="post">
    <label>Offence Name:</label><br>
    <input type="text" name="offence_name" required><br><br>

    <label>Fine Amount:</label><br>
    <input type="number" name="fine_amount" required><br><br>

    <button type="submit" name="add">Add Offence</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
