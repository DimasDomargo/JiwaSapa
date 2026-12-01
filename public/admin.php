<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/timezone.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — JiwaSapa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ tab: 'undangan' }">
    <nav class="bg-slate-900 text-white sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-bold text-lg">
                <img src="../assets/img/logo.svg" alt="JiwaSapa" class="w-7 h-7">
                <span>JiwaSapa <span class="text-xs font-normal text-teal-400 ml-1">Admin Control</span></span>
            </div>
            <a href="index.php" class="text-xs text-slate-300 hover:text-white">&larr; Lihat Situs Utama</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-wrap gap-2 mb-6">
            <button @click="tab = 'undangan'" :class="tab === 'undangan' ? 'bg-teal-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">Token Undangan Psikolog</button>
            <button @click="tab = 'refund'" :class="tab === 'refund' ? 'bg-teal-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">Audit Refund (100%)</button>
            <button @click="tab = 'tiket'" :class="tab === 'tiket' ? 'bg-teal-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">Tiket Bantuan</button>
            <button @click="tab = 'sistem'" :class="tab === 'sistem' ? 'bg-teal-600 text-white' : 'bg-white text-slate-700 border border-slate-200'" class="px-4 py-2 rounded-lg text-xs font-semibold transition">Sakelar Sistem & .env</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div x-show="tab === 'undangan'">
                <h2 class="text-lg font-bold text-slate-900">Generator Token Pendaftaran Psikolog</h2>
                <p class="text-xs text-slate-500 mt-1">Pendaftaran akun psikolog baru wajib menggunakan token undangan satu kali pakai.</p>
            </div>
            <div x-show="tab === 'refund'" x-cloak>
                <h2 class="text-lg font-bold text-slate-900">Audit Pengembalian Dana (Pembatalan Psikolog)</h2>
                <p class="text-xs text-slate-500 mt-1">Memverifikasi pengembalian dana 100% ke pasien saat psikolog membatalkan jadwal.</p>
            </div>
            <div x-show="tab === 'tiket'" x-cloak>
                <h2 class="text-lg font-bold text-slate-900">Daftar Tiket Bantuan Pengguna</h2>
                <p class="text-xs text-slate-500 mt-1">Penanganan kendala pembayaran, penjadwalan ulang, dan anonimisasi akun.</p>
            </div>
            <div x-show="tab === 'sistem'" x-cloak>
                <h2 class="text-lg font-bold text-slate-900">Sakelar Mode Simulasi & Pengaturan Sistem</h2>
                <p class="text-xs text-slate-500 mt-1">Kontrol <code>MIDTRANS_SIMULATION_MODE</code> serta batas waktu penguncian slot.</p>
            </div>
        </div>
    </main>
    <script>lucide.createIcons();</script>
</body>
</html>