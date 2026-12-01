<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/response.php';

$authUser = requireAuth();
$pdo = getDB();
$userId = (int) $authUser['id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare("
        SELECT u.id, u.nama, u.email, u.role, u.no_hp, u.avatar,
               p.str_number, p.sipp_number, p.spesialisasi, p.bio, p.pengalaman_tahun,
               p.tarif_chat, p.tarif_voice, p.tarif_video
        FROM users u
        LEFT JOIN psikolog_profil p ON p.user_id = u.id
        WHERE u.id = ? LIMIT 1
    ");
    $stmt->execute([$userId]);
    $profil = $stmt->fetch();

    jsonResponse(true, 'Data profil berhasil dimuat.', ['profil' => $profil]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = getJsonInput();
    $nama = trim((string) ($input['nama'] ?? ''));
    $noHp = trim((string) ($input['no_hp'] ?? ''));
    $passwordBaru = (string) ($input['password_baru'] ?? '');

    if ($nama === '') {
        jsonResponse(false, 'Nama lengkap tidak boleh kosong.', [], 400);
    }

    try {
        $pdo->beginTransaction();

        if ($passwordBaru !== '') {
            if (strlen($passwordBaru) < 6) {
                $pdo->rollBack();
                jsonResponse(false, 'Kata sandi baru minimal 6 karakter.', [], 400);
            }
            $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET nama = ?, no_hp = ?, password_hash = ? WHERE id = ?")
                ->execute([$nama, $noHp !== '' ? $noHp : null, $hash, $userId]);
        } else {
            $pdo->prepare("UPDATE users SET nama = ?, no_hp = ? WHERE id = ?")
                ->execute([$nama, $noHp !== '' ? $noHp : null, $userId]);
        }

        if ($authUser['role'] === 'psikolog') {
            $stmtPsi = $pdo->prepare("
                UPDATE psikolog_profil
                SET str_number = ?, sipp_number = ?, spesialisasi = ?, bio = ?,
                    pengalaman_tahun = ?, tarif_chat = ?, tarif_voice = ?, tarif_video = ?
                WHERE user_id = ?
            ");
            $stmtPsi->execute([
                trim((string) ($input['str_number'] ?? '')),
                trim((string) ($input['sipp_number'] ?? '')),
                trim((string) ($input['spesialisasi'] ?? '')),
                trim((string) ($input['bio'] ?? '')),
                max(0, (int) ($input['pengalaman_tahun'] ?? 1)),
                max(0, (int) ($input['tarif_chat'] ?? 75000)),
                max(0, (int) ($input['tarif_voice'] ?? 100000)),
                max(0, (int) ($input['tarif_video'] ?? 150000)),
                $userId,
            ]);
        }

        $pdo->commit();
        $_SESSION['user']['nama'] = $nama;

        jsonResponse(true, 'Profil dan pengaturan berhasil diperbarui.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        jsonResponse(false, 'Gagal menyimpan perubahan profil.', [], 500);
    }
}

jsonResponse(false, 'Metode tidak didukung.', [], 405);