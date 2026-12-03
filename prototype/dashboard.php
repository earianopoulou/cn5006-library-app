<?php
require_once __DIR__ . '/Auth.php';
Auth::requireLogin();


$roles = [1 => 'Μέλος', 2 => 'Βιβλιοθηκονόμος'];
$roleName = $roles[$_SESSION['role_id']];
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');

$_SESSION['logout_token'] ??= bin2hex(random_bytes(32));

$sections = require __DIR__ . '/sections.php';
$menu = $sections[$_SESSION['role_id']] ?? [];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ο λογαριασμός μου | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="forms.css">
</head>

<body class="auth-page">
    <main class="auth-card">
        <div class="account-actions">
            <a href="index.php">← Αρχική</a>

            <form method="post" action="logout.php">
                <input type="hidden" name="logout_token"
                       value="<?= $_SESSION['logout_token'] ?>">
                <button class="logout-button" type="submit">Αποσύνδεση</button>
            </form>
        </div>

        <h1>Ο λογαριασμός μου</h1>
        <p>Καλώς ήρθες, <?= $username ?>!</p>
        <p>Ρόλος: <strong><?= $roleName ?></strong></p>

        <nav class="account-menu" aria-label="Μενού λογαριασμού">
    <?php foreach ($menu as $page => $title): ?>
        <a href="section.php?page=<?= rawurlencode($page) ?>">
            <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endforeach; ?>
</nav>

    </main>
</body>
</html>