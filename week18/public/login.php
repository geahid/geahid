<?php
require_once __DIR__ . '/../auth.php';

if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(field('email')));
    $password = field('password');

    $stmt = $pdo->prepare(
        "SELECT id, name, email, password_hash,
                failed_attempts, locked_until > NOW() AS locked
         FROM {$prefix}users WHERE email = ?"
    );
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $valid = false;

    if ($user && strlen($password) <= 72 && !str_contains($password, chr(0)) && $password !== '') {
        $locked = $user['locked'];

        if (!$locked) {
            $valid = password_verify(
                $password,
                $user['password_hash']
            );
        }
    }

    if ($user && $valid) {
        // Immediately regenerate the session after password verification.
        session_regenerate_id(true);

        $pdo->prepare(
            "UPDATE {$prefix}users
             SET failed_attempts = 0, locked_until = NULL
             WHERE id = ?"
        )->execute([$user['id']]);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        redirect('dashboard.php');
    }

    if ($user && !$user['locked']) {
        $attempts = (int)$user['failed_attempts'] + 1;

        if ($attempts >= 3) {
            $pdo->prepare(
                "UPDATE {$prefix}users
                 SET failed_attempts = 0,
                     locked_until = DATE_ADD(NOW(), INTERVAL 30 SECOND)
                 WHERE id = ?"
            )->execute([$user['id']]);

            sleep(2);
        } else {
            $pdo->prepare(
                "UPDATE {$prefix}users SET failed_attempts = ?
                 WHERE id = ?"
            )->execute([$attempts, $user['id']]);
        }
    }

    // Same response for unknown email and incorrect password.
    $message = 'Invalid email or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Sign in to Campus Ledger to open your personal dashboard and review student records.">
    <title>Login | Campus Ledger</title>
</head>
<body>
<main class="card">
    <h1>Login</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <label for="email">Email</label>
        <input type="email" name="email" id="email"
               placeholder="Email" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password"
               placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <a href="<?= e(url('register.php')) ?>">Create an account</a>
</main>
</body>
</html>
