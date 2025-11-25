\<?php
require 'db.php';

$equipment_id = $_GET['equipment_id'] ?? 0;

$equipment = $conn->query("SELECT name FROM equipment WHERE id=$equipment_id")->fetch_assoc();

if (!$equipment) {
    die("No equipment found for ID $equipment_id");
}

$query = "
    SELECT h.*, u.name AS name
    FROM assignment_history h
    JOIN users u ON h.user_id = u.id
    WHERE h.equipment_id = $equipment_id
    ORDER BY h.assigned_from DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Equipment History</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>History for <span class="text-primary"><?= htmlspecialchars($equipment['name']) ?></span></h1>
        <a href="index.php" class="btn btn-secondary">← Back</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-bordered shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>From</th>
                    <th>Until</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= date("Y-m-d H:i", strtotime($row['assigned_from'])) ?></td>
                    <td><?= $row['assigned_until'] ? date("Y-m-d", strtotime($row['assigned_until'])) : '-' ?></td>
                    <td><?= htmlspecialchars($row['reason']) ?: '-' ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No history records found for this equipment.</div>
    <?php endif; ?>

</body>
</html>
