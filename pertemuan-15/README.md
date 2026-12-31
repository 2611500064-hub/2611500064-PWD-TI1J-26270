# Catatan Praktikum PWD — Pertemuan 15

## Ringkasan Proyek
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)
- **Penyusun:** Azhar Nashrullah (`2611500064`)
- **Folder Kerja:** `pertemuan-15/` (acuan awal dari salinan `pertemuan-14/`)
- **Basis Data & Tabel:** `db_pwd_2611500064` — `tbl_kontak_2611500064`

## Log Pengerjaan Bertahap

### Persiapan & Validasi Baseline (A–C)
- Salinan berkas inti dari `pertemuan-14/` berhasil dipindahkan ke `pertemuan-15/` tanpa menyentuh arsip pertemuan sebelumnya.
- Layanan Apache/MySQL aktif dan struktur `id` (`INT`, `PRIMARY KEY`, `AUTO_INCREMENT`) terverifikasi di phpMyAdmin.
- Alur penghapusan berbasis `POST` + `confirm()` + PRG dipetakan sebelum mengubah kode.

### Penanganan Aksi, Validasi ID, & Eksekusi `DELETE` (D–F)
- Daftar aksi pada `index.php` diperluas agar menerima `hapus` di samping `tambah` dan `update`.
- Primary key penghapusan divalidasi lewat `FILTER_VALIDATE_INT` (`min_range => 1`) ke `$idHapus` sebelum menyentuh basis data.
- Penghapusan memakai `mysqli_prepare()` dengan parameter `"i"` dan dicek lewat `mysqli_stmt_affected_rows() === 1`, lalu ditutup dengan `mysqli_stmt_close()`.
- Redirect PRG ke `index.php#contact` serta pembersihan session (`form_errors`, `status_validasi`, `old_input`) berjalan sesuai alur flash message.

### Antarmuka Hapus, Styling, & Uji Fungsional (G)
- Setiap kartu kontak kini memiliki grup `.aksi-data` berisi tautan **Edit** dan form **Delete** (`aksi=hapus`) dengan dialog konfirmasi `confirm()`.
- Gaya tombol diselaraskan di `style.css` agar sejajar dan konsisten di tampilan desktop maupun sempit.
- **Hasil uji:**
  - Klik *Cancel* pada dialog: record tetap aman.
  - Klik *OK*: record terhapus, muncul notifikasi sukses, dan tetap hilang setelah *refresh*.

### Kesiapan UAS & Pengumpulan (H–I)
- Latihan CRUD satu tabel (HTML, CSS, PHP, MySQLi Prepared Statement, session/PRG, Git) sudah diulas untuk durasi ujian 100 menit.
- Hasil ekspor `db_pwd_2611500064.sql` diletakkan di dalam `pertemuan-15/` bersama seluruh berkas proyek sebelum push akhir.
# Catatan Praktikum PWD — Pertemuan 15

## Ringkasan Proyek
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)
- **Penyusun:** Azhar Nashrullah (`2611500064`)
- **Folder Kerja:** `pertemuan-15/` (acuan awal dari salinan `pertemuan-14/`)
- **Basis Data & Tabel:** `db_pwd_2611500064` — `tbl_kontak_2611500064`

## Tahap A–C: Persiapan & Alur DELETE
- Salinan berkas inti dari `pertemuan-14/` dipindahkan ke `pertemuan-15/` tanpa mengubah arsip pertemuan sebelumnya.
- Apache dan MySQL aktif; struktur `id` (`INT`, `PRIMARY KEY`, `AUTO_INCREMENT`) sudah dicek di phpMyAdmin.
- Alur `POST` + `confirm()` + Prepared Statement + PRG dipetakan sebelum ada perubahan kode.