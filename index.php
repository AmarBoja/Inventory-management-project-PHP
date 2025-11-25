<?php
require 'db.php';

$query = "
    SELECT e.id, e.name, e.serial_number, e.type, e.status,
    u.name AS assigned_to_name, e.assigned_until
    FROM equipment e
    LEFT JOIN users u ON e.assigned_to = u.id
";
$result = $conn->query($query); // 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Equipment Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h1>Office Equipment Dashboard</h1>
    <a href="add_equipment.php" class="btn btn-primary">Add Equipment</a>
    <a href="assign_equipment.php" class="btn btn-success">Assign Equipment</a>
    <table class="table table-bordered mt-3">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Serial</th>
          <th>Type</th>
          <th>Status</th>
          <th>Assigned To</th>
          <th>Until</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['serial_number'] ?></td>
            <td><?= $row['type'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['assigned_to_name'] ?: '-' ?></td>
            <td><?= $row['assigned_until'] ?: '-' ?></td>
            <td>
              <a href="update_equipment.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Update</a>
              <a href="delete_equipment.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this?')">Delete</a>
              <a href="history.php?equipment_id=<?= $row['id'] ?>" class="btn btn-info btn-sm">History</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
