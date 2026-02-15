<?php
// register_handler.php – endpoint AJAX do rejestracji
// Wywołaj POST: login, password, email

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Akceptuj tylko POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Metoda niedozwolona.']);
    exit;
}

require_once 'db.php';

// ─── Pobierz i wyczyść dane wejściowe ───────────────────────────────────────
$login    = trim($_POST['login']    ?? '');
$password = trim($_POST['password'] ?? '');
$email    = trim($_POST['email']    ?? '');

$errors = [];

// ─── Walidacja: login ────────────────────────────────────────────────────────
if (empty($login)) {
    $errors[] = 'Login jest wymagany.';
} elseif (!preg_match('/^[a-zA-Z0-9_]{4,32}$/', $login)) {
    $errors[] = 'Login może zawierać tylko litery, cyfry i „_" (4–32 znaki).';
}

// ─── Walidacja: hasło ────────────────────────────────────────────────────────
if (empty($password)) {
    $errors[] = 'Hasło jest wymagane.';
} elseif (strlen($password) < 8) {
    $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
} elseif (strlen($password) > 128) {
    $errors[] = 'Hasło jest zbyt długie.';
}

// ─── Walidacja: email ────────────────────────────────────────────────────────
if (empty($email)) {
    $errors[] = 'Email jest wymagany.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Podaj prawidłowy adres email.';
} elseif (strlen($email) > 128) {
    $errors[] = 'Adres email jest zbyt długi.';
}

// Zwróć błędy walidacji
if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// ─── Sprawdź unikalność loginu i emaila ──────────────────────────────────────
try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT id FROM accounts WHERE login = ? OR email = ? LIMIT 1');
    $stmt->execute([$login, $email]);
    $existing = $stmt->fetch();

    if ($existing) {
        // Nie ujawniaj które pole jest zajęte (bezpieczeństwo)
        echo json_encode(['success' => false, 'errors' => ['Login lub email jest już zajęty.']]);
        exit;
    }

    // ─── Zarejestruj konto ───────────────────────────────────────────────────
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    $ip   = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;

    $stmt = $pdo->prepare(
        'INSERT INTO accounts (login, password, email, ip_register) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$login, $hash, $email, $ip]);

    echo json_encode(['success' => true, 'message' => 'Konto zostało utworzone! Możesz się teraz zalogować.']);

} catch (PDOException $e) {
    error_log('Register error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'errors' => ['Błąd serwera. Spróbuj ponownie później.']]);
}
