<?php
require 'db.php';

$id = $_GET['id'] ?? 0;

$row = $conn->query("SELECT * FROM equipment WHERE id=$id")->fetch_assoc(); // fetch_assoc i kthen ne associative array

if (!$row) {
    die("Equipment not found!"); // !$row kqyr nese $row eshte null
}

$users = $conn->query("SELECT id, name FROM users");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $serial = $_POST['serial_number'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $assigned_to = $_POST['assigned_to'] ?: null;
    $assigned_until = $_POST['assigned_until'] ?: null; // ktu i marim krejt rows qe dona mi bo update

    // kjo prepare e bon updatein e tdhanave
    $stmt = $conn->prepare(" 
        UPDATE equipment 
        SET name=?, serial_number=?, type=?, status=?, assigned_to=?, assigned_until=? 
        WHERE id=?
    ");
    $stmt->bind_param("ssssisi", $name, $serial, $type, $status, $assigned_to, $assigned_until, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Equipment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Update Equipment</h1>
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" class="form-control mb-2" required>

        <label>Serial Number</label>
        <input type="text" name="serial_number" value="<?= htmlspecialchars($row['serial_number']) ?>" class="form-control mb-2" required>

        <label>Type</label>
        <input type="text" name="type" value="<?= htmlspecialchars($row['type']) ?>" class="form-control mb-2" required>

        <label>Status</label>
        <select name="status" class="form-control mb-2" required>
            <option value="available" <?= $row['status'] === 'available' ? 'selected' : '' ?>>Available</option>
            <option value="assigned" <?= $row['status'] === 'assigned' ? 'selected' : '' ?>>Assigned</option>
        </select>

        <label>Assigned To</label>
        <select name="assigned_to" class="form-control mb-2">
            <option value="">-- Unassigned --</option>
            <?php while($user = $users->fetch_assoc()): ?>
                <option value="<?= $user['id'] ?>" <?= $user['id'] == $row['assigned_to'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($user['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Assigned Until</label>
        <input type="date" name="assigned_until" value="<?= $row['assigned_until'] ?>" class="form-control mb-2">

        <button type="submit" class="btn btn-warning">Update Equipment</button>
    </form>
</body>
</html>
