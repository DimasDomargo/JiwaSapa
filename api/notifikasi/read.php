<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Metode tidak diizinkan.', [], 405);
}

$user  = requireAuth();
$input = getJsonInput();
$pdo   = getDB();

if (!empty($input['mark_all'])) {
    $stmt = $pdo->prepare('UPDATE notifikasi SET is_read = 1 WHERE user_id = ? AND is_read = 0');
    $stmt->execute([(int) $user['id']]);
    jsonResponse(true, 'Semua notifikasi ditandai sudah dibaca.');
}

$notifId = (int) ($input['id'] ?? 0);
if ($notifId <= 0) {
    jsonResponse(false, 'ID notifikasi tidak valid.', [], 400);
}

$stmt = $pdo->prepare('UPDATE notifikasi SET is_read = 1 WHERE id = ? AND user_id = ?');
$stmt->execute([$notifId, (int) $user['id']]);

jsonResponse(true, 'Notifikasi ditandai sudah dibaca.');