<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Metode tidak diizinkan.', [], 405);
}

$input    = getJsonInput();
$nama     = trim((string) ($input['nama'] ?? ''));
$email    = trim((string) ($input['email'] ?? ''));
$password = (string) ($input['password'] ?? '');
$setuju   = !empty($input['setuju_kebijakan']);

if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    jsonResponse(false, 'Pastikan nama terisi, email valid, dan kata sandi minimal 8 karakter.', [], 400);
}

if (!$setuju) {
    jsonResponse(false, 'Anda wajib menyetujui Kebijakan Privasi & Ketentuan Layanan.', [], 400);
}

$pdo = getDB();
$cek = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$cek->execute([$email]);
if ($cek->fetch()) {
    jsonResponse(false, 'Alamat email sudah terdaftar.', [], 409);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'pasien')");
$stmt->execute([$nama, $email, $hash]);
$newId = (int) $pdo->lastInsertId();

session_regenerate_id(true);
$_SESSION['user'] = [
    'id'    => $newId,
    'nama'  => $nama,
    'email' => $email,
    'role'  => 'pasien',
];

jsonResponse(true, 'Pendaftaran pasien berhasil.', ['user' => $_SESSION['user']], 201);