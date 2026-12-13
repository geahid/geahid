<?php
require_once __DIR__ . '/../../auth.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit('Invalid record ID.');
}

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT id, name, email, year_level
     FROM {$prefix}students
     WHERE id = ? AND user_id = ?
     LIMIT 1"
);

$stmt->execute([$id, $userId]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Record not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Review the name, contact address and year level for one assigned student.">
    <title>View Student Record | Campus Ledger</title>
</head>
<body>
<main class="card">
    <h1>Student Record</h1>

    <p><strong>ID:</strong> <?= (int) $record['id'] ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($record['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($record['email']) ?></p>
    <p><strong>Year Level:</strong> <?= htmlspecialchars((string) $record['year_level']) ?></p>

    <a href="<?= e(url('records/index.php')) ?>">Back to My Records</a>
</main>
</body>
</html>
