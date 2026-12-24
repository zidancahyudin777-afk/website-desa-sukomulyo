# Website Resmi Pemerintah Desa Sukomulyo

Portal web terpadu Pemerintah **Desa Sukomulyo**, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur. Aplikasi ini berfungsi sebagai sarana keterbukaan informasi publik, pelayanan administrasi warga secara daring, promosi potensi desa, serta kanal pengaduan masyarakat.

---

## 1. Tentang Program & Fitur Utama

### Halaman Publik (Warga)
- **Beranda**: Hero banner full-viewport dinamis (gambar slider yang dikelola admin), berita terbaru, layanan cepat, statistik desa, dan sorotan potensi desa.
- **Profil Desa** (`/profil`): Sejarah desa, visi dan misi, nilai dasar, struktur organisasi dan tata kerja (SOTK), data wilayah & kependudukan, serta peta wilayah.
- **Layanan Publik**:
  - **E-Surat** (`/layanan/e-surat`): Pengajuan surat keterangan/administrasi daring yang tersimpan permanen di database dengan enkripsi data pribadi (NIK dan No. HP) serta bukti kode registrasi.
  - **E-Lapor** (`/layanan/e-lapor`): Kanal pengaduan dan aspirasi warga dengan nomor tiket otomatis.
  - **Lacak Tiket E-Lapor** (`/layanan/e-lapor/lacak`): Pemantauan status dan tanggapan petugas berdasarkan nomor tiket.
  - **Kebijakan Privasi & Persetujuan** (`/kebijakan-privasi`): Informasi pemrosesan data sesuai UU PDP No. 27 Tahun 2022 beserta checkbox persetujuan wajib pada formulir E-Surat dan E-Lapor.
- **Berita & Informasi** (`/berita`, `/berita/{slug}`): Artikel berita desa, berita utama, kategori, pencarian, dan pengumuman resmi pemerintah desa.
- **Galeri Kegiatan** (`/galeri`): Dokumentasi foto kegiatan desa dengan filter kategori dan lightbox pratinjau.
- **Potensi Desa**:
  - **Destinasi Wisata** (`/potensi/wisata`)
  - **Katalog UMKM** (`/potensi/umkm`)
  - **Karya & Inovasi Warga** (`/potensi/karya-warga`)

### Panel Admin (`/admin`)
- Autentikasi berbasis session dengan `AdminMiddleware` dan rate limiting login.
- **Dashboard**: Ringkasan statistik permohonan E-Surat, laporan E-Lapor, total konten publik, serta antrean terbaru.
- **Manajemen E-Surat & E-Lapor**: Filter, pencarian, halaman detail (menampilkan NIK/HP/kontak terdekripsi khusus admin), pembaruan status, dan catatan/tanggapan petugas.
- **Manajemen Konten**: CRUD lengkap untuk **Hero Beranda**, **Berita & Pengumuman**, **Galeri**, **Destinasi Wisata**, **Katalog UMKM**, dan **Karya & Inovasi Warga** beserta unggah gambar dan status terbit.
- **Manajemen Admin**: Tambah, edit, dan reset password akun admin (dilindungi agar tidak dapat menghapus diri sendiri maupun admin terakhir).
- **Ganti Password**: Pembaruan kata sandi akun admin yang sedang masuk.
- **Audit Log**: Catatan aktivitas admin saat melihat atau memperbarui data sensitif warga.

---

## 2. Teknologi yang Digunakan

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: Blade Templates, Bootstrap 5, Vite
- **Database**: SQLite (`database/database.sqlite`)
- **Ikon & Font**: Inline SVG, Google Fonts (`Lora` & `Plus Jakarta Sans`)

---

## 3. Struktur Singkat & Konfigurasi

- `.env`: Konfigurasi aplikasi (`APP_ENV`, `APP_DEBUG`, `APP_URL`, `DB_CONNECTION`, dll.).
- `database/database.sqlite`: Berkas basis data SQLite utama.
- `storage/app/public/`: Penyimpanan unggahan gambar (`hero/`, `berita/`, `galeri/`, `wisata/`, `umkm/`, `karya-warga/`), ditautkan ke `public/storage` melalui `php artisan storage:link`.
- `public/images/logo/`: Logo resmi Kabupaten Penajam Paser Utara (`logo-ppu.png`) dan ikon favicon di `public/`.

---

## 4. Cara Menjalankan di Lokal (Development)

### Prasyarat
- PHP 8.3+ (dengan ekstensi `pdo_sqlite`, `sqlite3`, `gd`, `mbstring`, `openssl`)
- Composer
- Node.js & NPM
- Laragon / XAMPP / PHP built-in server

### Langkah Instalasi
1. Pasang dependensi PHP:
   ```bash
   composer install
   ```
2. Salin konfigurasi lingkungan (jika `.env` belum ada):
   ```bash
   copy .env.example .env
   ```
3. Buat kunci enkripsi aplikasi:
   ```bash
   php artisan key:generate
   ```
4. Pastikan pada `.env` diatur `DB_CONNECTION=sqlite` dan file `database/database.sqlite` tersedia.
5. Jalankan migrasi dan seeder awal:
   ```bash
   php artisan migrate --seed
   ```
   > **Catatan Seeder:** Seeder akun admin dirancang aman dan tidak menimpa kata sandi akun admin yang sudah ada apabila `db:seed` dijalankan ulang.
6. Buat tautan storage publik:
   ```bash
   php artisan storage:link
   ```
7. Pasang dependensi frontend dan build aset:
   ```bash
   npm install
   npm run build
   ```
   *(Gunakan `npm run dev` hanya saat pengembangan aktif; setelah selesai, jalankan `npm run build` dan pastikan `public/hot` tidak tertinggal).*
8. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.
9. **Troubleshooting tampilan/CSS tidak termuat**: Jika halaman tampak polos atau mencari server Vite, hapus file `public/hot` lalu jalankan ulang `npm run build`.

---

## 5. Panduan Penggunaan untuk Warga (Publik)

- **Mengajukan E-Surat**: Buka menu **Layanan Publik → Pelayanan Surat (E-Surat)** (`/layanan/e-surat`), lengkapi data diri dan keperluan surat, centang persetujuan **Kebijakan Privasi**, lalu kirim dan simpan **kode registrasi** yang muncul.
- **Membuat E-Lapor**: Buka **Layanan Publik → Pengaduan Warga (E-Lapor)** (`/layanan/e-lapor`), pilih kategori, tulis uraian laporan, centang persetujuan **Kebijakan Privasi**, kirim, dan simpan **nomor tiket**.
- **Melacak Tiket E-Lapor**: Buka halaman **Lacak Tiket** (`/layanan/e-lapor/lacak`), masukkan nomor tiket untuk melihat status dan tanggapan resmi petugas desa.
- **Informasi & Potensi Desa**: Jelajahi menu **Profil Desa**, **Berita & Informasi**, **Galeri**, dan **Potensi Desa** (Wisata, UMKM, Karya Warga).

---

## 6. Panduan Penggunaan untuk Admin

1. **Masuk ke Panel Admin**: Buka `/admin/login` dan masuk dengan akun administrator resmi.
2. **Dashboard** (`/admin`): Pantau jumlah permohonan E-Surat, laporan E-Lapor, total konten terbit, dan daftar antrean terbaru.
3. **E-Surat** (`/admin/surat`): Filter berdasarkan status, cari nama/nomor registrasi, buka detail untuk melihat NIK & No. HP terdekripsi, lalu perbarui status dan catatan petugas.
4. **E-Lapor** (`/admin/lapor`): Filter status, buka detail laporan, lalu perbarui status dan isi tanggapan resmi untuk warga.
5. **Kelola Konten**:
   - **Hero Beranda** (`/admin/hero`): Unggah dan atur urutan foto latar depan beranda beserta judul/subjudul opsional.
   - **Berita & Pengumuman** (`/admin/berita`), **Galeri** (`/admin/galeri`), **Destinasi Wisata** (`/admin/wisata`), **Katalog UMKM** (`/admin/umkm`), **Karya & Inovasi Warga** (`/admin/karya-warga`): Tambah, ubah, hapus, unggah foto, dan atur visibilitas terbit.
6. **Manajemen Admin** (`/admin/admins`): Tambah admin baru, ubah nama/email, atau reset kata sandi admin lain (sistem mencegah penghapusan diri sendiri atau admin terakhir).
7. **Ganti Password** (`/admin/password`): Ubah kata sandi akun Anda secara berkala.
8. **Audit Log** (`/admin/audit-log`): Tinjau riwayat akses dan perubahan data sensitif oleh admin.

> **Penting:** Segera ganti kata sandi default admin setelah instalasi awal sebelum aplikasi digunakan secara publik.

---

## 7. Keamanan, Privasi & Retensi Data (UU PDP)

- **Enkripsi Data Pribadi**: Kolom sensitif (`nik_encrypted`, `no_hp_encrypted` pada E-Surat; `kontak_encrypted` pada E-Lapor) disimpan menggunakan `encrypted` cast Laravel, sementara `nik_hash` menggunakan HMAC-SHA256.
- **Persetujuan Warga (Consent)**: Formulir E-Surat dan E-Lapor mewajibkan persetujuan eksplisit terhadap [Kebijakan Privasi](/kebijakan-privasi) dengan pencatatan waktu `persetujuan_pada`.
- **Audit Log**: Setiap kali admin membuka detail atau mengubah status E-Surat/E-Lapor, sistem mencatat aktor, waktu, dan kode referensi ke tabel `audit_logs` tanpa menyimpan NIK/No. HP plaintext.
- **Retensi & Anonimisasi Data**:
  - Simulasi (dry-run) data yang memenuhi batas retensi 365 hari:
    ```bash
    php artisan pdp:bersihkan --hari=365 --dry-run
    ```
  - Menjalankan anonimisasi data sensitif yang sudah selesai/ditolak melewati batas retensi:
    ```bash
    php artisan pdp:bersihkan --hari=365
    ```
  - Perintah ini juga terjadwal berjalan otomatis setiap hari pukul `02:00` pada `routes/console.php`.
- **Backup Database**: Salin `database/database.sqlite` ke penyimpanan aman di luar folder proyek secara berkala.

---

## 8. Checklist Deploy ke Produksi / Hosting

- [ ] Ubah `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-desa.go.id`, `SESSION_SECURE_COOKIE=true`.
- [ ] Arahkan *document root* web server ke folder `public/`.
- [ ] Aktifkan HTTPS/SSL pada domain.
- [ ] Pastikan tidak ada file backup `.bak` di dalam server web.
- [ ] Atur izin folder `storage/` dan `bootstrap/cache/` agar dapat ditulis oleh web server (di Linux).
- [ ] Jalankan perintah deployment:
  ```bash
  php artisan migrate --force
  php artisan storage:link
  npm run build
  php artisan optimize
  ```
- [ ] Ganti kata sandi default admin dan uji seluruh halaman publik serta panel admin di perangkat seluler dan desktop.

---

## 9. Hak Cipta

&copy; {{ Pemerintah Desa Sukomulyo }} — Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur.
