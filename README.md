# SIJ Alumni Connect — Buku Kontak & Direktori Alumni Sekolah Indonesia Jeddah

Aplikasi web direktori alumni berbasis **CodeIgniter 3 (MVC Architecture)** untuk pendataan jejaring akademik, karier profesional, dan kontak lulusan **Sekolah Indonesia Jeddah (SIJ), Kingdom of Saudi Arabia**. Proyek ini disusun untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah Pemrograman CMS.

---

## Identitas Mahasiswa
- **Nama:** Alif Maulana
- **NIM:** 240631100059
- **Kelas:** 5B
- **Mata Kuliah:** Pemrograman CMS
- **Dosen Pengampu:** Krisna Raditya Pratama, M.Pd.

---

## Fitur Utama

### 1. Akses Publik (Pengunjung & Alumni)
- **Direktori & Pencarian Cepat:** Filter alumni berdasarkan kategori tujuan (*Kuliah Indonesia*, *Timur Tengah & Luar Negeri*, *Bekerja*), filter lintas angkatan/tahun lulus, serta pencarian nama, universitas, atau nomor kontak.
- **Visualisasi Statistik Real-Time:** Ringkasan KPI angkatan serta diagram lingkaran interaktif (*Chart.js*) untuk memetakan proporsi studi lanjut dan karier alumni.
- **Kartu Digital Alumni (E-Card) & QR Code:** Tampilan kartu identitas digital resmi lengkap dengan QR Code yang terhubung langsung ke chat WhatsApp alumni, serta fitur unduh kartu dalam format gambar (`.png`).
- **Pengajuan Pembaruan Data Mandiri:** Formulir publik terintegrasi dengan WhatsApp Koordinator/Admin SIJ untuk memudahkan alumni mengajukan koreksi data tanpa memerlukan akses admin.
- **Ekspor & Cetak Kop Resmi:** Unduh seluruh data ke format `.csv` (*Excel-ready*), salin daftar kontak massal, serta mode cetak (`Ctrl + P`) dengan tata letak kop surat resmi institusi.

### 2. Akses Pengelola / Administrator (Role-Based Access)
- **Portal Login Tersembunyi:** Autentikasi berbasis *session* tanpa menampilkan tautan admin pada halaman publik.
- **Manajemen Data Lengkap (CRUD):** Tambah, ubah, dan hapus data alumni beserta unggah foto profil (`.jpg`, `.png`, `.webp`) dengan pembersihan file foto lama otomatis.
- **Import Data Massal (CSV):** Unggah ratusan data alumni sekaligus menggunakan template `.csv` standar.

---

## Teknologi yang Digunakan
- **Backend:** PHP 7.4 / 8.x, Framework **CodeIgniter 3**
- **Database:** MySQL / MariaDB (`db_alumni_sij`)
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Plus Jakarta Sans, Light & Dark Mode
- **Library Pendukung:** Chart.js 4, SweetAlert2, html2canvas, API QR Code

---

## Cara Instalasi & Menjalankan Proyek

1. **Salin Folder Proyek**
   Letakkan folder `alumni_sij` ke dalam direktori web server lokal (misalnya `C:\xampp\htdocs\alumni_sij`).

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
   - **Halaman Publik:** `http://localhost/alumni_sij/`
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
- Seluruh data alumni yang tersimpan di dalam database (`db_alumni_sij.sql`) merupakan **data contoh (dummy)** yang dibuat untuk keperluan pengujian dan simulasi akademik, bukan data pribadi sensitif milik pihak lain.
- Pengembangan struktur kode, perancangan skema database, dan penyusunan dokumentasi aplikasi ini dilakukan dengan bantuan asisten AI (**Gemini**) sebagai alat bantu pembelajaran, serta telah dipahami, diuji, dan disesuaikan sepenuhnya oleh penyusun.
