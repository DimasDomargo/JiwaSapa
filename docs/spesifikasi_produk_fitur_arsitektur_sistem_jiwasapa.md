# Spesifikasi Produk, Fitur & Arsitektur Sistem JiwaSapa

**Versi Dokumen:** 3.0 (Lengkap: Spesifikasi Fitur Fungsional/UI-UX & Arsitektur Teknis Integrasi)  
**Target Lingkungan:** Apache, PHP 8.x (Native Modular `/api/...`), MySQL (`InnoDB` / `utf8mb4_unicode_ci`), HTML5 + Modular CDN UI Stack  
**Zona Waktu Standar:** `Asia/Jakarta` (`UTC+7`)

---

## Ringkasan Eksekutif

**JiwaSapa** adalah platform web pemesanan dan pendampingan jadwal konsultasi psikologi non-fasyankes yang dirancang untuk aksesibilitas terbuka lintas usia, perlindungan privasi data non-rekam medis, personalisasi matriks jadwal kalender real $4$ minggu ($28$ hari) per psikolog, otomatisasi pembayaran simulasi (Midtrans Sandbox & *Offline Fallback*), pengingat jadwal otomatis simetris bagi pasien dan psikolog, ruang konseling sementara (*ephemeral*), evaluasi pasca-sesi formal melalui Gmail, alat refleksi diri mandiri gratis beracuan ilmiah, otomatisasi artikel psikoedukasi, serta pusat tiket bantuan internal.

Dokumen versi 3.0 ini menggabungkan **Spesifikasi Fitur & Alur Pengguna (PRD / UI-UX)** dan **Spesifikasi Arsitektur Teknis & Integrasi Sistem** agar menjadi satu rujukan tunggal bagi tim UI/UX, Frontend, maupun Backend.

---

## Bagian I: Fondasi Teknis, Konfigurasi & Struktur Direktori

### 1.1 Arsitektur & Tech Stack Sistem

* **Web Server:** Apache (mendukung pengembangan lokal XAMPP maupun server produksi dengan domain `.my.id` dan sertifikat SSL/HTTPS).
* **Database:** MySQL dengan mesin penyimpanan **`InnoDB`** untuk menjamin integritas relasional (*Foreign Key*) serta transaksi atomik ACID (`BEGIN`, `SELECT ... FOR UPDATE`, `COMMIT`, `ROLLBACK`) guna mencegah pemesanan ganda (*double booking*).
* **Zona Waktu Seragam (`Asia/Jakarta` / `UTC+7`):**
  * Lapisan PHP diinisialisasi secara global dengan `date_default_timezone_set('Asia/Jakarta');`.
  * Setiap koneksi PDO MySQL langsung mengeksekusi `SET time_zone = '+07:00';`.
  * Penyeragaman ini menjamin perhitungan kalender $28$ hari, batas minimal pemesanan ($30$ menit), masa kedaluwarsa transaksi ($15$ menit), pengingat $H-24$ & $H-1$ jam, batas *reschedule*, serta pembukaan/penutupan ruang sesi ZegoCloud selalu presisi.
* **Backend:** PHP Native Modular dengan arsitektur *routing* endpoint REST-like terpadu di bawah awalan `/api/...`, berbasis sesi server (`$_SESSION`) dengan *prepared statements* PDO untuk mencegah *SQL Injection* (tanpa Composer/framework).
* **Frontend:** HTML5 modular berbasis komponen bersama (`public/partials/`) dan pustaka UI via **CDN** (tanpa *build tools* npm/Vite) yang dipadukan dengan aset CSS/JS terstruktur agar fleksibel untuk pengembangan UI/UX berkelanjutan:
  * **Tailwind CSS (CDN) & `assets/css/app.css`:** Tata letak responsif, variabel palet warna (`:root`), animasi, dan komponen matriks jadwal $28$ hari.
  * **Alpine.js (CDN) & `assets/js/modules/*.js`:** Reaktivitas antarmuka modular (modal Login/Register, tab Admin, pemilihan slot jadwal).
  * **Chart.js (CDN):** Visualisasi grafik tren suasana hati (*mood tracker*) pasien.
  * **SweetAlert2 (CDN):** Dialog konfirmasi interaktif (peringatan pembatalan hangus $0\%$ *refund*, notifikasi sukses/gagal).
  * **Lucide Icons (CDN):** Set ikon antarmuka yang seragam.
  * **Vanilla JS & `assets/css/print.css`:** Kalkulator kuis refleksi diri *client-side* (`kuis_refleksi.js`), inisialisasi ZegoCloud Web UIKit (`sesi_zego.js`), serta dukungan cetak dokumen E-Ticket & Invoice ke PDF langsung dari *browser* menggunakan `@media print` dan `window.print()`.
* **Integrasi Layanan Eksternal:**
  1. **Midtrans Sandbox:** Otomatisasi transaksi pembayaran simulasi menggunakan *Snap Popup* dan verifikasi status API langsung (`localhost`-ready tanpa memerlukan *tunneling* Ngrok), dilengkapi sakelar **Mode Simulasi** di Portal Admin.
  2. **ZegoCloud Web UIKit:** Ruang konseling daring sementara (*ephemeral*) untuk mode **Chat**, **Audio**, dan **Video**, serta ruang **Chat Koordinasi Teks** untuk mode **Tatap Muka**.
  3. **PHPMailer (Lokal Tanpa Composer — Gmail SMTP):** Modul pengiriman email keluar melalui `smtp.gmail.com` (port `587` TLS) dengan pengaman *fail-safe* batas waktu $5$ detik untuk pengiriman salinan **Invoice/E-Ticket**, **Pengingat Jadwal Sesi (Pasien & Psikolog)**, **Reset Password**, dan **Evaluasi Pasca-Sesi** dari psikolog.

### 1.2 Standar Konfigurasi Lingkungan (`.env`)

Seluruh kunci rahasia, kredensial layanan pihak ketiga, akun inisialisasi awal Admin, dan sakelar konfigurasi sistem disimpan dalam berkas `.env` (dikecualikan dari repositori Git melalui `.gitignore`) sehingga struktur database tetap ringkas pada $10$ tabel:

```ini
# Konfigurasi Aplikasi & Zona Waktu
APP_URL=http://localhost/jiwasapa
APP_TIMEZONE=Asia/Jakarta
APP_ENCRYPTION_KEY=ubah_dengan_kunci_acak_minimal_32_karakter

# Konfigurasi Database MySQL
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=jiwasapa
DB_USER=root
DB_PASS=

# Inisialisasi Akun Awal Admin (Bootstrap Backend)
ADMIN_NAMA=Admin JiwaSapa
ADMIN_EMAIL=admin@jiwasapa.local
ADMIN_PASSWORD=ubah_password_admin_lokal

# Konfigurasi Midtrans Sandbox & Sakelar Simulasi Offline
MIDTRANS_SIMULATION_MODE=true
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx

# Konfigurasi ZegoCloud Web UIKit
ZEGOCLOUD_APP_ID=123456789
ZEGOCLOUD_SERVER_SECRET=ubah_dengan_32_karakter_server_secret

# Konfigurasi PHPMailer (Gmail SMTP)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USERNAME=jiwasapa.system@gmail.com
SMTP_PASSWORD=app_password_16_digit_gmail
SMTP_FROM_NAME=JiwaSapa Platform
```

### 1.3 Struktur Direktori Proyek Modular (Backend & Fleksibel UI/UX)

```text
jiwasapa/
├── .env                           # Variabel lingkungan & sakelar MIDTRANS_SIMULATION_MODE (lokal)
├── .env.example                   # Templat variabel lingkungan untuk repositori GitHub tim
├── .gitignore                     # Mengecualikan .env, assets/uploads/*, .DS_Store, Thumbs.db
├── database.sql                   # Skema DDL bersih 10 tabel MySQL InnoDB (tanpa data dummy)
├── index.php                      # Redirect langsung ke public/index.php
├── README.md                      # Panduan instalasi & alur kerja Git untuk anggota kelompok
│
├── config/                        # Fondasi konfigurasi backend
│   ├── env.php                    # Parser & penulis variabel .env (termasuk sakelar simulasi)
│   ├── timezone.php               # Penetapan zona waktu Asia/Jakarta (UTC+7)
│   ├── database.php               # Koneksi singleton PDO MySQL (UTC+7)
│   ├── crypto.php                 # Helper enkripsi/dekripsi AES-256-CBC jurnal mood
│   └── response.php               # Helper JSON response seragam & validasi sesi RBAC
│
├── libs/
│   └── PHPMailer/                 # Pustaka SMTP lokal (Exception.php, PHPMailer.php, SMTP.php)
│
├── api/                           # Endpoint backend REST-like JSON
│   ├── auth/                      # register (pasien), login, logout, ganti_password, lupa_password
│   ├── psikolog/                  # katalog, detail, profil, matriks_jadwal, jadwal_toggle
│   ├── booking/                   # create, agenda, reschedule, cancel_pasien, cancel_psikolog
│   ├── payment/                   # snap_token, simulate_pay, cek_status, cancel_draft
│   ├── session/                   # zego_token, send_evaluasi
│   ├── reminder/                  # lazy_cron_check
│   ├── jurnal/                    # list, create, update, delete
│   ├── ulasan/                    # create, list_by_psikolog
│   ├── notifikasi/                # list, mark_read
│   ├── tiket/                     # create, list, reply_admin
│   ├── artikel/                   # list, sync_rss
│   └── admin/                     # dashboard, create_psikolog, toggle_simulasi, anonimisasi, reset_pw
│
├── public/                        # Lapisan antarmuka pengguna (HTML5 + PHP Partials)
│   ├── partials/                  # Komponen UI bersama (edit sekali, berubah di semua halaman)
│   │   ├── head.php               # Tag <head>, load CDN UI Stack & app.css
│   │   ├── navbar.php             # Navigasi atas, indikator peran & ikon lonceng notifikasi
│   │   ├── footer.php             # Footer & kotak bantuan darurat nasional
│   │   └── modal_auth.php         # Pop-up modal Login, Register pasien & Lupa Password
│   ├── index.php                  # Beranda, hero section, pratinjau psikolog & artikel
│   ├── katalog.php                # Katalog lengkap, pencarian & filter psikolog
│   ├── jadwal.php                 # Matriks kalender 28 hari, checkout & agenda pribadi
│   ├── eticket.php                # Detail E-Ticket & Invoice (siap cetak PDF)
│   ├── jurnal.php                 # Jurnal mood terenkripsi & grafik Chart.js
│   ├── refleksi.php               # Kuis mandiri GAD-7, PHQ-9, PSS-10 (100% client-side)
│   ├── ruang_sesi.php             # Kanvas ruang sesi ephemeral ZegoCloud
│   ├── profil.php                 # Pengaturan akun, ganti password & tarif layanan psikolog
│   ├── informasi.php              # Kebijakan Privasi, Biaya/Ketentuan, FAQ & Tiket Bantuan
│   └── admin.php                  # Dashboard tab tunggal Administrator
│
└── assets/                        # Aset statis & modul JavaScript frontend
    ├── css/
    │   ├── app.css                # Custom CSS: variabel warna (:root), animasi, gaya komponen
    │   └── print.css              # Aturan khusus cetak E-Ticket & Invoice (@media print)
    ├── js/
    │   ├── core/
    │   │   ├── api.js             # Helper fetch() terpusat + penangkap error SweetAlert2
    │   │   └── auth.js            # Logika modal login, register & cek sesi aktif
    │   ├── modules/
    │   │   ├── jadwal.js          # Interaksi pilih slot 28 hari & hitung durasi 1-3 jam
    │   │   ├── jurnal.js          # Render grafik Chart.js & CRUD jurnal mood
    │   │   ├── kuis_refleksi.js   # Kalkulator skor GAD-7, PHQ-9, PSS-10 (client-side)
    │   │   └── sesi_zego.js       # Inisialisasi ZegoCloud & kontrol kamera/mikrofon
    │   └── app.js                 # Inisialisasi global (Lucide icons, notifikasi lonceng)
    ├── img/
    │   ├── brand/                 # Logo utama, favicon, watermark E-Ticket
    │   ├── illustrations/         # Ilustrasi hero, empty state, halaman error
    │   └── avatars/               # Foto profil default pasien & psikolog
    └── uploads/                   # Penyimpanan unggahan lokal (diabaikan oleh .gitignore)
```

---

## Bagian II: Spesifikasi Fitur Fungsional & Rancangan Antarmuka (PRD / UI-UX)

### 2.1 Tiga Portal Pengguna, *User Stories* & Kriteria Keberhasilan

1. **Pengunjung Publik (*Guest*):**
   * *Sebagai pengunjung tanpa akun,* saya dapat membaca edukasi layanan, mencari psikolog di katalog, melihat ketersediaan jadwal (tanpa identitas pasien lain), membaca artikel psikoedukasi, serta mengerjakan kuis refleksi diri (`GAD-7`, `PHQ-9`, `PSS-10`) secara gratis.
   * *Trigger Autentikasi Kontekstual:* Saat menekan tombol **Jadwalkan Sesi**, **Simpan Jurnal**, atau **Kirim Tiket Bantuan**, muncul **Pop-up Modal Login/Register** di halaman aktif tanpa memutus alur pengguna.

2. **Portal Pasien (`role = 'pasien'`):**
   * *Registrasi & Masuk:* Mendaftar mandiri dengan Nama Lengkap, Gmail aktif, dan Password minimal $8$ karakter (terbuka lintas usia tanpa syarat persetujuan orang tua).
   * *Pemesanan Fleksibel:* Memilih psikolog, memilih salah satu dari $4$ mode layanan (**Chat**, **Audio**, **Video**, **Tatap Muka**), menentukan durasi ($1\text{--}3$ jam), memilih slot pada kalender real $4$ minggu, serta membayar via Midtrans Sandbox atau Modal Simulasi Lokal.
   * *Manajemen Agenda Pribadi:* Memantau hitung mundur sesi terdekat pada matriks agenda $28$ hari, mengakses ruang ZegoCloud sesuai jadwal, melakukan **Reschedule** ($\ge 30$ menit sebelum sesi), atau membatalkan sesi (dengan peringatan tegas hangus $0\%$ *refund*).
   * *Refleksi & Ulasan:* Mencatat jurnal harian terenkripsi (`AES-256-CBC`) disertai grafik perkembangan mood, serta memberikan rating bintang ($1\text{--}5$) setelah sesi selesai.

3. **Portal Psikolog (`role = 'psikolog'`):**
   * *Penyediaan Akun:* Akun dibuatkan langsung oleh Admin (`Nama`, `Gmail`, `Password Awal`). Psikolog login lalu mengatur profil, keahlian, tarif dasar per $1$ jam untuk tiap mode, izin durasi $3$ jam, serta alamat praktik simulasi (wajib jika mode *Tatap Muka* diaktifkan).
   * *Kontrol Jadwal Mandiri:* Mengatur ketersediaan jam operasional `07:00 – 21:00 WIB` selama $28$ hari ke depan (`available` vs `blocked`), menggunakan tombol **"Salin Pola ke 4 Minggu"**, dan memantau blok sesi terpesan yang tergabung otomatis secara vertikal (`rowspan`).
   * *Pelaksanaan Sesi & Pasca-Sesi:* Masuk ke ruang ZegoCloud tepat waktu, membatalkan sesi mendadak dengan *refund* $100\%$ ke pasien bila berhalangan darurat, serta mengirimkan **Evaluasi Pasca-Sesi via Gmail** setelah sesi selesai.

4. **Portal Admin (`role = 'admin'`):**
   * *Operasional Terpusat:* Mengelola seluruh sistem melalui satu *single-page tabbed dashboard*:
     ```text
     +-----------------------------------------------------------------------------------+
     |  JIWASAPA ADMIN PANEL                      [Sakelar Mode Simulasi: ON / OFF]      |
     +-----------------------------------------------------------------------------------+
     |  [Total Pendapatan Lunas]   [Total Refund 100%]   [Psikolog Aktif]   [Tiket Open] |
     +-----------------------------------------------------------------------------------+
     |  [1. Manajemen Psikolog & Akun]  [2. Transaksi & Audit Refund]  [3. Tiket Bantuan]|
     +-----------------------------------------------------------------------------------+
     ```
   * *Tanggung Jawab Inti:* Mengubah sakelar `MIDTRANS_SIMULATION_MODE` di `.env`, membuat akun psikolog baru, mengaudit transaksi dan pengembalian dana $100\%$, membalas tiket bantuan internal, mereset password manual saat *offline*, dan mengeksekusi anonimisasi akun pasien.

### 2.2 Spesifikasi Detail Fitur per Halaman (`public/`)

| Halaman | Elemen Utama & Komponen UI | Aturan Interaksi & Validasi Visual |
| :--- | :--- | :--- |
| **`index.php`** *(Beranda)* | Hero section ajakan konseling, ringkasan 4 mode layanan, 3 kartu psikolog unggulan, cuplikan artikel psikoedukasi, serta akses cepat ke kuis refleksi mandiri. | Menampilkan pernyataan jelas bahwa JiwaSapa adalah layanan non-fasyankes (tanpa penyimpanan rekam medis). |
| **`katalog.php`** *(Katalog Psikolog)* | Kolom pencarian nama/spesialisasi, filter mode layanan (*Chat, Audio, Video, Tatap Muka*), serta kartu profil psikolog berisi foto, spesialisasi, ringkasan bio, rata-rata ulasan bintang, dan tarif mulai per jam. | Hanya menampilkan psikolog dengan `is_profile_complete = 1`. Klik **Lihat Jadwal** mengarahkan ke `jadwal.php?psikolog_id=...`. |
| **`jadwal.php`** *(Kalender 28 Hari & Agenda)* | **Mode Pemesanan (Publik/Pasien):** Pemilih mode layanan, durasi ($1\text{--}3$ jam), tab Minggu 1–4, grid slot jam `07:00–20:00`, dan panel ringkasan biaya.<br>**Mode Agenda Pasien:** Kartu sorotan *"Sesi Terdekat"* + hitung mundur & kalender $28$ hari berkode warna.<br>**Mode Matriks Psikolog:** Grid $14$ jam $\times$ $7$ hari interaktif + tombol *"Salin Pola ke 4 Minggu"*. | Slot $< 30$ menit dari waktu sekarang, `blocked`, atau `booked` berwarna abu-abu nonaktif. Pemilihan durasi $2\text{--}3$ jam otomatis memblokir jam mulai $\ge 20:00$ / $\ge 19:00$ agar tidak melewati `21:00 WIB`. |
| **`eticket.php`** *(E-Ticket & Invoice)* | Header identitas JiwaSapa, kode booking unik, status lunas/batal, rincian psikolog, mode, tanggal & jam, rincian biaya terkunci, alamat praktik + tombol **Chat Koordinasi Lokasi** (khusus *Tatap Muka*), serta tombol **Cetak / Simpan PDF**. | Menggunakan `assets/css/print.css` agar navbar dan tombol aksi disembunyikan otomatis saat `window.print()` dijalankan. |
| **`jurnal.php`** *(Jurnal & Mood Tracker)* | Pemilih $5$ ikon suasana hati (*Mood Level* $1\text{--}5$), editor teks refleksi harian, daftar riwayat jurnal terdekripsi milik pribadi, serta grafik garis tren mood mingguan/bulanan (Chart.js). | Wajib login sebagai `pasien`. Teks dienkripsi `AES-256-CBC` sebelum disimpan; tombol hapus/edit hanya muncul untuk entri milik sendiri. |
| **`refleksi.php`** *(Kuis Mandiri)* | Tab pilihan 3 instrumen ilmiah (**GAD-7**, **PHQ-9**, **PSS-10**), bilah progres pertanyaan, kartu hasil skor otomatis, penjelasan kategori indikatif, *disclaimer* non-diagnosis, dan tombol ke katalog psikolog. | Berjalan $100\%$ di JavaScript browser (`kuis_refleksi.js`); nol pengiriman data ke server/database. |
| **`ruang_sesi.php`** *(Ruang Konseling)* | Header status sesi & penghitung sisa waktu, badge peringatan privasi *ephemeral*, kanvas penuh **ZegoCloud Web UIKit**, dan tombol keluar sesi. | Memanggil `/api/session/zego_token.php`; jika status bukan `paid` atau di luar jam aktif, langsung menampilkan layar akses ditolak (`403`). |
| **`profil.php`** *(Pengaturan Akun)* | Form ubah nama, form ganti password (verifikasi sandi lama), dan khusus `psikolog`: form spesialisasi, bio, tarif 4 mode, sakelar `izinkan_3_jam`, alamat praktik, serta kunci Midtrans opsional. | Otomatis menampilkan indikator status kelengkapan profil publik (`is_profile_complete`) agar psikolog tahu apakah profilnya sudah tayang di katalog. |
| **`informasi.php`** *(Kebijakan, FAQ & Tiket)* | Tab **Kebijakan Privasi & Non-Fasyankes**, tab **Biaya & Aturan Reschedule/Batal**, tab **FAQ & Pusat Tiket Bantuan**, serta kotak statis **Bantuan Darurat Nasional (`119` / SEJIWA)**. | Form kirim tiket bantuan mewajibkan login dan menampilkan riwayat tiket beserta balasan dari Admin. |
| **`admin.php`** *(Panel Administrator)* | Header sakelar `MIDTRANS_SIMULATION_MODE`, 4 kartu ringkasan metrik, serta 3 tab utama: **Manajemen Psikolog & Akun**, **Laporan Transaksi & Audit Refund $100\%$**, dan **Pusat Tiket Bantuan**. | Dilengkapi modal **Tambah Psikolog Baru**, tombol **Reset Password Manual**, dan tombol **Anonimkan Akun Pasien**. |

### 2.3 Matriks Hak Akses & Keamanan (Anti-IDOR)

| Sumber Daya / Fitur | Guest | Pasien | Psikolog | Admin | Aturan Validasi Kepemilikan (Anti-IDOR) |
| :--- | :---: | :---: | :---: | :---: | :--- |
| Katalog Psikolog, Artikel, Kuis Refleksi | $\checkmark$ | $\checkmark$ | $\checkmark$ | $\checkmark$ | Hanya tampilkan psikolog `is_profile_complete = 1` |
| Pendaftaran Publik (`register.php`) | $\checkmark$ | $\times$ | $\times$ | $\times$ | Hanya membuat akun dengan `role = 'pasien'` |
| Pesan Sesi, E-Ticket, Reschedule, Batal Pasien | $\times$ | $\checkmark$ | $\times$ | $\times$ | Wajib `booking.pasien_id === $_SESSION['user_id']` |
| Matriks Jadwal Psikolog & Batal Psikolog | $\times$ | $\times$ | $\checkmark$ | $\times$ | Wajib `jadwal_slot.psikolog_id === $_SESSION['user_id']` |
| Token Ruang ZegoCloud | $\times$ | $\checkmark$ | $\checkmark$ | $\times$ | Wajib `pasien_id` / `psikolog_id` sah, `status = 'paid'`, dan dalam rentang waktu aktif |
| Jurnal Mood (`catatan_harian`) | $\times$ | $\checkmark$ | $\times$ | $\times$ | Wajib `catatan_harian.pasien_id === $_SESSION['user_id']` (Isolasi mutlak) |
| Kirim Evaluasi Pasca-Sesi (Gmail) | $\times$ | $\times$ | $\checkmark$ | $\times$ | Wajib `booking.psikolog_id === $_SESSION['user_id']` & `status = 'completed'` |
| Buat Akun Psikolog, Audit Refund, Anonimisasi, Sakelar `.env` | $\times$ | $\times$ | $\times$ | $\checkmark$ | Wajib `$_SESSION['role'] === 'admin'` |
| Ganti Password & Tiket Bantuan | $\times$ | $\checkmark$ | $\checkmark$ | $\checkmark$ | Verifikasi `password_verify()` untuk ganti password; filter tiket sesuai `user_id` |

### 2.4 Batasan Ruang Lingkup Sistem (Yang Dikecualikan)

Untuk menjaga kepatuhan etika profesi non-fasyankes, efisiensi arsitektur, serta fokus pada manajemen jadwal dan pendampingan awal, fitur berikut **secara tegas tidak disediakan**:

* Autentikasi pihak ketiga **Google OAuth 2.0** (*"Masuk dengan Google"*), pendaftaran publik untuk peran Psikolog, pembatasan usia pendaftaran, serta formulir persetujuan orang tua.
* Filter kota/cabang, peta interaktif lokasi klinik, nomor Surat Tanda Registrasi (STR) maupun Surat Izin Praktik Psikologi (SIPP), pengelompokan gelar/jenis psikolog, lencana terverifikasi, dan manajemen artikel (CMS) manual oleh Admin.
* Tombol mengambang (*floating chat*) di sudut layar maupun segala bentuk integrasi dan tautan menuju **WhatsApp**.
* Layanan siaga darurat tengah malam $24/7$ (*on-call*), paket sesi langganan/*bundling*, sesi perkenalan singkat gratis, tes psikologi klinis berlisensi (misalnya tes IQ daring), penyimpanan rekam medis/catatan SOAP, penyimpanan riwayat obrolan/audio/video lintas sesi, serta pengembalian dana (*refund*) bagi pembatalan yang dilakukan oleh pasien.

---

## Bagian III: Tata Kelola Privasi, Kriptografi & Kepatuhan Non-Fasyankes

### 3.1 Kebijakan Non-Fasyankes & Tanpa "Rekam Medis"

* JiwaSapa berperan sebagai platform pemesanan jadwal dan fasilitator pendampingan awal, bukan fasilitas pelayanan kesehatan (*fasyankes*). Sistem **tidak** menyediakan modul maupun menggunakan istilah **"Rekam Medis"**.
* Catatan klinis/SOAP, hasil tes refleksi diri, transkrip obrolan sesi, serta teks evaluasi pasca-sesi **tidak pernah disimpan** di dalam database MySQL JiwaSapa.

### 3.2 Arsitektur Kriptografi Jurnal Mood (`catatan_harian`)

Jurnal mood bersifat $100\%$ privat milik pasien pembuatnya. Psikolog maupun Admin tidak memiliki akses antarmuka maupun kunci untuk mendekripsinya.

* **Penurunan Kunci (*Key Derivation*) Terpisah dari Password:**
  $$\text{Key}_{\text{user}} = \text{SHA256}(\texttt{APP\_ENCRYPTION\_KEY} \parallel \text{":"} \parallel \texttt{user\_id})$$
  Dengan memisahkan kunci enkripsi dari kata sandi akun, penggunaan fitur **Ganti Password** maupun **Lupa Password** tidak akan pernah merusak kemampuan baca jurnal lama milik pasien.
* **Proses Enkripsi (`AES-256-CBC` dengan IV Acak):**
  1. Bangkitkan *Initialization Vector* acak sepanjang $16$ byte menggunakan `random_bytes(16)`.
  2. Enkripsi teks refleksi dengan `openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv)`.
  3. Gabungkan IV di depan *ciphertext*, lalu enkode menjadi Base64 (`base64_encode($iv . $ciphertext)`) sebelum disimpan ke kolom `catatan_harian.isi_terenkripsi`.
* **Proses Dekripsi:**
  1. Dekode Base64 dari kolom `isi_terenkripsi`.
  2. Ekstrak $16$ byte pertama sebagai `$iv` dan sisanya sebagai `$ciphertext`.
  3. Dekripsi menggunakan `openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv)` hanya setelah lolos validasi kepemilikan `pasien_id === $_SESSION['user_id']`.

### 3.3 Komunikasi Sementara (*Ephemeral*) & Matriks Token ZegoCloud

Seluruh sesi berlangsung sementara (*ephemeral*) di **ZegoCloud Web UIKit** tanpa perekaman layar, tanpa rekaman suara, dan tanpa penyimpanan riwayat chat di MySQL.

* **Keselarasan *In-Room Chat* pada Mode Audio & Video:** Panel obrolan teks sementara (*in-room chat*) di dalam ruang **Audio** dan **Video** selaras sepenuhnya dengan arsitektur sistem sebagai pendukung komunikasi saat sinyal tersendat atau untuk menuliskan poin diskusi. Panel hanya aktif selama jam sesi dan langsung musnah begitu sesi berakhir.
* **Matriks Hak Akses Token Server (*Token Privilege*) & Rentang Aktif:**

| Mode Layanan (`booking.mode_layanan`) | `PrivilegeKeyLogin` | `PrivilegeKeyPublish` | Kamera | Mikrofon | In-Room Chat | Rentang Waktu Akses Aktif |
| :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **`chat`** | `1` | `0` (Diblokir) | Nonaktif | Nonaktif | Aktif (Utama) | `waktu_mulai` s.d. `waktu_selesai` |
| **`audio`** | `1` | `1` | Nonaktif Permanen (SDK) | Aktif | Aktif (Pendukung) | `waktu_mulai` s.d. `waktu_selesai` |
| **`video`** | `1` | `1` | Aktif | Aktif | Aktif (Pendukung) | `waktu_mulai` s.d. `waktu_selesai` |
| **`tatap_muka`** *(Chat Koordinasi)* | `1` | `0` (Diblokir) | Nonaktif | Nonaktif | Aktif (Koordinasi) | $H-24$ jam sebelum `waktu_mulai` s.d. `waktu_selesai` |

* **Pencabutan Akses Seketika:** Apabila status pesanan bukan `paid` (misalnya `cancelled_no_refund`, `cancelled_refund`, atau `completed`), atau waktu server di luar rentang aktif, endpoint `/api/session/zego_token.php` wajib mengembalikan status HTTP **`403 Forbidden`**.

### 3.4 Prosedur Penghapusan Akun via Anonimisasi Data

Pasien dapat mengajukan penghapusan data pribadi melalui formulir **Tiket Bantuan Internal**. Admin mengeksekusi tombol **Anonimkan Akun** dengan prosedur atomik berikut:

1. **Validasi Prasyarat:** Sistem memeriksa apakah terdapat baris `booking` milik pasien dengan `status = 'paid'` dan `waktu_selesai > NOW()`. Jika masih ada sesi aktif, proses ditolak hingga sesi selesai atau dibatalkan agar matriks psikolog tidak terganggu.
2. **Eksekusi Transaksi (`PDO::beginTransaction`):**
   * `DELETE FROM catatan_harian WHERE pasien_id = :id;` (menghapus permanen seluruh jurnal mood terenkripsi).
   * `DELETE FROM notifikasi WHERE user_id = :id;` (menghapus riwayat notifikasi).
   * `UPDATE users SET nama = 'Pengguna Terhapus', email = CONCAT('deleted_', id, '@anon.jiwasapa.local'), password_hash = 'ANONYMIZED', is_active = 0 WHERE id = :id;`
3. **Integritas Audit Keuangan:** Baris riwayat pada tabel `booking` dan `pembayaran` tetap dipertahankan secara anonim agar angka total pendapatan dan audit *refund* pada Portal Admin tidak rusak.

---

## Bagian IV: Personalisasi Matriks Kalender Real 4 Minggu & 4 Mode Layanan

### 4.1 Kalender Real 4 Minggu & Batas Blok Jam Operasional

* **Rentang Kalender Dinamis ($28$ Hari):** Sistem selalu memetakan tanggal aktual selama $4$ minggu penuh ($H+0$ hingga $H+27$) berdasarkan kalender riil server (`Asia/Jakarta`).
* **Atomisasi Blok $1$ Jam (`07:00 – 21:00 WIB`):**
  * Setiap hari operasional terdiri dari $14$ blok slot berdurasi $1$ jam: pukul `07:00`, `08:00`, `09:00`, $\dots$, hingga blok terakhir pukul `20:00` (`20:00–21:00`).
  * Batas jam mulai paling malam berdasarkan durasi sesi agar tidak melewati jam tutup `21:00 WIB`:
    * Durasi $1$ jam: paling malam pukul **`20:00`** (`20:00–21:00`).
    * Durasi $2$ jam: paling malam pukul **`19:00`** (`19:00–21:00`).
    * Durasi $3$ jam: paling malam pukul **`18:00`** (`18:00–21:00`).

### 4.2 Personalisasi Matriks Portal Psikolog

* **Isolasi Data:** Setiap psikolog hanya melihat dan mengubah baris `jadwal_slot` miliknya sendiri (`WHERE psikolog_id = :psikolog_id`).
* **Tata Letak Mingguan ($14$ Baris Jam $\times$ $7$ Kolom Hari):** Dilengkapi tab navigasi **Minggu 1** sampai **Minggu 4** dengan tanggal aktual (contoh: `Sen, 30 Nov` s.d. `Min, 6 Des`) serta tombol **"Salin Pola ke 4 Minggu"** untuk menyalin konfigurasi buka/tutup standar dari minggu aktif ke seluruh $28$ hari tanpa menimpa slot yang sudah `booked`.
* **Interaksi Buka/Tutup Slot & Penyelarasan Status `blocked`:**
  * **Hijau Muda (`available` / Tersedia):** Klik untuk menutup slot menjadi `blocked`.
  * **Abu-abu (`blocked` / Tutup atau Tidak Tersedia):** Klik untuk membuka kembali menjadi `available`. Slot yang otomatis diubah menjadi `blocked` saat psikolog membatalkan sesi secara mendadak (Bagian 5.6) juga dirender sebagai sel **abu-abu** yang seragam sehingga psikolog dapat membukanya kembali apabila kendalanya sudah teratasi.
  * **Biru (`booked` / Dipesan):** Tidak dapat diubah statusnya secara langsung; klik untuk membuka Modal Detail Pasien.
* **Algoritma Penggabungan Blok Vertikal (`rowspan`):** Apabila pasien memesan durasi $2$ atau $3$ jam, seluruh blok jam penyusunnya pada `jadwal_slot` menyimpan nilai `jadwal_slot.booking_id` yang sama. Saat merender matriks HTML, sistem mengelompokkan blok jam berurutan dengan `booking_id` identik: baris jam pertama dirender dengan atribut `rowspan="2"` atau `rowspan="3"` (menampilkan **Nama Pasien**, **Rentang Jam**, dan **Lencana Mode Sesi**), sedangkan baris jam lanjutannya dilewati agar membentuk satu blok **Biru** yang utuh.
* **Modal Detail Pasien:** Memuat tombol **Masuk Ruang ZegoCloud** (aktif saat jam sesi), tombol **Kirim Evaluasi via Gmail** (muncul otomatis setelah `status = 'completed'`), atau tombol **Batalkan Sesi (Refund $100\%$)** (muncul sebelum `waktu_mulai`).

### 4.3 Matriks Agenda Pribadi Pasien & Validasi Anti-Tabrakan

1. **Matriks Agenda Pribadi Pasien ($4$ Baris Minggu $\times$ $7$ Kolom Hari):**
   * Di bagian atas halaman *Jadwal Saya*, ditampilkan **Kartu Sorotan "Sesi Terdekat"** lengkap dengan hitung mundur (*countdown*), nama psikolog, mode layanan, serta tombol aksi cepat (**Masuk Ruang ZegoCloud** / **Lihat E-Ticket & Lokasi**, **Reschedule**, dan **Batalkan Sesi**).
   * Grid $28$ hari menampilkan kartu jadwal dengan kode warna dinamis:
     * **Biru (`Sesi Aktif`):** `status = 'paid'`, `is_rescheduled = 0`, dan `waktu_selesai > sekarang`.
     * **Kuning / Oranye (`Dijadwal Ulang`):** `status = 'paid'`, `is_rescheduled = 1`, dan `waktu_selesai > sekarang`.
     * **Abu-abu (`Selesai`):** `status = 'completed'`. Sesi yang sebelumnya berwarna kuning otomatis bertransisi menjadi **Abu-abu (`Selesai`)** setelah `waktu_selesai` lewat, dengan catatan kecil *"Pernah dijadwal ulang"* pada modal detailnya.
     * **Merah (`Dibatalkan`):** `status = 'cancelled_no_refund'` atau `'cancelled_refund'`.

2. **Alur Pemesanan & Validasi Slot Berurutan Anti-Tabrakan:**
   * Slot yang berstatus `blocked`, `booked`, atau memiliki selisih waktu $< 30$ menit dari waktu sekarang ditampilkan **abu-abu (Tidak Tersedia)** tanpa membocorkan identitas pasien pemesan sebelumnya.
   * **Validasi Transaksional (Backend InnoDB):** Saat pasien memilih tanggal $T$, jam mulai $J$, dan durasi $D \in \{1, 2, 3\}$ jam, backend membuka transaksi database dan mengunci baris slot terkait menggunakan `SELECT ... FROM jadwal_slot WHERE psikolog_id = ? AND tanggal = ? AND jam_mulai IN (...) FOR UPDATE`. Pemesanan hanya disetujui apabila seluruh $D$ blok berurutan berstatus `available` sehingga mustahil menembus slot abu-abu atau terjadi *double booking*.

### 4.4 Empat Mode Konseling & Penguncian Harga

Psikolog menetapkan tarif dasar per $1$ jam untuk masing-masing mode (`tarif_chat`, `tarif_audio`, `tarif_video`, `tarif_tatap_muka`). Total biaya dihitung sebagai:
$$\text{total\_harga} = \text{tarif\_mode} \times \text{durasi\_jam}$$
Nilai ini langsung dikunci pada kolom `booking.total_harga` saat pesanan dibuat sehingga perubahan tarif psikolog di kemudian hari tidak memengaruhi transaksi yang sudah berjalan.

1. **Konseling By Chat (Daring):** Teks *real-time* di ZegoCloud tanpa kamera/mikrofon (`PrivilegeKeyPublish = 0`).
2. **Konseling Audio (Daring):** Panggilan suara dua arah tanpa kamera disertai *in-room chat* sementara.
3. **Konseling Video (Daring):** Tatap muka daring menggunakan kamera, mikrofon, dan *in-room chat* sementara.
4. **Konseling Tatap Muka (Luring):**
   * Dilaksanakan di **Lokasi Praktik Simulasi** yang tertera di `profil_psikolog.alamat_praktik` (contoh: *Klinik JiwaSapa Menteng, Jl. Cikini Raya No. 45, Ruang 2B*).
   * Menggunakan matriks jadwal yang sama dengan mode daring sehingga tidak mungkin bentrok jadwal lintas mode.
   * **Chat Koordinasi Lokasi (ZegoCloud):** Setelah lunas, E-Ticket menampilkan alamat praktik dan tombol **"Chat Koordinasi Lokasi"** (`PrivilegeKeyPublish = 0`, khusus teks) yang aktif mulai $H-24$ jam hingga tepat `waktu_selesai` untuk koordinasi kehadiran tanpa WhatsApp maupun nomor telepon pribadi.

---

## Bagian V: Alur Transaksi End-to-End, Midtrans Sandbox, Pengingat Simetris & Evaluasi Gmail

### 5.1 Diagram Alur Sistem End-to-End

```text
[PASIEN] Pilih Psikolog, Mode (Chat/Audio/Video/Tatap Muka), Durasi (1-3 Jam)
   |     & Slot Jadwal 28 Hari (Syarat: waktu_mulai >= sekarang + 30 menit)
   v
[DB InnoDB Transaction: Lock jadwal_slot -> INSERT booking (status='pending')]
   |
   v
< Cek Variabel .env: MIDTRANS_SIMULATION_MODE >
   |--- false (Online / Sandbox Asli) ---> [Midtrans Snap Popup (Expiry 15m)]
   |                                          |
   |                          +---------------+---------------+
   |                          v (Batal / Expired)             v (Settlement)
   |               [DELETE draf 'pending' &         [Verifikasi API cek_status]
   |                kembalikan slot 'available']              |
   |                                                          |
   +--- true (Offline / Simulasi Lokal) -> [Modal Konfirmasi Lokal] --+
                                                              |       |
                                                              v       v
                                           [DB: booking='paid', pembayaran='paid',
                                                jadwal_slot='booked']
                                                              |
                    +-----------------------------------------+
                    v                                         v
     [Terbit E-Ticket & Invoice]               [Lazy-Cron Pengingat Simetris]
     (Notif Lonceng + Gmail SMTP)              (H-24 Jam & H-1 Jam -> Pasien & Psikolog)
                    |
                    v
     < Sebelum waktu_mulai Tiba >
       |-- Reschedule (>= 30m sebelum sesi) --> Geser slot (FOR UPDATE), is_rescheduled=1
       |-- Batal oleh Pasien -----------------> cancelled_no_refund, forfeited, slot='available'
       |-- Batal oleh Psikolog ---------------> cancelled_refund, refunded_100, slot='blocked'
       |
       v (Tepat pada rentang waktu_mulai s.d. waktu_selesai)
[RUANG SESI ZEGOCLOUD WEB UIKIT (EPHEMERAL)]
  * Chat & Koordinasi Tatap Muka : PrivilegeKeyPublish = 0 (Teks saja)
  * Audio / Video                : Mic/Kamera + In-Room Chat sementara
  * Privasi Mutlak               : Tanpa rekaman & tanpa simpan log chat ke MySQL
       |
       v (Saat waktu_selesai terlewati)
[DB: Auto-Update booking.status = 'completed']
  |-- Pasien   --> Mengisi Ulasan & Rating Bintang 1-5 (DB: ulasan)
  +-- Psikolog --> Kirim Evaluasi Formal via Gmail (Header Reply-To Psikolog,
                   teks klinis TIDAK disimpan di DB; hanya set evaluasi_terkirim=1)
```

### 5.2 Matriks Transisi Status (`booking`, `pembayaran`, `jadwal_slot`)

| Peristiwa / Aksi Sistem | Status `booking` | Status `pembayaran` | Status `jadwal_slot` | Efek Samping & Notifikasi |
| :--- | :--- | :--- | :--- | :--- |
| Pasien klik "Lanjut Bayar" | `pending` | `pending` | `booked` *(dikunci sementara)* | Masa bayar maksimal $15$ menit |
| Batal di Popup / Expired $15$ menit | *(Dihapus dari DB)* | *(Cascade dihapus)* | `available` (`booking_id = NULL`) | Tidak menyisakan data transaksi sampah |
| Pembayaran Lunas (Midtrans / Simulasi) | `paid` | `paid` (`paid_at = NOW()`) | `booked` (`booking_id = id`) | Terbit E-Ticket, Notif Lonceng (Pasien & Psikolog), Gmail Invoice |
| Pasien melakukan *Reschedule* | `paid` (`is_rescheduled = 1`) | `paid` *(tetap)* | Slot lama $\rightarrow$ `available`; Slot baru $\rightarrow$ `booked` | Reset `reminder_h24_sent` & `reminder_h1_sent`, Notif Lonceng + Gmail |
| Pasien Membatalkan Sesi ($0\%$ Refund) | `cancelled_no_refund` | `forfeited` | `available` (`booking_id = NULL`) | Cabut akses ZegoCloud (`403`), spanduk merah E-Ticket, Notif Psikolog |
| Psikolog Membatalkan Sesi ($100\%$ Refund) | `cancelled_refund` | `refunded_100` | `blocked` (`booking_id = NULL`) | Cabut akses ZegoCloud (`403`), masuk Audit Refund Admin, Notif + Gmail Pasien |
| Waktu sesi melewati `waktu_selesai` | `completed` | `paid` *(tetap)* | `booked` *(riwayat)* | Kartu pasien jadi Abu-abu, buka form Ulasan & tombol Evaluasi Gmail |

### 5.3 Integrasi Midtrans Sandbox, Sakelar Mode Simulasi & Pembersihan Draf

* **Batas Waktu Pemesanan & Kedaluwarsa:** Slot hanya bisa dipesan jika `waktu_mulai >= sekarang + 30 menit`, sedangkan *expiry* pembayaran Midtrans ditetapkan $15$ menit untuk menjamin transaksi selesai sebelum sesi dimulai.
* **Kredensial Sandbox & Opsi Override:** Menggunakan `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` dari berkas `.env` secara default, namun otomatis memakai kredensial khusus dari `profil_psikolog` apabila psikolog yang dipilih mengisinya.
* **Sakelar Mode Simulasi Pembayaran (`.env` *Offline Fallback*):**
  * Status sakelar di Portal Admin disimpan langsung pada variabel `MIDTRANS_SIMULATION_MODE=true/false` di file `.env` (tanpa menambah tabel baru di database).
  * Saat **`false` (*Online*)**: Frontend memuat Midtrans Snap Popup sungguhan, lalu setelah pembayaran selesai langsung memanggil `/api/payment/cek_status.php` untuk memverifikasi status ke `GET https://api.sandbox.midtrans.com/v2/{order_id}/status` (`localhost`-ready tanpa Ngrok), selain tetap mendukung endpoint *webhook*.
  * Saat **`true` (*Offline*)**: Sistem melewati pemanggilan API Midtrans dan menampilkan modal konfirmasi pembayaran lokal buatan aplikasi; klik **"Konfirmasi Bayar Lunas"** langsung memanggil `/api/payment/simulate_pay.php` untuk mengesahkan status `paid`.
* **Pembersihan Draf `pending` Otomatis:** Apabila *popup* ditutup sebelum bayar, transaksi dibatalkan, atau melewati $15$ menit (dicek pula secara *lazy-cleanup* saat pemuatan matriks), baris draf `booking` berstatus `pending` langsung dihapus permanen dan slot `jadwal_slot` dilepas kembali menjadi `available`.

### 5.4 Penerbitan E-Ticket & Invoice Ganda

Begitu status berubah menjadi `paid`, sistem secara bersamaan:
1. Memasukkan pemberitahuan ke tabel `notifikasi` milik pasien dan psikolog serta membuka halaman **Detail E-Ticket & Invoice** siap cetak PDF (`window.print()`).
2. Mengirimkan salinan invoice berformat HTML ke alamat Gmail pasien via **PHPMailer SMTP** dengan pengaman *fail-safe* (`try-catch`, batas waktu koneksi $5$ detik) agar transaksi tetap lunas mulus meskipun dijalankan *offline*.

### 5.5 Pengingat Jadwal Sesi Simetris (*Lazy-Cron Reminder*)

Dipicu otomatis setiap kali ada pengguna memuat halaman dashboard/agenda (tanpa perlu konfigurasi *cron daemon* OS di XAMPP):

* **Tahap 1 ($H-24$ Jam):** Terpicu bila $1\text{ jam} < (\text{waktu\_mulai} - \text{sekarang}) \le 24\text{ jam}$ dan `reminder_h24_sent = 0`.
* **Tahap 2 ($H-1$ Jam):** Terpicu bila $0 < (\text{waktu\_mulai} - \text{sekarang}) \le 1\text{ jam}$ dan `reminder_h1_sent = 0`.
* **Simetris Dua Pihak & Dua Saluran:** Setiap pengingat dikirim serentak ke **Pasien** dan **Psikolog** melalui **Notifikasi Lonceng** dan **Email Gmail (*fail-safe* $5$ detik)**:
  * *Konten Pasien:* Kode booking, nama psikolog, mode sesi, jadwal, alamat praktik & pemberitahuan aktifnya *Chat Koordinasi ZegoCloud* (khusus *Tatap Muka* pada $H-24$), tautan E-Ticket/ZegoCloud, serta pengingat batas *reschedule* ($30$ menit sebelum sesi).
  * *Konten Psikolog:* Kode booking, nama pasien, durasi ($1\text{--}3$ jam), mode layanan, serta tautan langsung ke Matriks Portal Psikolog / Ruang ZegoCloud.
* **Aturan Pemesanan Mendadak & Reschedule:** Jika pesanan dibuat dengan jarak $< 24$ jam sebelum `waktu_mulai`, saat lunas sistem langsung menetapkan `reminder_h24_sent = 1` (agar hanya menerima pengingat $H-1$ jam). Jika pasien melakukan *Reschedule*, kedua penanda di-reset sesuai jarak waktu jadwal baru. Sesi berstatus `cancelled_*` dilewati otomatis.

### 5.6 Mekanisme *Reschedule*, Pembatalan, Auto-Selesai & Evaluasi Gmail

1. **Reschedule Kapan Saja ($\ge 30$ Menit Sebelum Sesi) dengan Validasi Durasi `FOR UPDATE`:**
   * Syarat: `sekarang <= waktu_mulai_lama - 30 menit` dan `waktu_mulai_baru >= sekarang + 30 menit`, untuk psikolog, mode, dan durasi $D \in \{1, 2, 3\}$ jam yang sama tanpa biaya tambahan, serta jam selesai baru tidak melewati `21:00 WIB`.
   * Menggunakan transaksi atomik `PDO::beginTransaction` dan mengunci seluruh $D$ blok jam berurutan pada jadwal baru memakai `SELECT ... FOR UPDATE` untuk memastikan semuanya berstatus `available` sebelum melepas slot lama (`available`), mengunci slot baru (`booked`), memperbarui kolom waktu di `booking`, mengatur `is_rescheduled = 1` & `rescheduled_at = NOW()`, me-reset penanda pengingat, menggeser masa aktif token ZegoCloud, dan mengirim notifikasi pembaruan.
2. **Pembatalan oleh Pasien ($0\%$ *Refund*) & Psikolog ($100\%$ *Refund*):**
   * Pasien mendapat dialog peringatan tegas bahwa dana hangus (*non-refundable*) dengan pintasan **"Reschedule Jadwal"**. Konfirmasi pembatalan mengubah `booking.status = 'cancelled_no_refund'`, `pembayaran.status = 'forfeited'`, dan membebaskan `jadwal_slot` menjadi `available`.
   * Pembatalan mendadak oleh psikolog mengubah `booking.status = 'cancelled_refund'`, `pembayaran.status = 'refunded_100'`, mengunci `jadwal_slot` menjadi `blocked`, mencatatnya di laporan Audit Refund Admin, dan memberitahu pasien melalui Notifikasi Lonceng serta Gmail.
3. **Sinkronisasi Otomatis Status Selesai (`completed`):**
   * Dijalankan ringan saat memuat halaman agenda/riwayat:
     `UPDATE booking SET status = 'completed' WHERE status = 'paid' AND waktu_selesai <= NOW();`
4. **Evaluasi Pasca-Sesi Formal via Gmail (*Hybrid Gmail Relay*):**
   * Diinisiasi oleh psikolog pada sesi berstatus `completed`. Alamat email tujuan ditarik otomatis dari `booking.pasien_id` $\rightarrow$ `users.email`.
   * **Jalur Utama (SMTP Aktif):** PHPMailer mengirim email ke Gmail Pasien dengan header `Reply-To: [Gmail Psikolog]` dan `CC: [Gmail Psikolog]`.
   * **Jalur Cadangan (*Offline* / SMTP Nonaktif):** Membuka tautan `https://mail.google.com/mail/?view=cm...` dengan alamat tujuan, subjek kode booking, dan isi ringkasan terisi otomatis.
   * **Nol Penyimpanan Klinis:** Isi teks evaluasi tidak disimpan di MySQL; database hanya menandai `booking.evaluasi_terkirim = 1` dan mengirim pemberitahuan ke lonceng pasien.

---

## Bagian VI: Fitur Pendukung & Spesifikasi Endpoint API (`/api/...`)

### 6.1 Alat Refleksi Diri Mandiri Gratis (100% *Client-Side JS*)

Tersedia gratis tanpa login; seluruh jawaban, perhitungan skor, dan rekomendasi dijalankan di JavaScript *browser* tanpa pernah dikirim maupun disimpan ke database MySQL.

| Instrumen | Fokus Skrining | Jumlah Butir | Rentang Skor & Kategori Indikatif |
| :--- | :--- | :---: | :--- |
| **GAD-7** | Kecemasan (*Generalized Anxiety Disorder*) | $7$ butir ($0\text{--}3$) | $0\text{--}4$ Minimal, $5\text{--}9$ Ringan, $10\text{--}14$ Sedang, $15\text{--}21$ Berat |
| **PHQ-9** | Suasana Hati / Depresi (*Patient Health Questionnaire*) | $9$ butir ($0\text{--}3$) | $0\text{--}4$ Minimal, $5\text{--}9$ Ringan, $10\text{--}14$ Sedang, $15\text{--}19$ Cukup Berat, $20\text{--}27$ Berat |
| **PSS-10** | Stres yang Dirasakan (*Perceived Stress Scale*) | $10$ butir ($0\text{--}4$) | $0\text{--}13$ Stres Rendah, $14\text{--}26$ Stres Sedang, $27\text{--}40$ Stres Tinggi |

Halaman hasil wajib menampilkan *disclaimer* bahwa hasil kuis bukan diagnosis klinis medis serta tombol ajakan (*CTA*) menuju katalog psikolog.

### 6.2 Otomatisasi Artikel Psikoedukasi (*Mode Hybrid*)

* Tanpa CMS manual Admin. Skrip backend melakukan sinkronisasi berkala dari sumber *RSS Feed* kesehatan mental terpercaya ke tabel `artikel_cache`.
* Apabila server sedang *offline* atau sumber RSS tidak dapat dijangkau, aplikasi otomatis menyajikan koleksi artikel kurasi lokal bawaan yang sudah di-*seed* di `artikel_cache`.

### 6.3 Pusat Tiket Bantuan Internal

* Pasien dan psikolog (wajib login) dapat mengirim pertanyaan teknis, kendala pembayaran, atau permohonan penghapusan akun ke tabel `tiket_bantuan`.
* Saat Admin mengirim balasan (`balasan_admin`, ubah `status = 'answered'`), sistem otomatis membuat baris pemberitahuan pada tabel `notifikasi` milik pengirim tiket.

### 6.4 Daftar Spesifikasi Endpoint API Terpadu (`/api/...`)

| Modul | Method & Endpoint | Akses Peran | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| **Auth** | `POST /api/auth/register.php` | Guest | Registrasi pasien baru (`role = 'pasien'`, `password_hash`) |
| **Auth** | `POST /api/auth/login.php` | Guest | Autentikasi email & password, inisialisasi `$_SESSION` |
| **Auth** | `POST /api/auth/logout.php` | Semua Login | Menghapus sesi aktif |
| **Auth** | `POST /api/auth/ganti_password.php` | Semua Login | Verifikasi sandi lama & update `password_hash` |
| **Auth** | `POST /api/auth/lupa_password.php` | Guest | Generate sandi sementara & kirim via PHPMailer SMTP |
| **Psikolog** | `GET /api/psikolog/katalog.php` | Publik | Daftar psikolog (`is_profile_complete = 1`) + filter nama/mode |
| **Psikolog** | `GET /api/psikolog/jadwal.php` | Publik | Ambil matriks $28$ hari milik psikolog spesifik |
| **Psikolog** | `POST /api/psikolog/profil.php` | Psikolog | Update biodata, tarif, alamat praktik & hitung `is_profile_complete` |
| **Psikolog** | `POST /api/psikolog/jadwal_toggle.php` | Psikolog | Ubah status slot (`available` $\leftrightarrow$ `blocked`) & salin pola $4$ minggu |
| **Booking** | `POST /api/booking/create.php` | Pasien | Validasi slot berurutan (`FOR UPDATE`), buat draf `booking` & `pembayaran` |
| **Booking** | `GET /api/booking/agenda.php` | Pasien / Psikolog | Jalankan sync `completed`, lazy-cron reminder, & muat agenda $28$ hari |
| **Booking** | `POST /api/booking/reschedule.php` | Pasien | Pindah $1\text{--}3$ slot atomik (`FOR UPDATE`, $\ge 30$ mnt), set `is_rescheduled = 1` |
| **Booking** | `POST /api/booking/cancel_pasien.php` | Pasien | Batal $0\%$ refund (`cancelled_no_refund`), lepas slot jadi `available` |
| **Booking** | `POST /api/booking/cancel_psikolog.php` | Psikolog | Batal $100\%$ refund (`cancelled_refund`), kunci slot jadi `blocked` |
| **Payment** | `POST /api/payment/snap_token.php` | Pasien | Minta Snap Token Midtrans Sandbox (atau info mode simulasi `.env`) |
| **Payment** | `POST /api/payment/simulate_pay.php` | Pasien | Konfirmasi bayar lunas lokal (aktif hanya jika `MIDTRANS_SIMULATION_MODE=true`) |
| **Payment** | `GET /api/payment/cek_status.php` | Pasien | Verifikasi langsung ke API Midtrans Sandbox (`settlement` $\rightarrow$ `paid`) |
| **Payment** | `POST /api/payment/cancel_draft.php` | Pasien | Hapus draf `pending` & lepaskan slot saat popup dibatalkan/kedaluwarsa |
| **Session** | `GET /api/session/zego_token.php` | Pasien / Psikolog | Validasi IDOR & waktu aktif, terbitkan token ZegoCloud sesuai mode |
| **Session** | `POST /api/session/send_evaluasi.php` | Psikolog | Kirim evaluasi pasca-sesi via Gmail (`Reply-To`) & set `evaluasi_terkirim = 1` |
| **Jurnal** | `GET / POST / PUT / DELETE /api/jurnal/` | Pasien | CRUD jurnal mood terenkripsi `AES-256-CBC` khusus pemilik akun |
| **Ulasan** | `POST /api/ulasan/create.php` | Pasien | Simpan rating ($1\text{--}5$) & komentar untuk sesi `completed` |
| **Notifikasi** | `GET / POST /api/notifikasi/` | Semua Login | Ambil daftar notifikasi lonceng & tandai sudah dibaca (`is_read = 1`) |
| **Tiket** | `GET / POST /api/tiket/` | Semua Login | Buat tiket bantuan (Pasien/Psikolog) & balas tiket (Admin) |
| **Artikel** | `GET /api/artikel/list.php` | Publik | Muat artikel dari `artikel_cache` + sinkronisasi RSS berkala |
| **Admin** | `POST /api/admin/toggle_simulasi.php` | Admin | Ubah `MIDTRANS_SIMULATION_MODE` di berkas `.env` |
| **Admin** | `POST /api/admin/create_psikolog.php` | Admin | Buat akun psikolog baru (`users` + `profil_psikolog`) secara langsung |
| **Admin** | `GET /api/admin/transaksi.php` | Admin | Laporan seluruh transaksi & audit `refunded_100` |
| **Admin** | `POST /api/admin/anonimisasi.php` | Admin | Validasi tanpa sesi aktif & jalankan anonimisasi akun pasien |
| **Admin** | `POST /api/admin/reset_password.php` | Admin | Reset kata sandi manual pengguna saat kondisi *offline* |

---

## Bagian VII: Rancangan Detail Database MySQL (`InnoDB`) & Pemetaan ERD

Seluruh spesifikasi di atas diturunkan ke dalam **$10$ tabel MySQL (`InnoDB`, `utf8mb4_unicode_ci`)** yang terdiri dari **$9$ tabel berelasi** dan **$1$ tabel mandiri (*standalone*)**.

### 7.1 Kamus Data (Data Dictionary) — 10 Tabel

#### 1. `users` (Akun Seluruh Peran)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik pengguna |
| `nama` | `VARCHAR(120)` | `NOT NULL` | Nama lengkap (ditimpa `'Pengguna Terhapus'` saat anonimisasi) |
| `email` | `VARCHAR(150)` | `NOT NULL`, `UNIQUE` | Alamat Gmail aktif |
| `password_hash` | `VARCHAR(255)` | `NOT NULL` | Hash bcrypt dari kata sandi |
| `role` | `ENUM('pasien','psikolog','admin')` | `NOT NULL`, `DEFAULT 'pasien'` | Peran akses pengguna |
| `is_active` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 1` | `1` aktif, `0` nonaktif/dianonimkan |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu pendaftaran |

#### 2. `profil_psikolog` (Detail Layanan & Tarif Psikolog)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `psikolog_id` | `INT UNSIGNED` | `PK`, `FK` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`) | Relasi $1:0..1$ dengan `users` (`role = 'psikolog'`) |
| `spesialisasi` | `VARCHAR(150)` | `NULL` | Bidang keahlian psikolog |
| `bio` | `TEXT` | `NULL` | Ringkasan profil & pendekatan konseling |
| `tarif_chat` | `INT UNSIGNED` | `NOT NULL`, `DEFAULT 0` | Tarif per $1$ jam mode Chat (`0` = nonaktif) |
| `tarif_audio` | `INT UNSIGNED` | `NOT NULL`, `DEFAULT 0` | Tarif per $1$ jam mode Audio (`0` = nonaktif) |
| `tarif_video` | `INT UNSIGNED` | `NOT NULL`, `DEFAULT 0` | Tarif per $1$ jam mode Video (`0` = nonaktif) |
| `tarif_tatap_muka` | `INT UNSIGNED` | `NOT NULL`, `DEFAULT 0` | Tarif per $1$ jam mode Tatap Muka (`0` = nonaktif) |
| `izinkan_3_jam` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Izin opsi durasi sesi $3$ jam |
| `alamat_praktik` | `VARCHAR(255)` | `NULL` | Alamat praktik simulasi (wajib jika `tarif_tatap_muka > 0`) |
| `midtrans_server_key` | `VARCHAR(255)` | `NULL` | Override Server Key Midtrans Sandbox opsional |
| `midtrans_client_key` | `VARCHAR(255)` | `NULL` | Override Client Key Midtrans Sandbox opsional |
| `is_profile_complete` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Syarat tampil di katalog publik (`1` jika valid) |

#### 3. `booking` (Entitas Transaksi Sesi Konseling)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik transaksi booking |
| `kode_booking` | `VARCHAR(30)` | `NOT NULL`, `UNIQUE` | Kode referensi E-Ticket (contoh: `JS-20261130-001`) |
| `pasien_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`) | Referensi akun pasien pemesan |
| `psikolog_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`) | Referensi akun psikolog tujuan |
| `mode_layanan` | `ENUM('chat','audio','video','tatap_muka')` | `NOT NULL` | Mode konseling yang dipilih |
| `tanggal_sesi` | `DATE` | `NOT NULL` | Tanggal pelaksanaan sesi |
| `jam_mulai` | `TIME` | `NOT NULL` | Jam mulai sesi (`07:00:00` s.d. `20:00:00`) |
| `durasi_jam` | `TINYINT UNSIGNED` | `NOT NULL`, `DEFAULT 1` | Durasi sesi ($1$, $2$, atau $3$ jam) |
| `waktu_mulai` | `DATETIME` | `NOT NULL` | Gabungan `tanggal_sesi` + `jam_mulai` (`UTC+7`) |
| `waktu_selesai` | `DATETIME` | `NOT NULL` | `waktu_mulai + durasi_jam` (`UTC+7`) |
| `total_harga` | `INT UNSIGNED` | `NOT NULL` | Total harga terkunci (`tarif_mode * durasi_jam`) |
| `status` | `ENUM('pending','paid','completed','cancelled_no_refund','cancelled_refund')` | `NOT NULL`, `DEFAULT 'pending'` | Status siklus hidup sesi |
| `is_rescheduled` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Penanda pernah dijadwal ulang (warna kuning saat aktif) |
| `rescheduled_at` | `DATETIME` | `NULL` | Waktu terakhir *reschedule* |
| `cancelled_at` | `DATETIME` | `NULL` | Waktu pembatalan (jika dibatalkan) |
| `reminder_h24_sent` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Kunci anti-spam pengingat $H-24$ jam |
| `reminder_h1_sent` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Kunci anti-spam pengingat $H-1$ jam |
| `evaluasi_terkirim` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | Penanda psikolog telah mengirim evaluasi via Gmail |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu pembuatan pesanan |

#### 4. `jadwal_slot` (Atomisasi Matriks $28$ Hari $\times$ $14$ Jam Per Psikolog)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik slot jam |
| `psikolog_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`) | Pemilik slot jadwal |
| `tanggal` | `DATE` | `NOT NULL` | Tanggal slot (dalam jendela $28$ hari) |
| `jam_mulai` | `TIME` | `NOT NULL` | Blok jam mulai (`07:00:00` s.d. `20:00:00`) |
| `status` | `ENUM('available','booked','blocked')` | `NOT NULL`, `DEFAULT 'available'` | Status ketersediaan slot |
| `booking_id` | `INT UNSIGNED` | `NULL`, `FK` $\rightarrow$ `booking(id)` (`ON DELETE SET NULL`) | Referensi transaksi aktif (acuan `rowspan` $2\text{--}3$ jam) |
| *Unique Index* | `uq_psikolog_tanggal_jam` | `UNIQUE (psikolog_id, tanggal, jam_mulai)` | Jaminan level DB anti-duplikasi & anti-*double booking* |

#### 5. `pembayaran` (Catatan Transaksi Midtrans Sandbox / Simulasi)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik catatan pembayaran |
| `booking_id` | `INT UNSIGNED` | `NOT NULL`, `UNIQUE`, `FK` $\rightarrow$ `booking(id)` (`ON DELETE CASCADE`) | Relasi $1:0..1$ dengan `booking` |
| `midtrans_order_id` | `VARCHAR(60)` | `NOT NULL`, `UNIQUE` | ID order untuk API Midtrans / simulasi |
| `metode_pembayaran` | `VARCHAR(50)` | `NULL` | Metode bayar (`bank_transfer`, `gopay`, `qris`, `simulasi_lokal`) |
| `jumlah` | `INT UNSIGNED` | `NOT NULL` | Nominal transaksi (Rupiah) |
| `status` | `ENUM('pending','paid','forfeited','refunded_100')` | `NOT NULL`, `DEFAULT 'pending'` | Status keuangan & audit *refund* |
| `paid_at` | `DATETIME` | `NULL` | Waktu pelunasan terkonfirmasi |

#### 6. `catatan_harian` (Jurnal Mood Pasien Terenkripsi `AES-256-CBC`)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik entri jurnal |
| `pasien_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`) | Pemilik jurnal (isolasi akses mutlak) |
| `tanggal` | `DATE` | `NOT NULL` | Tanggal pencatatan mood |
| `mood_level` | `TINYINT UNSIGNED` | `NOT NULL` | Skala suasana hati ($1\text{--}5$) |
| `isi_terenkripsi` | `TEXT` | `NOT NULL` | Payload `base64(iv_16_byte + ciphertext_aes256cbc)` |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu pembuatan entri |

#### 7. `notifikasi` (Notifikasi Lonceng In-App)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik notifikasi |
| `user_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`) | Penerima notifikasi (Pasien/Psikolog/Admin) |
| `judul` | `VARCHAR(150)` | `NOT NULL` | Judul singkat pemberitahuan |
| `pesan` | `TEXT` | `NOT NULL` | Isi pesan notifikasi |
| `tautan` | `VARCHAR(255)` | `NULL` | URL tujuan saat notifikasi diklik |
| `is_read` | `TINYINT(1)` | `NOT NULL`, `DEFAULT 0` | `0` belum dibaca, `1` sudah dibaca |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu notifikasi diterbitkan |

#### 8. `tiket_bantuan` (Pusat Tiket Bantuan Internal)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik tiket bantuan |
| `user_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE CASCADE`) | Pengirim tiket (Pasien atau Psikolog) |
| `subjek` | `VARCHAR(180)` | `NOT NULL` | Topik keluhan / permintaan anonimisasi |
| `pesan` | `TEXT` | `NOT NULL` | Rincian kendala pengguna |
| `balasan_admin` | `TEXT` | `NULL` | Tanggapan resmi dari Portal Admin |
| `status` | `ENUM('open','answered','closed')` | `NOT NULL`, `DEFAULT 'open'` | Status penanganan tiket |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu pembuatan tiket |

#### 9. `ulasan` (Rating & Komentar Pasca-Sesi)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik ulasan |
| `booking_id` | `INT UNSIGNED` | `NOT NULL`, `UNIQUE`, `FK` $\rightarrow$ `booking(id)` (`ON DELETE CASCADE`) | Maksimal $1$ ulasan per sesi `completed` |
| `pasien_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`) | Pasien pemberi ulasan |
| `psikolog_id` | `INT UNSIGNED` | `NOT NULL`, `FK` $\rightarrow$ `users(id)` (`ON DELETE RESTRICT`) | Psikolog yang dinilai |
| `rating` | `TINYINT UNSIGNED` | `NOT NULL` | Penilaian bintang ($1\text{--}5$) |
| `komentar` | `TEXT` | `NULL` | Komentar singkat opsional |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Waktu pengisian ulasan |

#### 10. `artikel_cache` (Cache Artikel Psikoedukasi — *Standalone*)
| Kolom | Tipe Data | Constraint | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | ID unik artikel |
| `judul` | `VARCHAR(255)` | `NOT NULL` | Judul artikel psikoedukasi |
| `ringkasan` | `TEXT` | `NOT NULL` | Cuplikan isi artikel |
| `sumber_url` | `VARCHAR(255)` | `NOT NULL` | Tautan sumber RSS / artikel kurasi |
| `gambar_url` | `VARCHAR(255)` | `NULL` | Tautan gambar sampul opsional |
| `published_at` | `DATETIME` | `NOT NULL` | Tanggal publikasi artikel |

### 7.2 Matriks Relasi & Kardinalitas ERD (Notasi Crow's Foot)

| Entitas Induk (Parent) | Kardinalitas & Partisipasi | Entitas Anak (Child) | Kunci Penghubung (`PK` $\rightarrow$ `FK`) | Keterangan Bisnis |
| :--- | :---: | :--- | :--- | :--- |
| `users` | $1$ (`\|\|`) $\rightarrow$ $0..1$ (`o\|`) | `profil_psikolog` | `users.id` $\rightarrow$ `profil_psikolog.psikolog_id` | Hanya akun berperan `psikolog` (dibuat Admin) yang memiliki profil praktik |
| `users` | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `jadwal_slot` | `users.id` $\rightarrow$ `jadwal_slot.psikolog_id` | Setiap psikolog memiliki matriks slot $28$ hari pribadi |
| `users` *(Pasien)* | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `booking` | `users.id` $\rightarrow$ `booking.pasien_id` | Satu pasien dapat melakukan banyak pemesanan sesi |
| `users` *(Psikolog)* | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `booking` | `users.id` $\rightarrow$ `booking.psikolog_id` | Satu psikolog dapat melayani banyak transaksi sesi |
| `booking` | $0..1$ (`o\|`) $\rightarrow$ $0..*$ (`o<`) | `jadwal_slot` | `booking.id` $\rightarrow$ `jadwal_slot.booking_id` | Satu booking mengunci $1\text{--}3$ blok slot jam berurutan |
| `booking` | $1$ (`\|\|`) $\rightarrow$ $0..1$ (`o\|`) | `pembayaran` | `booking.id` $\rightarrow$ `pembayaran.booking_id` | Satu booking memiliki maksimal $1$ catatan pembayaran unik |
| `booking` | $1$ (`\|\|`) $\rightarrow$ $0..1$ (`o\|`) | `ulasan` | `booking.id` $\rightarrow$ `ulasan.booking_id` | Satu sesi `completed` dapat diberi maksimal $1$ ulasan |
| `users` *(Pasien)* | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `catatan_harian` | `users.id` $\rightarrow$ `catatan_harian.pasien_id` | Satu pasien dapat menyimpan banyak jurnal mood terenkripsi |
| `users` | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `notifikasi` | `users.id` $\rightarrow$ `notifikasi.user_id` | Satu pengguna dapat menerima banyak notifikasi lonceng |
| `users` | $1$ (`\|\|`) $\rightarrow$ $0..*$ (`o<`) | `tiket_bantuan` | `users.id` $\rightarrow$ `tiket_bantuan.user_id` | Satu pengguna dapat membuka banyak tiket bantuan |
| `artikel_cache` | *Standalone* | — | — | Cache artikel psikoedukasi dari *RSS Feed* & kurasi lokal |

### 7.3 Diagram ERD 10 Tabel (Notasi Crow's Foot ASCII)

```text
+--------------------------+          +-----------------------------------+
|      profil_psikolog     |          |               users               |
+--------------------------+          +-----------------------------------+
| PK,FK psikolog_id        |o|------||| PK id                             |
|       spesialisasi, bio  | (1:0..1) |    nama, email (UQ), password_hash|
|       tarif_chat/audio/  |          |    role (pasien/psikolog/admin)   |
|       video/tatap_muka   |          |    is_active, created_at          |
|       izinkan_3_jam      |          +----+-----+-----+-----+------+-----+
|       alamat_praktik     |               |     |     |     |      |     |
|       midtrans_keys      |        (1:N)  |     |     |     |      | (1:N)
|       is_profile_complete|        ||     |     |     |     |      | ||
+--------------------------+        |      |     |     |     |      | |
                                    v (o<) |     |     |     |      | v (o<)
+--------------------------+  +------------+     |     |     |   +--------------------+
|       jadwal_slot        |  |                  |     |     |   |   catatan_harian   |
+--------------------------+  |    +-------------+     |     |   +--------------------+
| PK    id                 |  |    | (pasien_id)       |     |   | PK    id           |
| FK    psikolog_id        |<-+    |                   |     |   | FK    pasien_id    |
|       tanggal, jam_mulai |       |   (psikolog_id)   |     |   |       tanggal      |
|       status             |       v (o<)              v (o<)|   |       mood_level   |
| FK    booking_id (NULL)  |o<--+ +------------------------------+ |       isi_terenkripsi|
+--------------------------+    | |           booking            | |  (AES-256-CBC)     |
                                | +------------------------------+ +--------------------+
                                +-| PK id                        |
                                  |    kode_booking (UQ)         |
+--------------------------+      | FK pasien_id, FK psikolog_id |  +--------------------+
|        pembayaran        |      |    mode_layanan, durasi_jam  |  |     notifikasi     |
+--------------------------+      |    waktu_mulai, waktu_selesai|  +--------------------+
| PK    id                 |      |    total_harga, status       |  | PK    id           |
| FK    booking_id (UQ)    |o|---||    is_rescheduled            |  | FK    user_id      |<-+
|       midtrans_order_id  |(1:0..1)   reminder_h24/h1_sent      |  |       judul, pesan   |  |
|       metode_pembayaran  |      |    evaluasi_terkirim         |  |       tautan, is_read|  |
|       jumlah, status     |      +---------------+--------------+  +--------------------+  |
|       paid_at            |                      |                                         |
+--------------------------+                      | (1:0..1)                                |
                                                  v (o|)                                    |
+--------------------------+      +------------------------------+  +--------------------+  |
|      artikel_cache       |      |            ulasan            |  |   tiket_bantuan    |  |
|       (Standalone)       |      +------------------------------+  +--------------------+  |
+--------------------------+      | PK    id                     |  | PK    id           |  |
| PK id, judul, ringkasan  |      | FK    booking_id (UQ)        |  | FK    user_id      |<-+
|    sumber_url, gambar_url|      | FK    pasien_id, psikolog_id |  |       subjek, pesan  |
|    published_at          |      |       rating (1-5), komentar |  |       balasan_admin|
+--------------------------+      +------------------------------+  |       status       |
                                                                    +--------------------+
Keterangan Notasi Crow's Foot:
|| = Satu & Wajib (Partisipasi Total)
o| = Nol atau Satu (Opsional)
o< = Nol atau Banyak (Opsional)
```