<?php
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $message = 'Συμπλήρωσε έγκυρο email και κωδικό πρόσβασης.';
    } else {
        require_once __DIR__ . '/db.php';

        $statement = $pdo->prepare(
            'SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?'
        );
        $statement->execute([$email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int) $user['role_id'];

            header('Location: dashboard.php');
            exit;
        }

        $message = 'Το email ή ο κωδικός πρόσβασης είναι λάθος.';
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="forms.css">
    <script src="forms.js" defer></script>
</head>
<body class="auth-page">
    <main class="auth-card">
        <p><a href="index.php">← Αρχική</a></p>
        <h1>Σύνδεση</h1>

        <?php if ($message !== ''): ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <p>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="username" required>
            </p>
            <p>
                <label for="password">Κωδικός πρόσβασης</label>
                <input id="password" name="password" type="password"
                       autocomplete="current-password" required>
            </p>
            <button type="submit">Σύνδεση</button>
       </form>
    </main>
</body>
</html>