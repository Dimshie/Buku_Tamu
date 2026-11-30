# PjBL Buku Tamu (Pemrograman Web Dasar)

Aplikasi web sederhana untuk menerima input form tamu (`nama`, `email`, `pesan`) melalui metode `POST`, memproses dan memvalidasinya di sisi server dengan PHP, lalu menampilkan hasilnya tanpa penyimpanan basis data permanen maupun pengiriman email nyata.

## Struktur Berkas Proyek
- `index.php`: Halaman utama berisi form Buku Tamu (`nama`, `email`, `pesan`) dengan atribut `action="proses.php"` dan `method="post"`.
- `style.css`: Pengaturan tata letak, tipografi, fokus keyboard, dan tampilan responsif.
- `latihan.php`: Percobaan awal variabel, `echo`, dan percabangan PHP.
- `proses.php`: Penerima pengiriman `POST`, validasi sisi server, daftar kesalahan, dan tampilan hasil dengan encoding aman.
- `cek-lingkungan.php`: Pemeriksaan lingkungan server/PHP lokal.

## Cara Menjalankan
1. Pastikan layanan **Apache** pada **XAMPP** (PHP 8.x, dengan ekstensi `mbstring` aktif mulai tahap validasi lanjut) sudah berjalan.
2. Pastikan folder proyek berada di direktori `htdocs` (misalnya `htdocs/PWD/Buku_Tamu`).
3. Buka proyek melalui browser di alamat:
   `http://localhost/PWD/Buku_Tamu/index.php`
   *(Jangan membuka langsung lewat `file:///...` karena kode PHP tidak akan dieksekusi oleh server).*

## Ringkasan Hasil Pengujian
Catat hasil uji aktual yang benar-benar kamu amati (kasus normal, gagal, dan batas):

- **Minggu 9 (Form & Tampilan):** [Catat hasil aktual pengujian label, validasi browser, fokus keyboard, dan tampilan layar sempit]
- **Minggu 10 (PHP & Penerima):** [Catat hasil aktual `latihan.php` dan akses ke `proses.php`]
- **Minggu 11 (POST & Output):** [Catat hasil aktual pengiriman data `nama`, `email`, `pesan` dan tampilan respons dengan encoding]
- **Minggu 12 (Validasi Server & Kasus Uji):** [Catat hasil aktual pengujian kasus normal, gagal, dan batas]

## Bukti Akhir (RPS Minggu 12)
- **Repositori Kode:** [Isi URL repositori GitHub]
- **Video Demonstrasi (maks. 3 menit):** [Isi tautan video demonstrasi]