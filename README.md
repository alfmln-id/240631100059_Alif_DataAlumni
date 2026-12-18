# SIJ Alumni Connect — Buku Kontak & Direktori Alumni Sekolah Indonesia Jeddah

Aplikasi web direktori alumni berbasis **CodeIgniter 3 (MVC Architecture)** untuk pendataan jejaring akademik, karier profesional, dan kontak lulusan **Sekolah Indonesia Jeddah (SIJ), Kingdom of Saudi Arabia**.

## Identitas Mahasiswa
- **Nama:** [Nama Lengkap Kamu]
- **NIM:** [NIM Kamu]
- **Kelas:** [Kelas Kamu]
- **Mata Kuliah:** Pemrograman CMS
- **Dosen Pengampu:** [Nama Dosen Pengampu]

---

## Fitur Utama

### 1. Akses Alumni / Pengguna Terdaftar
- **Gerbang Masuk & Direktori:** Filter alumni berdasarkan kategori tujuan (*Kuliah Indonesia*, *Timur Tengah & Luar Negeri*, *Bekerja*), filter tahun lulus, pencarian cepat, dan *pagination*.
- **Visualisasi Statistik Real-Time:** Ringkasan KPI angkatan serta diagram donat (*Chart.js*) untuk memetakan proporsi studi lanjut dan karier.
- **Kartu Digital Alumni (E-Card):** Modal kartu identitas alumni dengan fitur unduh gambar (`.png`) via `html2canvas` serta penyamaran nomor kontak otomatis untuk menjaga privasi.
- **Pengajuan Pembaruan Data Mandiri:** Formulir pengajuan koreksi data yang disusun ke pesan WhatsApp Koordinator/Admin SIJ.
- **Mode Cetak Resmi:** Tata letak cetak (`Ctrl + P`) berformat kop surat institusi.

### 2. Akses Pengelola / Administrator
- **Portal Login Tersembunyi:** Autentikasi berbasis *session* tanpa menampilkan tautan admin di halaman publik.
- **Manajemen Data Lengkap (CRUD):** Tambah, ubah, dan hapus data alumni (dengan konfirmasi SweetAlert2) beserta unggah foto profil (`.jpg`, `.png`, `.webp`) dan pembersihan file lama otomatis.
- **Import / Export Data (CSV):** Impor data massal menggunakan template `.csv`, ekspor data, serta salin daftar kontak pada halaman aktif.

---

## Teknologi yang Digunakan
- **Backend:** PHP 7.4 / 8.x, Framework **CodeIgniter 3**
- **Database:** MySQL / MariaDB (`db_alumni_sij`)
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Plus Jakarta Sans, Light & Dark Mode
- **Library Pendukung:** Chart.js 4, SweetAlert2, html2canvas

---

## Cara Instalasi & Menjalankan Proyek

1. **Salin Folder Proyek**
   Letakkan folder proyek ke dalam direktori web server lokal (misalnya `C:\xampp\htdocs\alumni_sij`).

2. **Import Database**
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru bernama **`db_alumni_sij`**.
   - Pilih tab **Import**, lalu unggah file **`db_alumni_sij.sql`** yang tersedia di dalam folder proyek.

3. **Konfigurasi Base URL & Database**
   - Pastikan `application/config/config.php` mengarah ke:
     ```php
     $config['base_url'] = 'http://localhost/alumni_sij/';
     ```
   - Sesuaikan koneksi database di `application/config/database.php` (`hostname`: `localhost`, `username`: `root`, `password`: `""`, `database`: `db_alumni_sij`).

4. **Jalankan Aplikasi**
   - **Gerbang Masuk Alumni:** `http://localhost/alumni_sij/alumni/login_alumni`
     - **Username:** `alumni`
     - **Password:** `sij2026`
   - **Halaman Login Admin:** `http://localhost/alumni_sij/alumni/admin` atau `http://localhost/alumni_sij/admin`
     - **Username:** `admin`
     - **Password:** `sij2024`

---

## Struktur Arsitektur MVC
- `application/controllers/Alumni.php` — Pengendali alur aplikasi, autentikasi *session*, validasi form, upload foto, serta import/export CSV.
- `application/models/Alumni_model.php` — Pengelola *query* database, pencarian multi-kriteria, *pagination*, dan agregasi statistik.
- `application/views/alumni/` — Antarmuka pengguna (`index.php`, `login.php`, `tambah.php`, `edit.php`).
- `application/views/errors/html/error_404.php` — Halaman error 404 kustom selaras dengan identitas visual aplikasi.

---

## Pernyataan Integritas Akademik & Sumber Bantuan
- Seluruh data alumni pada `db_alumni_sij.sql` merupakan data contoh (*dummy*) untuk keperluan pengujian dan tidak memuat data pribadi sensitif pihak lain.
- Pengembangan kode, antarmuka, dan dokumentasi dibantu oleh AI (**Gemini**) sebagai alat bantu pembelajaran serta telah diperiksa, diuji, dan dipahami oleh penyusun.
