<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

function ensureEnvAccounts(): void
{
    $pdo = getDB();

    $adminEmail = strtolower(trim(env('ADMIN_EMAIL')));
    $adminPass  = env('ADMIN_PASSWORD');
    $adminNama  = trim(env('ADMIN_NAMA', 'Admin JiwaSapa'));

    if ($adminEmail !== '' && $adminPass !== '') {
        $cek = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $cek->execute([$adminEmail]);
        if (!$cek->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
            $stmt->execute([$adminNama, $adminEmail, password_hash($adminPass, PASSWORD_BCRYPT)]);
        }
    }

    $psiEmail = strtolower(trim(env('PSIKOLOG_INIT_EMAIL')));
    $psiPass  = env('PSIKOLOG_INIT_PASSWORD');
    $psiNama  = trim(env('PSIKOLOG_INIT_NAMA'));

    if ($psiEmail !== '' && str_ends_with($psiEmail, '@gmail.com') && $psiPass !== '' && $psiNama !== '') {
        $cekPsi = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $cekPsi->execute([$psiEmail]);
        if (!$cekPsi->fetch()) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'psikolog')");
                $stmt->execute([$psiNama, $psiEmail, password_hash($psiPass, PASSWORD_BCRYPT)]);
                $newId = (int) $pdo->lastInsertId();
                $pdo->prepare('INSERT INTO profil_psikolog (psikolog_id) VALUES (?)')->execute([$newId]);
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
            }
        }
    }
}