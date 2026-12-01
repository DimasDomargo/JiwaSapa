<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

$user = requireAuth();
jsonResponse(true, 'Endpoint booking siap digunakan.', [
    'user_id' => $user['id'],
    'role'    => $user['role'],
]);