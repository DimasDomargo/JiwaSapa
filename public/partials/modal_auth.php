<div x-show="$store.auth.modalOpen" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
     x-data="{
        loading: false,
        loginForm: { email: '', password: '' },
        regForm: { nama: '', email: '', password: '', setuju_kebijakan: false },
        handleSuccess(user, message, title) {
            $store.auth.user = user;
            $store.auth.modalOpen = false;
            window.dispatchEvent(new CustomEvent('jiwasapa:auth-changed', { detail: user }));
            Swal.fire({ icon: 'success', title, text: message, timer: 1200, showConfirmButton: false }).then(() => {
                if (user.role === 'admin' && !window.location.pathname.endsWith('admin.php')) {
                    window.location.href = `${window.APP_URL}/public/admin.php`;
                }
            });
        },
        async submitLogin() {
            this.loading = true;
            const res = await JiwaApi.post('auth/login.php', this.loginForm);
            this.loading = false;
            if (res.success) {
                this.handleSuccess(res.data.user, res.message, 'Berhasil Masuk');
            } else {
                Swal.fire('Gagal Masuk', res.message, 'error');
            }
        },
        async submitRegister() {
            if (!this.regForm.email.toLowerCase().endsWith('@gmail.com')) {
                Swal.fire('Format Email', 'Pendaftaran pasien wajib menggunakan alamat @gmail.com aktif.', 'warning');
                return;
            }
            this.loading = true;
            const res = await JiwaApi.post('auth/register.php', this.regForm);
            this.loading = false;
            if (res.success) {
                this.handleSuccess(res.data.user, res.message, 'Akun Aktif');
            } else {
                Swal.fire('Pendaftaran Gagal', res.message, 'error');
            }
        }
     }">
    <div @click.outside="$store.auth.modalOpen = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <div class="flex gap-4 text-sm font-bold">
                <button @click="$store.auth.tab = 'login'" :class="$store.auth.tab === 'login' ? 'text-teal-700 border-b-2 border-teal-700 pb-1' : 'text-slate-400'">Masuk</button>
                <button @click="$store.auth.tab = 'register'" :class="$store.auth.tab === 'register' ? 'text-teal-700 border-b-2 border-teal-700 pb-1' : 'text-slate-400'">Daftar Pasien</button>
            </div>
            <button @click="$store.auth.modalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form x-show="$store.auth.tab === 'login'" @submit.prevent="submitLogin()" class="mt-4 space-y-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Akun</label>
                <input type="email" x-model="loginForm.email" required placeholder="nama@gmail.com" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" x-model="loginForm.password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" :disabled="loading" class="w-full py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 transition">
                <span x-text="loading ? 'Memproses...' : 'Masuk Sekarang'"></span>
            </button>
        </form>

        <form x-show="$store.auth.tab === 'register'" @submit.prevent="submitRegister()" class="mt-4 space-y-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" x-model="regForm.nama" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Gmail Aktif (@gmail.com)</label>
                <input type="email" x-model="regForm.email" required placeholder="contoh@gmail.com" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi (Minimal 8 Karakter)</label>
                <input type="password" x-model="regForm.password" required minlength="8" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="flex items-start gap-2 text-xs text-slate-600 pt-1">
                <input type="checkbox" x-model="regForm.setuju_kebijakan" required class="mt-0.5 rounded border-slate-300 text-teal-700">
                <span>Saya menyetujui Kebijakan Privasi & Ketentuan Layanan non-fasyankes JiwaSapa.</span>
            </label>
            <button type="submit" :disabled="loading" class="w-full py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 transition">
                <span x-text="loading ? 'Mendaftarkan...' : 'Buat Akun Pasien'"></span>
            </button>
        </form>
    </div>
</div>