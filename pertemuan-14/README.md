# PWD Pertemuan 14 (UPDATE II)

## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2611500064`.

Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan P14.

## Catatan Tahapan Pengembangan

**Tahap A - Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan-13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil
- **Catatan hasil pemeriksaan:** Aplikasi baseline P13 berjalan normal. Daftar data kontak, formulir tambah, dan formulir edit tampil sesuai dengan record yang dipilih.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
- **Lokasi direktori proyek:** `C:\laragon\www\pwd\2627o\ti1a\2611500064-PWD-TI1J-26270\pertemuan-14\`
- **Hasil pemeriksaan struktur direktori:**
  - `index.php`: Tersedia
  - `fungsi.php`: Tersedia
  - `koneksi.php`: Tersedia
  - `script.js`: Tersedia
  - `style.css`: Tersedia
  - `README.md`: Tersedia
  - `database_p14.sql` / `db_pwd_2611500064.sql`: Tersedia (ekspor terbaru)
  - Direktori `img/` dan berkas `foto-profil.jpeg`: Tersedia
- **Hasil pemeriksaan layanan:**
  - Apache: Berjalan
  - MySQL: Berjalan
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2611500064`
- Nama tabel: `tbl_kontak_2611500064`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Basis data & tabel tersedia: Ya
- Struktur atribut sesuai: Ya
- Record kontak tersedia: Ya
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.
- **Status pembelajaran:** Selesai
- **Perubahan kode:** Belum ada.

## D. Menyiapkan Pemrosesan Formulir Edit melalui POST
- **D.1 Pemeriksaan struktur formulir:** `#contactForm` menggunakan `POST`, tujuan `index.php`, dan mode edit awalnya masih menggunakan `onsubmit="return false;"`.
- **D.2 Mengaktifkan pengiriman:** Atribut `onsubmit="return false;"` pada mode edit sudah dihapus.
- **D.3 Aksi formulir & primary key:** Input tersembunyi `aksi` (`update` / `tambah`) dan `id` (pada mode edit dengan record ditemukan) sudah ditambahkan setelah tag `<form>`.
- **D.4 Pemisahan tombol:** Mode tambah menampilkan tombol `Kirim` & `Batal`, mode edit dengan record ditemukan menampilkan `Simpan Perubahan` & tautan `Batal` ke `index.php#contact`, sedangkan mode edit dengan record tidak ditemukan tidak menampilkan tombol pengiriman.
- **Status:** Selesai.

## E. Menerima dan Memvalidasi Permintaan UPDATE
- **E.1 Pemeriksaan metode permintaan:** `$_SERVER["REQUEST_METHOD"] === "POST"`.
- **E.2 Pemeriksaan aksi formulir:** `$aksiForm` hanya mengizinkan `tambah` dan `update` menggunakan `in_array()`.
- **E.3 Validasi primary key:** Khusus aksi `update`, `$_POST["id"]` divalidasi dengan `FILTER_VALIDATE_INT` (`min_range => 1`).
- **E.4 Penanganan tidak valid:** Menyimpan pesan kesalahan ke `$_SESSION["form_errors"]`, mengaktifkan `$_SESSION["blokir_form"] = true`, redirect ke `index.php#contact`, lalu `exit`.
- **Status:** Selesai.

## F. Memvalidasi dan Menormalisasi Data Perubahan
- **F.1 Pengambilan data:** Seluruh data teks dan checkbox diambil dari `$_POST` dengan pemeriksaan `is_string()` dan `is_array()`.
- **F.2 Normalisasi:** Data teks menggunakan `trim()`, sedangkan checkbox `minat` dibatasi pada `HTML` dan `CSS` serta dihilangkan duplikasinya dengan `array_values(array_unique($minatValid))`.
- **F.3 Validasi sisi peladen:** Validasi diterapkan untuk 8 elemen (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`).
- **F.4 & F.5 Penanganan kesalahan:** Nilai masukan disusun ke `$oldInput` dan disimpan ke `$_SESSION["old_input"]` beserta `$_SESSION["form_errors"]` apabila terdapat kesalahan validasi.
- **Status:** Selesai.

## G. Menyimpan Perubahan Menggunakan MySQLi Prepared Statement
- **G.1 Cek keberadaan record:** `SELECT id FROM tbl_kontak_2611500064 WHERE id = ?` dengan parameter `i`.
- **G.2 & G.3 Penyusunan dan persiapan kueri UPDATE:** `UPDATE tbl_kontak_2611500064 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?` disiapkan dengan `mysqli_prepare()`.
- **G.4 Pengikatan parameter:** 9 parameter diikat dengan string tipe `"ssisssssi"`.
- **G.5 & G.6 Eksekusi dan penanganan hasil:** Keberhasilan disimpan ke `$_SESSION["status_validasi"]`, kegagalan (record tidak ada / gagal prepare / gagal execute) disimpan ke `$_SESSION["form_errors"]` dan mempertahankan `$_SESSION["old_input"]`. Kode CREATE (INSERT) pada cabang `else` tetap dipertahankan.
- **Status:** Selesai.

## H. Menerapkan PRG dan Flash Message setelah UPDATE
- Redirect PRG dibedakan berdasarkan `$updateGagal`: jika gagal maka kembali ke `index.php?id={$idUpdate}#contact`, jika berhasil atau CREATE maka ke `index.php#contact`.
- Flash message (`form_errors`, `status_validasi`, `old_input`, `blokir_form`) diambil dari session lalu langsung dihapus menggunakan `unset()`.
- **Status:** Selesai.

## I. Mempertahankan Nilai Masukan Ketika Proses Gagal
- Variabel `$hasOldInput = isset($_SESSION["old_input"]);` ditambahkan.
- Sumber nilai `$nilaiForm` dan `$minatForm` menggunakan `($recordDitemukan && !$hasOldInput)` agar input sebelumnya diprioritaskan ketika validasi atau UPDATE gagal.
- **Status:** Selesai.

## J. Menyempurnakan Alur Formulir Tambah dan Edit
- Formulir dibungkus kondisi `<?php if (!$blokirForm): ?> ... <?php endif; ?>`.
- Pemisahan aksi `tambah` dan `update`, tampilan tombol, serta verifikasi hasil UPDATE melalui operasi READ telah sesuai.
- **Status:** Selesai.
- **Catatan perbaikan:** Memperbaiki isi `koneksi.php` agar kembali menggunakan koneksi `mysqli_connect()` yang benar.
```[cite: 3, 4, 7, 9, 11, 15, 16, 17, 18, 20, 22, 24, 26, 28, 30, 32, 34, 37, 39, 41, 42, 49, 50]