<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buku Tamu Kampus</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <main>
      <h1>Buku Tamu Kampus</h1>
      <p>Semua Kolom Wajib Diisi. Data tidak disimpan permanen</p>
      <form action="proses.php" method="post">
        <!-- Kolom Form -->
        <label for="nama">Nama</label>
        <input id="nama" name="nama" type="text" required maxlength="80" />

        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="120" />

        <label for="pesan">Pesan Maksial 500 karakter</label>
        <textarea id="pesan" name="pesan" rows="5" required maxlength="500"></textarea>

        <button type="submit">kirim</button>
      </form>
    </main>
  </body>
</html>
