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

---

### 2. Penerapan Session & Validasi Sisi Server (Tahap Kedua)

Pada tahap ini ditambahkan mekanisme penangkapan request `POST` dan filter masukan di sisi PHP sebelum data diteruskan ke database:

1. **Inisialisasi Session:** Memanggil `session_start()` di baris teratas `index.php` sebelum output HTML untuk menampung pesan umpan balik sementara dan data masukan lama.
2. **Sanitasi & Aturan Validasi Input:**
   - Seluruh input teks (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `prodi`, `pesan`) divalidasi menggunakan `is_string()` dan dibersihkan spasinya memakai `trim()`.
   - Panjang `nama` dibatasi 3–50 karakter, `email` dicek memakai `FILTER_VALIDATE_EMAIL`, `semester` dicek memakai `FILTER_VALIDATE_INT` (rentang 1–14), dan `tanggal` divalidasi format `YYYY-MM-DD` beserta keabsahan kalender via `checkdate()`.
   - Pilihan `jenis_pesan`, `prodi`, dan array `minat[]` dicocokkan terhadap daftar nilai yang diizinkan (`whitelist`), sedangkan `pesan` wajib terisi maksimal 300 karakter.
3. **Verifikasi Pengujian:**
   - Pengisian formulir sesuai aturan menampilkan notifikasi sukses dan melakukan pengalihan halaman (*redirect*).
   - Pengujian langsung ke validasi PHP (dengan menonaktifkan sementara atribut `data-validation` pada elemen `<form>` lalu mengembalikannya semula) berhasil menampilkan pesan galat dan menjaga isian sebelumnya tetap tampil pada kolom formulir.