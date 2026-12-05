<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM assignments ORDER BY id DESC");
$records = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Assignment Information System</title>
</head>
<body>

<h1>Volunteer Assignment Information System</h1>

<a href="create.php">Add New Assignment</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Volunteer Number</th>
        <th>Volunteer Name</th>
        <th>Assignment Name</th>
        <th>Service Period</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php if (count($records) > 0): ?>
        <?php foreach ($records as $record): ?>
        <tr>
            <td><?= e($record['id']) ?></td>
            <td><?= e($record['volunteer_number']) ?></td>
            <td><?= e($record['volunteer_name']) ?></td>
            <td><?= e($record['assignment_name']) ?></td>
            <td><?= e($record['service_period']) ?></td>
            <td><?= e($record['status']) ?></td>
            <td>
                <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">No records found.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>