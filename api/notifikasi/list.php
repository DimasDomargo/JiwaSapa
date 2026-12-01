<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

$user = requireAuth();
$pdo  = getDB();

$stmt = $pdo->prepare('SELECT id, judul, pesan, tautan, is_read, created_at FROM notifikasi WHERE user_id = ? ORDER BY created_at DESC LIMIT 20');
$stmt->execute([(int) $user['id']]);
$items = $stmt->fetchAll();

$unreadCount = 0;
foreach ($items as &$item) {
    $item['id']      = (int) $item['id'];
    $item['is_read'] = (int) $item['is_read'];
    if ($item['is_read'] === 0) {
        $unreadCount++;
    }
}
unset($item);

jsonResponse(true, 'Daftar notifikasi berhasil dimuat.', [
    'items'        => $items,
    'unread_count' => $unreadCount,
]);