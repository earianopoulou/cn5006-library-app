<?php
session_start();

$token = filter_input(INPUT_POST, 'logout_token');

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !is_string($token)
    || !isset($_SESSION['logout_token'])
    || !hash_equals($_SESSION['logout_token'], $token)) {
    header('Location: dashboard.php');
    exit;
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain']);
}

session_destroy();

header('Location: index.php');
exit;