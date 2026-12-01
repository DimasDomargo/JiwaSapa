<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';
require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Metode tidak diizinkan.', [], 405);
}

ensureEnvAccounts();

$input    = getJsonInput();
$email    = trim((string) ($input['email'] ?? ''));
$password = (string) ($input['password'] ?? '');

if ($email === '' || $password === '') {
    jsonResponse(false, 'Email dan kata sandi wajib diisi.', [], 400);
}

$pdo = getDB();
$stmt = $pdo->prepare('SELECT id, nama, email, password_hash, role, is_active FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    jsonResponse(false, 'Email atau kata sandi salah.', [], 401);
}

if ((int) $user['is_active'] !== 1) {
    jsonResponse(false, 'Akun dinonaktifkan atau telah dianonimkan.', [], 403);
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id'    => (int) $user['id'],
    'nama'  => $user['nama'],
    'email' => $user['email'],
    'role'  => $user['role'],
];

jsonResponse(true, 'Berhasil masuk ke JiwaSapa.', ['user' => $_SESSION['user']]);