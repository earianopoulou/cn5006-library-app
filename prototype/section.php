<?php
require_once __DIR__ . '/Auth.php';
Auth::requireLogin();


$sections = require __DIR__ . '/sections.php';
$allowedPages = $sections[$_SESSION['role_id']] ?? [];
$page = $_GET['page'] ?? '';

if (!is_string($page) || !isset($allowedPages[$page])) {
    http_response_code(403);
    exit('Forbidden Action');
}

$title = htmlspecialchars($allowedPages[$page], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="forms.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <a href="dashboard.php">← Ο λογαριασμός μου</a>
        <h1><?= $title ?></h1>
        <p>Η λειτουργία θα είναι διαθέσιμη στο Β΄ Μέρος.</p>
    </main>
</body>
</html>
