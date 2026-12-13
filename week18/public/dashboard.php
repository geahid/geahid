<?php
require_once __DIR__ . '/../auth.php';
require_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
    <meta name="description" content="Manage your Campus Ledger account and open your student list.">
    <title>Dashboard | Campus Ledger</title>
</head>
<body>
<main class="card">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>

    <p>You are successfully logged in.</p>

    <p>User ID: <?= (int)$_SESSION['user_id'] ?></p>

    <a href="<?= e(url('change-email.php')) ?>">Change email</a>

    <a href="<?= e(url('records/index.php')) ?>">My Records</a>

    <form action="<?= e(url('logout.php')) ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <button type="submit">Logout</button>
    </form>
</main>
</body>
</html>
