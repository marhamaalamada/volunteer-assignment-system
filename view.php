<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = :id");
$stmt->execute([':id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Assignment</title>
</head>
<body>

<h1>Volunteer Assignment Details</h1>

<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Volunteer Number:</strong> <?= e($record['volunteer_number']) ?></p>
<p><strong>Volunteer Name:</strong> <?= e($record['volunteer_name']) ?></p>
<p><strong>Assignment Name:</strong> <?= e($record['assignment_name']) ?></p>
<p><strong>Service Period:</strong> <?= e($record['service_period']) ?></p>
<p><strong>Status:</strong> <?= e($record['status']) ?></p>

<a href="index.php">Back</a>

</body>
</html>