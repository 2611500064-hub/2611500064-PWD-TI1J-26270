# pertemuan-11
## Identitas Mahasiswa

- **NIM:** 2611500064
- **Nama:** Azhar Nashrullah
- **Program Studi:** Teknik Informatika
- **Tahun Akademik:** 2026/2027
- **Semester:** Gasal

## Perkembangan Praktikum

### Bagian B: Persiapan Pengembangan P11
- Menyalin seluruh artefak dari `pertemuan-10` ke `pertemuan-11` sebagai baseline.
- Layanan Apache dan MySQL aktif di Laragon.
- Basis data `db_pwd_2611500064` dan tabel `tbl_kontak_2611500064` (beserta 9 atribut dan 2 data awal) tersedia di phpMyAdmin.

### Bagian D: Membuat dan Menguji Berkas Koneksi PHP-MySQL
- Membuat berkas `koneksi.php` menggunakan MySQLi prosedural dengan `mysqli_report(MYSQLI_REPORT_OFF)` dan `mysqli_connect()`.
- Menguji keberhasilan koneksi menggunakan `uji_koneksi.php` (hasil: *Koneksi ke basis data berhasil.*) dan menghapus berkas uji tersebut setelah selesai.
- Menguji penanganan kegagalan koneksi dengan mengubah nama basis data menjadi `db_tidak_tersedia` (hasil: *Koneksi ke basis data gagal.*), lalu mengembalikannya ke `db_pwd_2611500064`.

### Bagian E: Mengintegrasikan Koneksi ke Halaman Utama
- Memuat berkas `koneksi.php` pada bagian awal `index.php` menggunakan `require_once("koneksi.php");` dan menonaktifkan `session_start()`.
- Menguji akses halaman utama melalui peramban dan memastikan halaman dapat dibuka tanpa galat koneksi.

### Bagian F: Mengambil Data dari Basis Data Menggunakan Operasi READ
- Menentukan kueri `SELECT * FROM tbl_kontak_2611500064` dan menjalankannya menggunakan `mysqli_query()`.
- Menambahkan pemeriksaan keberhasilan kueri dan mengambil seluruh baris data ke dalam larik asosiatif `$dataKontak` menggunakan `mysqli_fetch_assoc()`.
- Memeriksa jumlah dan struktur data menggunakan `var_dump($dataKontak)` (hasil: 2 baris data dengan 9 kolom atribut sesuai tabel), lalu menonaktifkan `var_dump()`.

### Bagian G: Menampilkan Data Basis Data pada Halaman Web
- Mengganti penyajian data berbasis `$_SESSION` pada `<article id="hasilKontak">` dengan data dari basis data menggunakan perulangan `foreach`.
- Mengamankan setiap atribut HTML dengan fungsi `bersihkan()` (`htmlspecialchars`) serta mempertahankan pergantian baris pada pesan dengan `nl2br()`.
- Menambahkan kondisi `if (count($dataKontak) > 0)` dan menguji tampilan saat tabel berisi data maupun saat tabel kosong (hasil: *Belum ada data kontak yang tersimpan.*).

### Bagian H: Mengekspor Basis Data dan Tabel Praktikum
- Mengekspor basis data `db_pwd_2611500064` melalui phpMyAdmin menggunakan metode **Quick** dengan format **SQL**.
- Menyimpan berkas hasil ekspor ke dalam direktori `pertemuan-11\db_pwd_2611500064.sql` dan memverifikasi kelengkapan struktur tabel `tbl_kontak_2611500064` serta data kontak di dalamnya.