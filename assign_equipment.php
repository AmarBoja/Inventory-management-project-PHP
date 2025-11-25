<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipment_id = $_POST['equipment_id'];
    $assigned_to = $_POST['assigned_to'];
    $assigned_until = $_POST['assigned_until'];

    $stmt = $conn->prepare("INSERT INTO assignments (equipment_id, assigned_to, assigned_until) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $equipment_id, $assigned_to, $assigned_until);
    $stmt->execute();

    $conn->query("UPDATE equipment SET status='assigned' WHERE id=$equipment_id");

    $stmt = $conn->prepare("
    INSERT INTO assignment_history (equipment_id, user_id, assigned_from, assigned_until, reason)
    VALUES (?, ?, NOW(), ?, ?)");
    $stmt->bind_param("iiss", $equipment_id, $assigned_to, $assigned_until, $reason);
    $stmt->execute();


    header("Location: index.php");
    exit;
}
$users = $conn->query("SELECT id, name FROM users");

$equipment = $conn->query("SELECT id, name FROM equipment WHERE status='available'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Assign Equipment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Assign Equipment</h1>
    <form method="POST">
        <label>Choose Equipment</label>
        <select name="equipment_id" class="form-control mb-2" required>
            <?php while($row = $equipment->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <label>Assign To</label>
        <select name="assigned_to" class="form-control mb-2" required>
            <?php while($user = $users->fetch_assoc()): ?>
                <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="date" name="assigned_until" class="form-control mb-2" required>
        <button type="submit" class="btn btn-success">Assign</button>
    </form>
</body>
</html>
