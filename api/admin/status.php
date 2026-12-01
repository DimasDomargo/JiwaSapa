<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

$admin = requireRole('admin');
jsonResponse(true, 'Endpoint panel admin aktif.', [
    'admin_id' => $admin['id'],
]);