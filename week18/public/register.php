<?php
require_once __DIR__ . '/../auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(field('name'));
    $email = strtolower(trim(field('email')));
    $password = field('password');

    if (
        strlen($name) > 100 || strlen($email) > 254 || strlen($password) > 72 || str_contains($password, chr(0)) ||
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $message = 'Please enter valid details. Password must be at least 8 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO {$prefix}users (name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hash]);

            redirect('login.php');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $message = 'Registration could not be completed.';
            } else {
                throw $e;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Create a Campus Ledger account with a test email to access assigned student records.">
    <title>Register | Campus Ledger</title>
</head>
<body>
<main class="card">
    <h1>Create Account</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <label for="name">Full name</label>
        <input name="name" id="name" placeholder="Full name" required>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Email" required>
        <label for="password">Password</label>
        <input type="password" name="password" id="password"
               placeholder="Password (8 characters minimum)" required>
        <button type="submit">Register</button>
    </form>

    <a href="<?= e(url('login.php')) ?>">Already have an account? Login</a>
</main>
</body>
</html>
