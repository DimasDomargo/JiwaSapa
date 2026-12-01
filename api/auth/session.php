<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';
require_once __DIR__ . '/bootstrap.php';

ensureEnvAccounts();

if (!empty($_SESSION['user']['id'])) {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT id, nama, email, role, is_active FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user']['id']]);
    $freshUser = $stmt->fetch();

    if ($freshUser && (int) $freshUser['is_active'] === 1) {
        $_SESSION['user_id'] = (int) $freshUser['id'];
        $_SESSION['role']    = $freshUser['role'];
        $_SESSION['user']    = [
            'id'    => (int) $freshUser['id'],
            'nama'  => $freshUser['nama'],
            'email' => $freshUser['email'],
            'role'  => $freshUser['role'],
        ];

        jsonResponse(true, 'Sesi aktif.', [
            'authenticated' => true,
            'user'          => $_SESSION['user'],
        ]);
    }

    $_SESSION = [];
    session_destroy();
}

jsonResponse(true, 'Belum masuk.', [
    'authenticated' => false,
    'user'          => null,
]);