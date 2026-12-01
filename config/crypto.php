<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

function deriveUserJournalKey(int $userId): string
{
    $masterKey = env('APP_ENCRYPTION_KEY', 'default_dev_key_32_characters_ok');
    return hash('sha256', $masterKey . ':' . $userId, true);
}

function encryptJournal(string $plaintext, int $userId): string
{
    $key = deriveUserJournalKey($userId);
    $iv = random_bytes(16);
    $ciphertext = openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    if ($ciphertext === false) {
        throw new RuntimeException('Gagal mengenkripsi catatan.');
    }
    return base64_encode($iv . $ciphertext);
}

function decryptJournal(string $encodedPayload, int $userId): string
{
    $raw = base64_decode($encodedPayload, true);
    if ($raw === false || strlen($raw) <= 16) {
        return '';
    }
    $key = deriveUserJournalKey($userId);
    $iv = substr($raw, 0, 16);
    $ciphertext = substr($raw, 16);
    $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return $decrypted !== false ? $decrypted : '';
}