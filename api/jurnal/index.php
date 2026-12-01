<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/crypto.php';
require_once __DIR__ . '/../../config/response.php';

$user = requireRole('pasien');
jsonResponse(true, 'Endpoint jurnal terenkripsi AES-256-CBC siap.', [
    'pasien_id' => $user['id'],
]);