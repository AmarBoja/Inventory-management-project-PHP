<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // kjo e check nese forma osht submitted
    $name = $_POST['name'];
    $serial = $_POST['serial_number'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO equipment (name, serial_number, type, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $serial, $type, $status);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Equipment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Add Equipment</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Equipment Name" class="form-control mb-2" required>
        <input type="text" name="serial_number" placeholder="Serial Number" class="form-control mb-2" required>
        <input type="text" name="type" placeholder="Type (Laptop, Monitor...)" class="form-control mb-2" required>
        <select name="status" class="form-control mb-2">
            <option value="available">Available</option>
            <option value="assigned">Assigned</option>
        </select>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</body>
</html>
