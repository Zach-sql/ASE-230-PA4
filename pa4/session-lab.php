<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// A new session starts at zero. Each visit adds one, including a refresh.
$_SESSION['lab_visits'] = ($_SESSION['lab_visits'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Lab</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container narrow">
    <section class="panel">
        <h1>Session Warm-Up</h1>
        <p>This session has visited this page:</p>
        <p class="counter"><?= e((string)$_SESSION['lab_visits']) ?> time(s)</p>
        <p><a href="login.php">Continue to Sign In</a></p>
    </section>
</main>
</body>
</html>
