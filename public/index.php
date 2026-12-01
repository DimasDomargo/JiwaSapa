<?php
declare(strict_types=1);
$pageTitle = 'JiwaSapa — Beranda';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<main class="max-w-6xl mx-auto px-4 py-10 w-full">
    <section class="bg-gradient-to-br from-teal-700 to-emerald-600 rounded-2xl p-8 md:p-10 text-white shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-semibold mb-3">Platform Non-Fasyankes &bull; Privasi Ephemeral</span>
        <h1 class="text-2xl md:text-4xl font-bold mb-3 max-w-2xl">Temukan Waktu Terbaik untuk Bercerita dengan Aman</h1>
        <p class="text-teal-50 max-w-2xl text-sm md:text-base mb-6">
            Pemesanan jadwal konsultasi psikologi real 4 minggu (28 hari) tanpa penyimpanan rekam medis maupun transkrip percakapan.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="<?= $appUrl ?>/public/katalog.php" class="px-5 py-2.5 rounded-lg bg-white text-teal-800 font-semibold text-sm hover:bg-teal-50 transition">
                Lihat Katalog Psikolog
            </a>
            <a href="<?= $appUrl ?>/public/refleksi.php" class="px-5 py-2.5 rounded-lg bg-teal-800/60 text-white border border-white/25 font-semibold text-sm hover:bg-teal-800 transition">
                Coba Refleksi Diri Gratis
            </a>
        </div>
    </section>

    <section class="grid md:grid-cols-3 gap-6 mt-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-1">4 Mode Konseling</h2>
            <p class="text-sm text-slate-600">Pilih sesi Chat, Audio, Video (ZegoCloud ephemeral), atau Tatap Muka dengan durasi 1–3 jam.</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-1">Jurnal Mood Terenkripsi</h2>
            <p class="text-sm text-slate-600">Catatan refleksi harian dienkripsi dengan AES-256-CBC dan hanya dapat dibuka oleh pemilik akun.</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-bold text-slate-900 mb-1">Reschedule Fleksibel</h2>
            <p class="text-sm text-slate-600">Atur ulang jadwal maksimal 30 menit sebelum sesi dimulai pada kalender real 28 hari.</p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/partials/footer.php'; ?>