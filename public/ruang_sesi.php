<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/timezone.php';

$allowedRoles = ['pasien', 'psikolog'];
if (!in_array($_SESSION['user']['role'] ?? '', $allowedRoles, true)) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'JiwaSapa — Ruang Konseling Ephemeral';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<main class="max-w-6xl mx-auto px-4 py-10 w-full">
    <div class="bg-white rounded-2xl border border-slate-200 p-8">
        <span class="inline-block px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-semibold mb-2">Kerangka Halaman Siap Dikembangkan</span>
        <h1 class="text-2xl font-bold text-slate-900 mb-2">Ruang Konseling Ephemeral</h1>
        <p class="text-sm text-slate-600 max-w-2xl">Kanvas sesi sementara ZegoCloud Web UIKit (Chat, Audio, Video, dan Chat Koordinasi Tatap Muka).</p>
    </div>
</main>
<?php require_once __DIR__ . '/partials/footer.php'; ?>