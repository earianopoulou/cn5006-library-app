<?php

$message = '';


/**
 * Διαβάζει ένα πεδίο της φόρμας POST σαν κείμενο.
 * Επιστρέφει κενή συμβολοσειρά αν το πεδίο λείπει ή δεν είναι κείμενο.
 */

function postedText(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? $value : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(postedText('username'));
    $email = trim(postedText('email'));
    $password = postedText('password');
    $roleId = postedText('role_id');
    $registrationCode = trim(postedText('registration_code'));

    $registrationCodes = [
        1 => 'MEMB2026',
        2 => 'LIBR2026',
    ];

    if ($username === '' || mb_strlen($username, 'UTF-8') > 50) {
        $message = 'Συμπλήρωσε όνομα χρήστη έως 50 χαρακτήρες.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Συμπλήρωσε έγκυρο email.';
    } elseif ($password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
        $message = 'Συμπλήρωσε έναν έγκυρο κωδικό πρόσβασης έως 72 bytes.';
    } elseif (!isset($registrationCodes[$roleId])) {
        $message = 'Επίλεξε έναν ρόλο.';
    } elseif ($registrationCode !== $registrationCodes[$roleId]) {
        $message = 'Ο ειδικός κωδικός εγγραφής δεν ταιριάζει με τον ρόλο.';
    } else {
        require_once __DIR__ . '/db.php';

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $statement = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role_id)
                 VALUES (?, ?, ?, ?)'
            );
            $statement->execute([$username, $email, $passwordHash, $roleId]);

            $message = 'Η εγγραφή ολοκληρώθηκε!';
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                $message = 'Υπάρχει ήδη λογαριασμός με αυτό το email.';
            } else {
                error_log($error->getMessage());
                $message = 'Η εγγραφή δεν ολοκληρώθηκε. Δοκίμασε ξανά.';
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="forms.css">
    <script src="forms.js" defer></script>
</head>

<body class="auth-page">
    <main class="auth-card">
        <a class="back-link" href="index.php">← Αρχική</a>
        <h1>Εγγραφή</h1>

    <?php if ($message !== ''): ?>
        <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">
        <p>
            <label for="username">Όνομα χρήστη</label>
            <input id="username" name="username" type="text" maxlength="50" required>
        </p>

        <p>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="254" required>
        </p>

        <p>
            <label for="password">Κωδικός πρόσβασης</label>
            <input id="password" name="password" type="password"
                   autocomplete="new-password" required>
        </p>

        <p>
            <label for="role_id">Ρόλος</label>
            <select id="role_id" name="role_id" required>
                <option value="">Επίλεξε ρόλο</option>
                <option value="1">Μέλος</option>
                <option value="2">Βιβλιοθηκονόμος</option>
            </select>
        </p>

        <p>
            <label for="registration_code">Ειδικός κωδικός εγγραφής</label>
            <input id="registration_code" name="registration_code" type="password" required>
        </p>

        <button type="submit">Εγγραφή</button>
    </form>
    </main>
</body>
</html>
