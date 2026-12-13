<?php
require_once __DIR__ . '/../auth.php';
require_login();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(field('email'));

    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        exit('Invalid email address.');
    }

    try {
        $stmt = $pdo->prepare(
            "UPDATE {$prefix}users SET email = ? WHERE id = ?"
        );

        $stmt->execute([
            $email,
            $_SESSION['user_id']
        ]);

        $message = 'Email updated successfully.';
    } catch (PDOException $e) {
        $message = 'Unable to update email. It may already be in use.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Update the email address you use to sign in to Campus Ledger.">
    <title>Change Email | Campus Ledger</title>
</head>
<body>
<main class="card">
    <div class="container">
        <h1>Change Account Email</h1>

        <?php if ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" action="<?= e(url('change-email.php')) ?>">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label for="email">New email address</label>
            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <button type="submit">Update Email</button>
        </form>

        <a href="<?= e(url('dashboard.php')) ?>">Back to Dashboard</a>
    </div>
</main>
</body>
</html>
