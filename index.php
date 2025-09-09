<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

require 'functions.php';
$barang = query("SELECT * FROM barang");

// bila tombol cari di klik
if (isset($_POST['cari'])) {
  $barang = cari($_POST['keyword']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Barang</title>
</head>

<body>
  <a href="logout.php">Logout</a>
  <h3>Daftar Barang</h3>
  <a href="tambah.php">Tambah Data Barang</a>
  <br><br>
  <form action="" method="POST">
    <input type="text" name="keyword" size="45" placeholder="Masukkan keyword pencarian....." autocomplete="off" autofocus class="keyword">
    <button type="submit" name="cari" class="tombol-cari">Cari !</button>
  </form>
  <div class="container">
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>#</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Aksi</th>
      </tr>
      <?php if (empty($barang)) : ?>
        <tr>
          <td colspan="4">
            <p style="color:red; font-style:italic;">DATA BARANG TIDAK DITEMUKAN !</p>
          </td>
        </tr>
      <?php endif; ?>
      <?php $i = 1;
      foreach ($barang as $m) : ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><img src="img/<?= $m['gambar']; ?>"></td>
          <td><?= $m['nama']; ?></td>
          <td><a href="detail.php?id=<?= $m['id']; ?>">Lihat Detail</a></td>
        </tr>
      <?php endforeach; ?>

    </table>
  </div>
  <script src="js/script.js"></script>
</body>

</html>