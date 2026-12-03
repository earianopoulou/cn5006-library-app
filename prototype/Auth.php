<?php

/**
 * Κοινός έλεγχος σύνδεσης για τις προστατευμένες σελίδες της βιβλιοθήκης.
 */
class Auth
{
    /**
     * Ανακατευθύνει τον χρήστη στη σύνδεση αν λείπουν στοιχεία από το session.
     */
    public static function requireLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])) {
            header('Location: login.php');
            exit;
        }
    }
}