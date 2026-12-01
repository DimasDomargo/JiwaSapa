<footer class="bg-white border-t border-slate-200 mt-auto">
    <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
        <p>&copy; <?= date('Y') ?> JiwaSapa — Platform Pendampingan Psikologi Non-Fasyankes (WIB / UTC+7).</p>
        <div class="flex flex-wrap items-center gap-4">
            <a href="<?= $appUrl ?>/public/informasi.php" class="font-medium text-slate-600 hover:text-teal-700">
                Kebijakan, FAQ &amp; Tiket Bantuan
            </a>
            <span class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 font-semibold border border-rose-200">
                Bantuan Darurat Nasional: 119
            </span>
        </div>
    </div>
</footer>
<?php include __DIR__ . '/modal_auth.php'; ?>
</body>
</html>