<?php
// db.php – konfiguracja połączenia z MySQL
// ZMIEŃ dane przed wdrożeniem!

define('DB_HOST', 'localhost');
define('DB_USER', 'metin2_user');       // użytkownik bazy
define('DB_PASS', 'TWOJE_HASLO');       // hasło do bazy
define('DB_NAME', 'metin2_accounts');

function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // NIE pokazuj błędów bazy produkcji użytkownikowi!
            error_log('DB Connection failed: ' . $e->getMessage());
            die(json_encode(['success' => false, 'error' => 'Błąd serwera. Spróbuj ponownie później.']));
        }
    }

    return $pdo;
}
