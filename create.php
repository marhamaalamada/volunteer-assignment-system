<?php
require_once 'config.php';

$volunteer_number = '';
$volunteer_name = '';
$assignment_name = '';
$service_period = '';
$status = 'Assigned';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $volunteer_number = trim($_POST['volunteer_number'] ?? '');
    $volunteer_name = trim($_POST['volunteer_name'] ?? '');
    $assignment_name = trim($_POST['assignment_name'] ?? '');
    $service_period = trim($_POST['service_period'] ?? '');
    $status = trim($_POST['status'] ?? '');

    if ($volunteer_number === '') {
        $errors[] = 'Volunteer number is required.';
    } elseif (strlen($volunteer_number) > 30) {
        $errors[] = 'Volunteer number must not exceed 30 characters.';
    }

    if ($volunteer_name === '') {
        $errors[] = 'Volunteer name is required.';
    } elseif (strlen($volunteer_name) > 100) {
        $errors[] = 'Volunteer name must not exceed 100 characters.';
    }

    if ($assignment_name === '') {
        $errors[] = 'Assignment name is required.';
    } elseif (strlen($assignment_name) > 100) {
        $errors[] = 'Assignment name must not exceed 100 characters.';
    }

    if ($service_period === '') {
        $errors[] = 'Service period is required.';
    } elseif (strlen($service_period) > 50) {
        $errors[] = 'Service period must not exceed 50 characters.';
    }

    if (!in_array($status, ['Assigned', 'Released'], true)) {
        $errors[] = 'Invalid status selected.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO assignments
                (volunteer_number, volunteer_name, assignment_name, service_period, status)
                VALUES
                (:volunteer_number, :volunteer_name, :assignment_name, :service_period, :status)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':volunteer_number' => $volunteer_number,
            ':volunteer_name' => $volunteer_name,
            ':assignment_name' => $assignment_name,
            ':service_period' => $service_period,
            ':status' => $status
        ]);

        header('Location: index.php');
        exit;
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Assignment</title>
</head>
<body>

<h1>Add New Volunteer Assignment</h1>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="POST">

    <label>Volunteer Number:</label><br>
    <input type="text" name="volunteer_number"
           maxlength="30" required
           value="<?= e($volunteer_number) ?>">
    <br><br>

    <label>Volunteer Name:</label><br>
    <input type="text" name="volunteer_name"
           maxlength="100" required
           value="<?= e($volunteer_name) ?>">
    <br><br>

    <label>Assignment Name:</label><br>
    <input type="text" name="assignment_name"
           maxlength="100" required
           value="<?= e($assignment_name) ?>">
    <br><br>

    <label>Service Period:</label><br>
    <input type="text" name="service_period"
           maxlength="50" required
           value="<?= e($service_period) ?>">
    <br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="Assigned"
            <?= $status === 'Assigned' ? 'selected' : '' ?>>
            Assigned
        </option>
        <option value="Released"
            <?= $status === 'Released' ? 'selected' : '' ?>>
            Released
        </option>
    </select>
    <br><br>

    <button type="submit">Save Assignment</button>
    <a href="index.php">Cancel</a>

</form>

</body>
</html>