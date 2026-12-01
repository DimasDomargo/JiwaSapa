<?php
declare(strict_types=1);

require_once __DIR__ . '/timezone.php';

function jsonResponse(bool $success, string $message, array $data = [], int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonInput(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return $_POST;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function requireAuth(): array
{
    if (empty($_SESSION['user']['id'])) {
        jsonResponse(false, 'Silakan masuk terlebih dahulu.', [], 401);
    }
    return $_SESSION['user'];
}

function requireRole(string|array $roles): array
{
    $user = requireAuth();
    $allowed = is_array($roles) ? $roles : [$roles];
    if (!in_array($user['role'] ?? '', $allowed, true)) {
        jsonResponse(false, 'Anda tidak memiliki hak akses ke sumber daya ini.', [], 403);
    }
    return $user;
}