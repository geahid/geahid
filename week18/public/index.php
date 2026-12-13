<?php require __DIR__ . '/../bootstrap.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Access your Campus Ledger student portal to review assigned records and year levels, or create your first account.">
  <link rel="canonical" href="<?= e(url()) ?>">
  <meta property="og:title" content="Campus Ledger | Student records">
  <meta property="og:description" content="Access your Campus Ledger student portal to review assigned records and year levels, or create your first account.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e(url()) ?>">
  <meta property="og:image" content="<?= e(url('campus-share.png')) ?>">
  <meta property="og:image:alt" content="Campus clock tower and entrance steps">
  <title>Campus Ledger | Student records</title>
  <link rel="stylesheet" href="<?= e(url('style.css')) ?>">
  <script defer src="<?= e(url('guide.js')) ?>"></script>
</head>
<body>
<header><img width="42" height="42" loading="lazy" src="<?= e(url('mark.svg')) ?>" alt=""> Campus Ledger</header>
<main class="home">
  <section>
    <strong>Student portal</strong>
    <h1>Your records,<br>in one place.</h1>
    <p>Sign in to view your assigned student records, check year levels and update your account email.</p>
    <nav><a class="button" href="<?= e(url('login.php')) ?>">Sign in &nbsp; →</a>
    <a href="<?= e(url('register.php')) ?>">Create account</a></nav>
    <details><summary>First time here?</summary>Register with a fictional name and a test email. Your list stays empty until a record is assigned to your account.</details>
  </section>
  <img width="550" height="550" class="hero" src="<?= e(url('campus.webp')) ?>" alt="Clock tower and tree-lined steps at the campus entrance">
</main>
</body>
</html>
