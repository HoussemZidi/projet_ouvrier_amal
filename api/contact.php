<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Méthode non autorisée.'], 405);
}
$input = json_decode(file_get_contents('php://input') ?: '{}', true);
$name = trim((string) ($input['name'] ?? ''));
$email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone = trim((string) ($input['phone'] ?? ''));
$message = trim((string) ($input['message'] ?? ''));
if ($name === '' || !$email || $phone === '' || $message === '') {
    jsonResponse(['error' => 'Veuillez remplir correctement tous les champs.'], 422);
}

$pdo = db();
if ($pdo) {
    $stmt = $pdo->prepare('INSERT INTO contacts (nom, email, telephone, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $phone, $message]);
} else {
    $dir = dirname(__DIR__) . '/storage';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $record = ['date' => date(DATE_ATOM), 'nom' => $name, 'email' => $email, 'telephone' => $phone, 'message' => $message];
    file_put_contents($dir . '/contacts.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
}
jsonResponse(['success' => true, 'message' => 'Votre demande a bien été envoyée.']);

