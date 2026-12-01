# Sistem Pengaduan Layanan Sekolah — SMK PGRI 2 Ponorogo

Aplikasi web berbasis **PHP & MySQL** untuk menampung, mengelola, dan memantau pengaduan maupun aspirasi siswa dan warga sekolah secara terstruktur, dengan antarmuka **Liquid Glass** yang modern dan nyaman digunakan.

---

## Fitur Utama

- **Halaman Welcome (`index.html`)**: Halaman pembuka yang menjelaskan fungsi layanan, keunggulan, alur pengaduan, dan akses menuju halaman login.
- **Autentikasi Multi-Role (`login.html` & `proses_login.php`)**: Mendukung tiga peran pengguna (*Pelapor*, *Petugas*, *Admin*) dengan tombol tampilkan/sembunyikan password serta pengisian cepat akun uji.
- **Dashboard Pelapor (`pelapor.php`)**:
  - Ringkasan jumlah pengaduan (*Total*, *Baru*, *Diproses*, *Selesai*).
  - Formulir pembuatan pengaduan baru dengan penomoran tiket otomatis (`ADU-YYYYMMDD-XXX`).
  - Riwayat pengaduan pribadi lengkap dengan pencarian *real-time* dan filter status.
- **Dashboard Petugas (`petugas.php`)**:
  - Ringkasan seluruh laporan masuk.
  - Pencarian & filter status laporan.
  - Pembaruan status pengaduan (*Baru* → *Diproses* → *Selesai*).
- **Dashboard Admin (`admin.php`)**:
  - Ringkasan jumlah akun berdasarkan *role*.
  - Tambah dan hapus akun pengguna (*Pelapor*, *Petugas*, *Admin*).
  - Pencarian & filter daftar akun.
- **Tema Liquid Glass (Terang & Gelap)**: Pergantian mode tampilan yang tersimpan otomatis di browser (`localStorage`).

---

## Teknologi yang Digunakan

- **Backend**: PHP (Native + MySQLi)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3 (*Liquid Glass Design System*), JavaScript
- **UI Library**: Bootstrap 5.3.3 & Bootstrap Icons 1.11.3
- **Server Lokal**: XAMPP (Apache & MySQL)

---

## Struktur Proyek

```text
pengaduan_sekolah/
├── assets/
│   ├── css/
│   │   └── liquid-glass.css   # Sistem desain Liquid Glass (tema terang & gelap)
│   └── js/
│       └── liquid-ui.js       # Pengelola tema & filter pencarian tabel
├── admin.php                  # Dashboard Administrator (kelola akun)
├── index.html                 # Halaman Welcome utama
├── koneksi.php                # Konfigurasi koneksi database MySQL
├── login.html                 # Halaman Login
├── logout.php                 # Proses keluar & hapus sesi
├── pelapor.php                # Dashboard Pelapor (buat & pantau aduan)
├── petugas.php                # Dashboard Petugas (kelola status aduan)
├── proses_login.php           # Proses verifikasi login & pengalihan role
└── README.md                  # Dokumentasi proyek
```

---

## Cara Menjalankan di Lokal (XAMPP)

> **Penting:** Aplikasi ini menggunakan PHP dan MySQL, sehingga **harus dijalankan melalui server Apache (XAMPP)**, bukan melalui VS Code Live Server (`127.0.0.1:5500`).

1. Pastikan folder proyek berada di dalam direktori `htdocs` XAMPP:
   ```text
   C:\xampp\htdocs\pengaduan_sekolah
   ```
2. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
3. Pastikan database bernama `pengaduan_sekolah` sudah dibuat di **phpMyAdmin** (`http://localhost/phpmyadmin`) dengan tabel `users`, `categories`, dan `complaints` sesuai konfigurasi di `koneksi.php`:
   - Host: `localhost`
   - User: `root`
   - Password: *(kosong)*
   - Database: `pengaduan_sekolah`
4. Buka browser dan akses:
   ```text
   http://localhost/pengaduan_sekolah/
   ```

---

## Akun Uji Default

| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` |
| **Petugas** | `petugas1` | `petugas123` |
| **Pelapor (Siswa)** | `siswa1` | `siswa123` |
