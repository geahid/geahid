<?php
require_once __DIR__ . '/../../auth.php';
require_login();

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT id, name, email
     FROM {$prefix}students
     WHERE user_id = ?
     ORDER BY id ASC"
);

$stmt->execute([$userId]);
$records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Browse the names and email addresses assigned to your account.">
    <title>My Records | Campus Ledger</title>
</head>
<body>
<main class="card">

    <h1>My Student Records</h1>

    <p>Logged in User ID: <?= $userId ?></p>

    <?php if (empty($records)): ?>

        <p>No records assigned to your account.</p>

    <?php else: ?>

        <?php foreach ($records as $record): ?>

            <div>
                <h2><?= htmlspecialchars($record['name']) ?></h2>

                <p><?= htmlspecialchars($record['email']) ?></p>

                <a href="<?= e(url('records/view.php')) ?>?id=<?= (int)$record['id'] ?>">
                    View Record
                </a>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="<?= e(url('dashboard.php')) ?>">Back to Dashboard</a>

</main>
</body>
</html>
