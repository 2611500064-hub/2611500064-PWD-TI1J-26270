# Laporan Praktikum Pertemuan 12 — Pemrograman Web Dasar (IS205)

**Topik:** Implementasi Operasi CREATE (MySQLi Prepared Statement)  
**Mahasiswa:** Azhar Nashrullah  
**NIM:** 2611500064  
**Program Studi:** Teknik Informatika  

---

## Catatan Pengerjaan & Pengujian

### 1. Penyiapan Lingkungan Kerja & Basis Data (Tahap Awal)

Sebelum menulis logika penyimpanan data baru, dilakukan duplikasi proyek dari pertemuan sebelumnya dan pengecekan kesiapan server lokal:

| Komponen | Keterangan & Status Pengecekan |
| :--- | :--- |
| **Direktori Kerja** | Menyalin seluruh berkas `pertemuan-11/` ke folder baru `pertemuan-12/` (`index.php`, `koneksi.php`, `fungsi.php`, `script.js`, `style.css`, `db_pwd_2611500064.sql`, dan folder `img/`). Folder lama tetap dibiarkan sebagai arsip. |
| **Koneksi & Tampilan** | Menambahkan `mysqli_set_charset($koneksi, "utf8mb4")` pada `koneksi.php` serta kelas notifikasi `.form-feedback-success` dan `.form-feedback-error` di `style.css`. |
| **Server Lokal (Laragon)** | Service Apache dan MySQL berjalan normal; halaman `pertemuan-12/` tampil sesuai baseline P11 tanpa galat PHP. |
| **Struktur Tabel MySQL** | Database `db_pwd_2611500064` dengan tabel `tbl_kontak_2611500064` telah diverifikasi di phpMyAdmin (kolom `id` sebagai `PRIMARY KEY` `AUTO_INCREMENT` beserta 8 kolom data kontak lainnya). |