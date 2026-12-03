<?php

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=library_app;charset=utf8mb4',
        'root',
        ''
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit('Αποτυχία σύνδεσης με τη βάση.');
}