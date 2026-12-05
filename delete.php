<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        exit('Record not found. <a href="index.php">Back</a>');
    }

    $stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();

    if (!$record) {
        exit('Record not found. <a href="index.php">Back</a>');
    }

    $delete = $pdo->prepare("DELETE FROM assignments WHERE id = :id");
    $delete->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}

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
    <title>Delete Assignment</title>
</head>
<body>

<h1>Delete Volunteer Assignment</h1>

<p>Are you sure you want to delete this assignment?</p>

<p>
    <strong>Volunteer Name:</strong>
    <?= e($record['volunteer_name']) ?>
</p>

<p>
    <strong>Assignment:</strong>
    <?= e($record['assignment_name']) ?>
</p>

<form method="POST">
    <input type="hidden" name="id" value="<?= e($record['id']) ?>">
    <button type="submit">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>

</body>
</html>