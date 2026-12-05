# Sistem Informasi Manajemen Parkir (SIM Parkir)

Aplikasi web berbasis **CodeIgniter 3** dan **Bootstrap 5** untuk mengelola operasional parkir kendaraan secara terpusat, mulai dari pencatatan kendaraan masuk, perhitungan tarif otomatis saat keluar, pembayaran, pelaporan pendapatan, hingga pencatatan audit log pengguna.

## Fitur Utama

* **Autentikasi & Role-Based Access Control (RBAC):** Pembagian hak akses ketat antara **Admin** (kelola tarif, akun petugas, laporan, dan audit log) dan **Petugas** (operasional kendaraan masuk, keluar, dan pembayaran).
* **Validasi Plat Nomor (TNKB Indonesia):** Menggunakan *Regular Expression* untuk memvalidasi dan menormalisasi nomor polisi standar maupun khusus serta mencegah input acak.
* **Kontrol Kapasitas & Duplikasi:** Pembatasan otomatis slot parkir aktif (maksimal 10 kendaraan) serta pencegahan transaksi ganda pada nomor polisi yang masih parkir.
* **Snapshot Tarif & Kalkulasi Otomatis:** Menyimpan salinan tarif saat kendaraan masuk agar konsisten meski tarif master diubah, serta menghitung durasi pembulatan ke atas (minimal 1 jam, mendukung parkir lintas hari).
* **Pembayaran & Bukti Cetak:** Validasi nominal bayar, perhitungan kembalian otomatis secara atomik (*database transaction*), serta struk siap cetak.
* **Dashboard, Laporan & Audit Log:** Statistik harian dengan grafik batang **Chart.js**, riwayat transaksi multi-filter, **Export CSV** untuk Microsoft Excel, serta log aktivitas dan login.

## Teknologi yang Digunakan

* **Backend:** PHP 8.x, CodeIgniter 3 (MVC Architecture)
* **Database:** MySQL (`db_parkir_ci3`)
* **Frontend:** HTML5, Bootstrap 5, Bootstrap Icons, Chart.js
* **Web Server:** Apache (Laragon / XAMPP dengan `mod_rewrite`)

## Struktur Folder Utama

* `application/controllers/` — Alur logika aplikasi dan validasi request (`Auth`, `Dashboard`, `Parking`, `Vehicle_types`, `Users`, `Reports`, `Logs`)
* `application/models/` — Query dan operasi database MySQL
* `application/views/` — Antarmuka pengguna (UI) per modul dan layout
* `application/core/MY_Controller.php` — Middleware autentikasi session dan pembatasan role
* `db_parkir_ci3.sql` — File skema dan data awal database MySQL

## Cara Instalasi & Menjalankan Lokal

1. **Clone Repository**
   ```bash
   git clone [https://github.com/Raynard15/sistem-parkir-ci3.git](https://github.com/Raynard15/sistem-parkir-ci3.git)