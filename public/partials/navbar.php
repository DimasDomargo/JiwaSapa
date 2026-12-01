<nav class="bg-white border-b border-slate-200 sticky top-0 z-30"
     x-data="{
        mobileOpen: false,
        notifOpen: false,
        notifs: [],
        unreadCount: 0,
        async loadNotifs() {
            if (!$store.auth.user) return;
            const res = await JiwaApi.get('notifikasi/list.php');
            if (res.success) {
                this.notifs = res.data.items || [];
                this.unreadCount = res.data.unread_count || 0;
            }
        },
        async openNotifItem(item) {
            if (item.is_read === 0) {
                await JiwaApi.post('notifikasi/read.php', { id: item.id });
                item.is_read = 1;
                this.unreadCount = Math.max(0, this.unreadCount - 1);
            }
            if (item.tautan) {
                const target = item.tautan.startsWith('http') ? item.tautan : `${window.APP_URL}/${item.tautan.replace(/^\/+/, '')}`;
                window.location.href = target;
            }
        },
        async markAllRead() {
            const res = await JiwaApi.post('notifikasi/read.php', { mark_all: true });
            if (res.success) {
                this.notifs.forEach(n => n.is_read = 1);
                this.unreadCount = 0;
            }
        }
     }"
     x-init="$watch('$store.auth.user', u => { if (u) loadNotifs(); else { notifs = []; unreadCount = 0; notifOpen = false; } })">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="<?= $appUrl ?>/public/index.php" class="flex items-center gap-2.5 font-bold text-xl text-teal-700">
            <img src="<?= $appUrl ?>/assets/img/brand/logo.svg" alt="JiwaSapa" class="w-8 h-8">
            <span>JiwaSapa</span>
        </a>

        <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="<?= $appUrl ?>/public/index.php" class="hover:text-teal-700">Beranda</a>
            <a href="<?= $appUrl ?>/public/katalog.php" class="hover:text-teal-700">Katalog Psikolog</a>
            <a href="<?= $appUrl ?>/public/refleksi.php" class="hover:text-teal-700">Refleksi Mandiri</a>
            <a x-show="['pasien', 'psikolog'].includes($store.auth.user?.role)" x-cloak href="<?= $appUrl ?>/public/jadwal.php" class="hover:text-teal-700">Agenda 28 Hari</a>
            <a x-show="$store.auth.user?.role === 'pasien'" x-cloak href="<?= $appUrl ?>/public/jurnal.php" class="hover:text-teal-700">Jurnal Mood</a>
            <a x-show="$store.auth.user?.role === 'admin'" x-cloak href="<?= $appUrl ?>/public/admin.php" class="text-amber-700 font-semibold">Portal Admin</a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <template x-if="!$store.auth.user">
                <button @click="$store.auth.openModal('login')" class="px-4 py-2 rounded-lg bg-teal-700 text-white text-sm font-medium hover:bg-teal-800 transition">
                    Masuk / Daftar
                </button>
            </template>
            <template x-if="$store.auth.user">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="relative" @click.outside="notifOpen = false">
                        <button @click="notifOpen = !notifOpen; if (notifOpen) loadNotifs();" type="button" title="Notifikasi"
                                class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-teal-700 transition">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            <span x-show="unreadCount > 0" x-text="unreadCount > 9 ? '9+' : unreadCount"
                                  class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center"></span>
                        </button>

                        <div x-show="notifOpen" x-cloak
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl border border-slate-200 shadow-lg overflow-hidden z-40">
                            <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800">Notifikasi</span>
                                <button x-show="unreadCount > 0" @click="markAllRead()" type="button"
                                        class="text-[11px] font-semibold text-teal-700 hover:underline">
                                    Tandai semua dibaca
                                </button>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                <template x-if="notifs.length === 0">
                                    <p class="px-4 py-6 text-center text-xs text-slate-400">Belum ada notifikasi baru.</p>
                                </template>
                                <template x-for="item in notifs" :key="item.id">
                                    <button @click="openNotifItem(item)" type="button"
                                            :class="item.is_read === 0 ? 'bg-teal-50/50' : 'bg-white'"
                                            class="w-full text-left px-4 py-3 hover:bg-slate-50 transition block">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-xs font-bold text-slate-800" x-text="item.judul"></p>
                                            <span x-show="item.is_read === 0" class="w-2 h-2 rounded-full bg-teal-600 mt-1 shrink-0"></span>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-0.5 line-clamp-2" x-text="item.pesan"></p>
                                        <p class="text-[10px] text-slate-400 mt-1" x-text="item.created_at"></p>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <a href="<?= $appUrl ?>/public/profil.php" class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-slate-800" x-text="$store.auth.user.nama"></p>
                        <p class="text-[11px] uppercase tracking-wider text-teal-700 font-semibold" x-text="$store.auth.user.role"></p>
                    </a>
                    <button @click="$store.auth.logout()" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition">
                        Keluar
                    </button>
                </div>
            </template>

            <button @click="mobileOpen = !mobileOpen" type="button" aria-label="Menu" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-2 text-sm font-medium text-slate-700">
        <a href="<?= $appUrl ?>/public/index.php" class="block py-1.5 hover:text-teal-700">Beranda</a>
        <a href="<?= $appUrl ?>/public/katalog.php" class="block py-1.5 hover:text-teal-700">Katalog Psikolog</a>
        <a href="<?= $appUrl ?>/public/refleksi.php" class="block py-1.5 hover:text-teal-700">Refleksi Mandiri</a>
        <a x-show="['pasien', 'psikolog'].includes($store.auth.user?.role)" x-cloak href="<?= $appUrl ?>/public/jadwal.php" class="block py-1.5 hover:text-teal-700">Agenda 28 Hari</a>
        <a x-show="$store.auth.user?.role === 'pasien'" x-cloak href="<?= $appUrl ?>/public/jurnal.php" class="block py-1.5 hover:text-teal-700">Jurnal Mood</a>
        <a x-show="$store.auth.user?.role === 'admin'" x-cloak href="<?= $appUrl ?>/public/admin.php" class="block py-1.5 text-amber-700 font-semibold">Portal Admin</a>
        <a x-show="$store.auth.user" x-cloak href="<?= $appUrl ?>/public/profil.php" class="block py-1.5 border-t border-slate-100 text-slate-500">Pengaturan Profil</a>
    </div>
</nav>