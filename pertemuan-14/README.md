# PWD Pertemuan 14 (UPDATE II)

## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`.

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
- Perubahan kode: Belum dilakukan pada tahap ini.\

1. **B.1 – Verifikasi Artefak P13:** Nyalakan **Laragon** (pastikan Apache & MySQL aktif), lalu buka aplikasi `pertemuan-13/` di browser. Pastikan tampilan profil, navigasi, daftar kontak (READ), klik *Edit* (formulir menampilkan data lama), dan fitur tambah (CREATE) masih berfungsi normal.
2. **B.2 – Salin Proyek ke `pertemuan-14/`:** Salin seluruh file & folder dari `pertemuan-13/` ke `pertemuan-14/` (kecuali `README.md` dan `database_p13.sql`). Pastikan di `pertemuan-14/` terdapat: `index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `README.md`, dan folder `img/foto-profil.jpg`. Buka di browser untuk memastikan halaman utama dan data kontak tampil.
3. **B.3 – Cek Basis Data di phpMyAdmin:** Buka `http://localhost/phpmyadmin/`, pastikan database `db_pwd_nim` dan tabel `tbl_kontak_nim` ada, kolom `id` bertipe `INT` dengan `PRIMARY KEY` dan `AUTO_INCREMENT`, serta sudah ada data kontak untuk pengujian.[cite: 5, 6, 7, 8, 9, 10]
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

**Hasil pemahaman:**
Alur UPDATE P14 memisahkan penerimaan POST, validasi primary key & data masukan, pemeriksaan keberadaan record, eksekusi UPDATE terparameterisasi, serta pengalihan PRG dengan session untuk pesan status dan pemertahanan input lama.

**Status pembelajaran:** Selesai
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.
## D. Menyiapkan Pemrosesan Formulir Edit melalui POST
- Atribut `onsubmit="return false;"` pada mode edit sudah dihapus.
- Input tersembunyi `aksi` (`update` / `tambah`) dan `id` (pada mode edit dengan record ditemukan) sudah ditambahkan.
- Tombol formulir sudah dibedakan: mode tambah menampilkan `Kirim` & `Batal`, mode edit dengan record ditemukan menampilkan `Simpan Perubahan` & tautan `Batal` ke `index.php#contact`, sedangkan mode edit dengan record tidak ditemukan tidak menampilkan tombol pengiriman.
- Status: Selesai.
## E. Menerima dan Memvalidasi Permintaan UPDATE
- Pemeriksaan metode permintaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Pemeriksaan aksi formulir (`$aksiForm`): Hanya mengizinkan `tambah` dan `update` menggunakan `in_array()`.
- Validasi primary key (`$idUpdate`): Khusus aksi `update`, nilai `$_POST["id"]` divalidasi dengan `FILTER_VALIDATE_INT` (`min_range => 1`).
- Penanganan tidak valid: Menyimpan pesan kesalahan ke `$_SESSION["form_errors"]`, mengaktifkan `$_SESSION["blokir_form"] = true`, redirect ke `index.php#contact`, lalu `exit`.
- Status: Selesai.
## F. Memvalidasi dan Menormalisasi Data Perubahan
- Pengambilan data teks (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `prodi`, `pesan`) diperiksa dengan `is_string()` dan dinormalisasi dengan `trim()`.
- Data checkbox `minat` dibatasi pada nilai `HTML` dan `CSS`, lalu duplikasinya dihapus menggunakan `array_values(array_unique($minatValid))`.
- Validasi sisi peladen diterapkan pada seluruh 8 elemen formulir.
- Nilai masukan disusun ke dalam larik `$oldInput` dan disimpan ke `$_SESSION["old_input"]` beserta `$_SESSION["form_errors"]` apabila terjadi kesalahan validasi.
- Status: Selesai