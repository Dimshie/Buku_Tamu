# Buku Tamu Kampus (PjBL 1 — Pemrograman Web Dasar)

Aplikasi web sederhana berbasis HTML, CSS, dan PHP untuk menerima masukan buku tamu melalui metode HTTP `POST`, memvalidasi data di sisi klien maupun sisi server, serta menampilkan kembali ringkasan data secara aman tanpa penyimpanan database.

---

## 1. Identitas Proyek & Mahasiswa

- **Mata Kuliah:** Pemrograman Web Dasar (`A12.76305`) — Semester 3
- **Program Studi:** Sistem Informasi, Fakultas Ilmu Komputer, Universitas Dian Nuswantoro
- **Dosen Pengampu:** Setyo Budi M.Kom
- **Nama Mahasiswa:** Dimas Aji Wibowo
- **NIM:** `A12.2025.07332`
- **Tema Aplikasi:** Buku Tamu Kampus (Kasus Utama: _Buku Tamu Rani_)

---

## 2. Tujuan & Ruang Lingkup Aplikasi

Aplikasi ini dikembangkan secara bertahap dari **Minggu 9 hingga Minggu 12** untuk memenuhi capaian pembelajaran **Sub-CPMK 2.1**:

1. Menyediakan formulir input (`Nama`, `Email`, dan `Pesan`) dengan pelabelan aksesibel, fokus keyboard yang jelas, serta tata letak responsif.
2. Mengirimkan data formulir menggunakan metode `POST` ke skrip penerima PHP (`proses.php`).
3. Melakukan pembersihan (`trim`) dan validasi data di sisi server (wajib isi, format email valid, serta batas panjang karakter menggunakan fungsi multibyte `mb_strlen`).
4. Menampilkan kembali data masukan pengguna secara aman menggunakan encoding karakter khusus (`htmlspecialchars`) untuk mencegah injeksi HTML/XSS.
5. Mengembalikan kode status HTTP yang sesuai (`200 OK` untuk sukses, `422 Unprocessable Entity` untuk kesalahan validasi input, dan `405 Method Not Allowed` untuk akses langsung selain `POST`).

> **Catatan Ruang Lingkup:** Sesuai spesifikasi modul praktikum, aplikasi ini **tidak** menggunakan database untuk penyimpanan permanen dan **tidak** mengirimkan email sungguhan.

---

## 3. Prasyarat & Cara Menjalankan Aplikasi

### Prasyarat Lingkungan

- Web server lokal **XAMPP** (Apache + **PHP 8.x**).
- Ekstensi PHP **`mbstring`** dalam keadaan aktif (wajib mulai Minggu 12 untuk perhitungan panjang karakter yang akurat).
- Browser modern dengan _Developer Tools_ untuk pengujian tampilan responsif dan inspeksi status HTTP.

### Struktur Berkas Proyek

Letakkan seluruh berkas di dalam direktori server lokal (misalnya `htdocs/buku-tamu`):

```text
buku-tamu/
├── index.php      # Halaman utama berisi formulir input Buku Tamu (method="post")
├── style.css      # Tata letak responsif, kontras warna, dan indikator fokus keyboard
├── proses.php     # Pemroses data POST, validasi sisi server, dan tampilan respons
├── latihan.php    # Berkas percobaan variabel & percabangan PHP (bukti belajar Minggu 10)
└── README.md      # Dokumentasi proyek, panduan penggunaan, dan laporan hasil pengujian
```

### Langkah Menjalankan

1. Buka **XAMPP Control Panel** dan jalankan modul **Apache** (MySQL tidak diperlukan).
2. Pastikan folder proyek berada di dalam direktori `htdocs` dengan nama folder `buku-tamu` (misalnya `C:\xampp\htdocs\buku-tamu` atau `/Applications/XAMPP/htdocs/buku-tamu`).
3. Buka browser dan akses alamat utama aplikasi:
   - URL standar: `http://localhost/buku-tamu/index.php`
   - _(Jika Apache menggunakan port khusus, sesuaikan nomor port, misalnya `http://localhost:8080/buku-tamu/index.php`)_
4. Isi kolom **Nama**, **Email**, dan **Pesan**, lalu tekan tombol **Kirim** untuk melihat hasil pemrosesan pada `proses.php`.

---

## 4. Ringkasan Pengembangan Per Minggu (Minggu 9 – Minggu 12)

- **Minggu 9 (Membangun Form HTML & CSS):** Membuat struktur halaman `index.php` dengan atribut `action="proses.php"` dan `method="post"`, menghubungkan `<label for="...">` dengan `id` masing-masing kontrol (`nama`, `email`, `pesan`), menerapkan atribut `required` dan `maxlength`, serta menata tampilan responsif melalui `style.css`.
- **Minggu 10 (Menjalankan PHP Lokal):** Menguji eksekusi PHP di server lokal melalui `latihan.php` (variabel, `echo`, dan percabangan `if`) serta menyiapkan halaman tujuan `proses.php` agar dapat merespons pengiriman formulir.
- **Minggu 11 (Membaca `$_POST` dan Output Aman):** Mengambil ketiga nilai input dari array superglobal `$_POST` di `proses.php` serta mengamankan output ke browser dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Minggu 12 (Validasi Server & Pengujian Menyeluruh):** Mengaktifkan `mbstring`, menerapkan validasi ketat di `proses.php` (pengecekan metode `POST`, `trim()`, validasi kosong, `filter_var(..., FILTER_VALIDATE_EMAIL)`, dan batas panjang `mb_strlen`), menampilkan daftar kesalahan terstruktur dengan status `422`, serta menyusun dokumentasi `README.md`.

---

## 5. Hasil Aktual Pengujian

Seluruh pengujian di bawah ini telah dijalankan pada server lokal dengan status akhir **Lulus**.

### A. Pengujian Antarmuka & Validasi Browser (Minggu 9)

- **W9-01 — Validasi Kolom Wajib Isi (`Nama` Kosong)**
  - **Skenario:** Mengosongkan kolom `Nama`, mengisi `Email` dan `Pesan` secara valid, lalu menekan tombol **Kirim**.
  - **Hasil:** Browser menahan pengiriman formulir dan menampilkan peringatan bahwa kolom wajib diisi.
- **W9-02 — Validasi Format Email di Browser**
  - **Skenario:** Mengisi `Nama` dan `Pesan` secara valid, tetapi mengisi `Email` hanya dengan `rani` (tanpa `@` dan domain), lalu menekan **Kirim**.
  - **Hasil:** Browser menolak pengiriman formulir dan menampilkan petunjuk bahwa format email tidak valid.
- **W9-03 — Keterhubungan Label dengan Kolom Input**
  - **Skenario:** Mengklik teks label **Nama**, **Email**, dan **Pesan** secara bergantian.
  - **Hasil:** Kursor dan fokus input otomatis berpindah ke masing-masing kolom yang sesuai.
- **W9-04 — Navigasi Fokus Keyboard (`Tab`)**
  - **Skenario:** Menekan tombol `Tab` secara berurutan dari bagian atas halaman hingga tombol **Kirim**.
  - **Hasil:** Urutan fokus berpindah secara logis dari atas ke bawah dengan garis luar fokus (`outline`) yang terlihat jelas.
- **W9-05 — Tampilan Responsif Layar Kecil (`360px`)**
  - **Skenario:** Mengubah lebar _viewport_ browser menjadi `360px` melalui mode perangkat (_Developer Tools_).
  - **Hasil:** Seluruh kolom formulir dan tombol menyesuaikan lebar layar tanpa memunculkan _horizontal scroll_.

---

### B. Pengujian Validasi Data Dasar di Server (Minggu 12)

- **W12-01 — Pengiriman Data Valid Lengkap (`HTTP 200 OK`)**
  - **Skenario:** Mengisi `Nama`: `Rani`, `Email`: `rani@example.com`, dan `Pesan`: `Halo kampus`.
  - **Hasil:** Data diterima oleh server dan halaman ringkasan menampilkan ketiga nilai sesuai masukan.
- **W12-02 — Input Hanya Berisi Spasi (`HTTP 422`)**
  - **Skenario:** Mengisi `Nama` hanya dengan spasi (`"   "`), sementara `Email` dan `Pesan` diisi valid.
  - **Hasil:** Spasi dibersihkan oleh fungsi `trim()`, sehingga `Nama` dianggap kosong, ditolak server, dan pesan kesalahan ditampilkan.
- **W12-03 — Format Email Tidak Lengkap (`HTTP 422`)**
  - **Skenario:** Mengisi `Email` dengan `rani@`, sementara `Nama` dan `Pesan` diisi valid.
  - **Hasil:** Server menolak format email tersebut dan menampilkan pesan kesalahan pada bagian email.
- **W12-04 — Kolom Pesan Kosong (`HTTP 422`)**
  - **Skenario:** Mengosongkan kolom `Pesan` (atau hanya mengisi spasi), sementara `Nama` dan `Email` diisi valid.
  - **Hasil:** Server menolak pengiriman dan menampilkan daftar kesalahan validasi.

---

### C. Pengujian Batas Panjang Karakter / _Boundary Testing_ (Minggu 12)

- **W12-05 — Batas Panjang `Nama` (Maksimal 80 Karakter)**
  - **80 karakter (`A` × 80):** Diterima server dan tampil di ringkasan (`HTTP 200 OK`).
  - **81 karakter (`A` × 81):** Ditolak validasi server dan muncul pesan kesalahan (`HTTP 422`).
- **W12-06 — Batas Panjang `Pesan` (Maksimal 500 Karakter)**
  - **500 karakter (`A` × 500):** Diterima server dan tampil di ringkasan (`HTTP 200 OK`).
  - **501 karakter (`A` × 501):** Ditolak validasi server dan muncul pesan kesalahan (`HTTP 422`).
- **W12-07 — Batas Panjang `Email` (Maksimal 120 Karakter)**
  - **120 karakter (`60 'a' + '@' + 55 'b' + '.com'`):** Lolos validasi server (`HTTP 200 OK`).
  - **121 karakter:** Ditolak validasi server (`HTTP 422`).

---

### D. Pengujian Keamanan & Metode Akses HTTP (Minggu 12)

- **W12-08 — Pencegahan Injeksi Tag HTML / XSS (`HTTP 200 OK`)**
  - **Skenario:** Mengisi `Pesan` dengan tag HTML `<b>Halo</b>` beserta `Nama` dan `Email` yang valid.
  - **Hasil:** Tag ditampilkan sebagai teks biasa (`<b>Halo</b>`) dan tidak dirender menjadi huruf tebal oleh browser.
- **W12-09 — Pembatasan Akses Langsung via `GET` (`HTTP 405`)**
  - **Skenario:** Membuka URL `http://localhost/buku-tamu/proses.php` secara langsung melalui address bar browser.
  - **Hasil:** Server menolak metode selain `POST` dan menampilkan pesan bahwa akses tidak diizinkan.

---

## 6. Pembahasan Teknis (Checkpoint)

### 1. Peran Atribut `name` vs `id` pada Formulir

- **Inti Jawaban:** Atribut `name` wajib ada agar data input dapat dikirim dan dibaca oleh PHP melalui `$_POST`.
- **Penjelasan:** Atribut `id` hanya bekerja di sisi browser (HTML/CSS/JS) untuk menghubungkan `<label>` dan mengatur tampilan. Sebaliknya, atribut `name` (`nama`, `email`, `pesan`) berfungsi sebagai **kunci (_key_)** dalam pasangan _key-value_ saat HTTP `POST` dikirim, sehingga PHP dapat mengambil nilainya lewat `$_POST['nama']`, `$_POST['email']`, dan `$_POST['pesan']`.

### 2. Pentingnya Validasi Server Meski Sudah Ada Validasi HTML

- **Inti Jawaban:** Validasi di browser mudah dimanipulasi pengguna, sehingga server tetap harus memverifikasi ulang seluruh data.
- **Penjelasan:** Atribut HTML seperti `required` dan `maxlength` hanya berjalan di browser dan dapat dihapus dengan mudah melalui _Inspect Element_ atau dilewati dengan mengirim request HTTP langsung. Validasi di `proses.php` menjaga agar data yang diproses tetap aman dan sesuai aturan.

### 3. Alasan Menggunakan `mb_strlen()` Dibandingkan `strlen()`

- **Inti Jawaban:** `mb_strlen()` menghitung jumlah karakter sebenarnya, sedangkan `strlen()` menghitung jumlah _byte_.
- **Penjelasan:** Karakter UTF-8 non-ASCII (seperti huruf beraksen atau simbol tertentu) memakan lebih dari 1 _byte_. Penggunaan `mb_strlen(..., 'UTF-8')` memastikan batas 80, 120, dan 500 karakter dihitung secara akurat berdasarkan jumlah huruf, bukan ukuran _byte_-nya.

### 4. Cara Mencegah Injeksi HTML / XSS pada Output

- **Inti Jawaban:** Membungkus setiap data masukan pengguna dengan fungsi `htmlspecialchars()` sebelum ditampilkan ke layar.
- **Penjelasan:** Fungsi `htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8')` mengubah karakter khusus HTML seperti `<`, `>`, `"`, dan `'` menjadi entitas teks aman. Dengan begitu, kode HTML atau skrip berbahaya yang dimasukkan pengguna hanya akan tampil sebagai teks biasa dan tidak dieksekusi oleh browser.

---

## 7. Tautan Pengumpulan Akhir

- **Repository Git:** `[Isi tautan repository GitHub Anda di sini]`
- **Video Demonstrasi (Maks. 3 Menit):** `[Isi tautan video demonstrasi Google Drive / YouTube Anda di sini]`
