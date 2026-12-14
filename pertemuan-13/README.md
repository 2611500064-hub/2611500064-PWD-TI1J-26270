# Dokumentasi Praktikum Pertemuan 13 - CRUD UPDATE I

## B.1 Pemeriksaan Artefak Baseline P12
- **Direktori sumber:** `pertemuan-12/`
- **Status aplikasi:** Dapat dijalankan
- **Tampilan profil dan navigasi:** Berfungsi
- **Formulir Kontak:** Dapat ditampilkan
- **Fitur READ:** Data kontak berhasil ditampilkan
- **Fitur CREATE:** Data kontak baru berhasil disimpan
- **Catatan hasil pemeriksaan:** Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_nim` berhasil ditampilkan dan formulir tambah berfungsi normal.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
- **Lokasi direktori proyek:** `C:\laragon\www\pwd\<folder-anda>\pertemuan-13\`
- **Hasil pemeriksaan struktur direktori:**
  - `index.php`: Sesuai
  - `fungsi.php`: Tersedia
  - `koneksi.php`: Tersedia
  - `script.js`: Tersedia
  - `style.css`: Tersedia
  - `README.md`: Tersedia
  - `db_pwd_nim.sql`: Tersedia
  - Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia
- **Hasil pemeriksaan layanan:**
  - Apache: Berjalan
  - MySQL: Berjalan
- **Hasil pengujian aplikasi:**
  - Halaman utama: Dapat diakses
  - Tampilan profil dan navigasi: Sesuai
  - Formulir Kontak: Dapat ditampilkan
  - Penyajian data kontak: Data berhasil ditampilkan
- **Catatan hasil pemeriksaan:** Aplikasi P13 berhasil disalin dari P12, dapat diakses melalui localhost, dan seluruh data kontak tampil dengan baik.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.
## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- **Nama basis data:** `db_pwd_nim`
- **Nama tabel:** `tbl_kontak_nim`
- **Atribut primary key:** `id`
- **Tipe data id:** `INT`
- **AUTO_INCREMENT:** Ya
- **Jumlah record saat pemeriksaan:** [Isi jumlah baris data Anda, misal: 5]
- **Record yang tersedia untuk pengujian:** [Isi ID yang ada di tabel, misal: ID 1, 2, 3, 4, 5]
- **Hasil pemeriksaan:**
  - Basis data tersedia: Ya
  - Tabel kontak tersedia: Ya
  - Primary key dan AUTO_INCREMENT sesuai: Ya
  - Record kontak tersedia: Ya
- **Catatan:** Tidak ada.
## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key
**Hasil pemeriksaan tautan Edit:**

| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| :--- | :--- | :--- | :--- |
| 1 | Dipilih | `id=1` | Sesuai |
| 2 | Dipilih | `id=2` | Sesuai |

**Contoh URL yang dihasilkan:**
- Record ID 1: `index.php?id=1#contact`
- Record ID 2: `index.php?id=2#contact`

**Catatan hasil pengujian:** Setiap record pada halaman READ memiliki tautan Edit. Saat dipilih, parameter `id` pada URL sesuai dengan primary key record yang dipilih dan layar langsung diarahkan ke bagian formulir Kontak (`#contact`).
- **Status pengujian:** Berhasil
- **Catatan kendala:** Tidak ada.
## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET
**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| :--- | :--- | :--- |
| `1` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |

**Contoh URL yang diuji:**
- ID valid: `index.php?id=1#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:** Parameter `id` berhasil diterima melalui `$_GET`. Nilai bilangan bulat positif lolos validasi tanpa pesan kesalahan, sedangkan nilai `abc` dan `0` ditolak serta menampilkan pesan `ID data tidak valid.`.
- **Status pengujian:** Berhasil
- **Catatan kendala:** Tidak ada.
## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_2611500064 WHERE id = ?
## G.1 Penentuan Sumber Nilai Formulir
**Variabel yang digunakan:**

| Variabel | Fungsi |
| :--- | :--- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |

**Hasil pemeriksaan kode:**
- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:** Penempatan deklarasi variabel `$modeEdit`, `$recordDitemukan`, dan `$nilaiForm` telah sesuai setelah proses pengambilan data session, serta sumber nilai formulir telah dibedakan antara `$dataEdit` (mode edit) dan `$oldInput` (mode tambah).
- **Status pemeriksaan:** Sesuai
- **Catatan kendala:** Tidak ada.
## G.2 Pengolahan Data Minat untuk Checkbox
**Kode pengolahan:**
```php
$minatForm =$recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);
    ## G.3 Penerapan Nilai Awal pada Input dan Textarea
**Elemen formulir yang diperbarui:**

| Elemen | Sumber nilai | Pengamanan keluaran |
| :--- | :--- | :--- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |

**Hasil pemeriksaan kode:**
- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

**Catatan hasil pemeriksaan:** Kelima elemen input dan textarea telah diubah untuk menggunakan `$nilaiForm` dan diamankan menggunakan fungsi `bersihkan()` sebelum ditampilkan ke HTML.
- **Status pemeriksaan:** Sesuai
- **Catatan kendala:** Tidak ada.
## G.1 Penentuan Sumber Nilai Formulir
**Variabel yang digunakan:**

| Variabel | Fungsi |
| :--- | :--- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |

**Hasil pemeriksaan kode:**
- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

**Catatan hasil pemeriksaan:** Penempatan deklarasi variabel `$modeEdit`, `$recordDitemukan`, dan `$nilaiForm` telah sesuai setelah proses pengambilan data session, serta sumber nilai formulir telah dibedakan antara `$dataEdit` (mode edit) dan `$oldInput` (mode tambah).
- **Status pemeriksaan:** Sesuai
- **Catatan kendala:** Tidak ada.

## G.2 Pengolahan Data Minat untuk Checkbox
**Kode pengolahan:**
```php
$minatForm =$recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);