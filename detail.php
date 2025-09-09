<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

require 'functions.php';
#ambil id dari URL
$id = $_GET['id'];

#query barang berdasarkan ID
$m = query("SELECT * FROM barang WHERE id = $id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Barang</title>
</head>

<body>
  <h3>Detail Barang</h3>
  <ul>
    <li><img src="img/<?= $m['gambar']; ?>"></li>
    <li>Kode : <?= $m['kode']; ?></li>
    <li>Nama : <?= $m['nama']; ?></li>
    <li>jenis : <?= $m['jenis']; ?></li>
    <li>Jumlah : <?= $m['jumlah']; ?></li>
    <li><a href="ubah.php?id=<?= $m['id']; ?>">Ubah</a> | <a href="hapus.php?id=<?= $m['id']; ?>" onclick="return confirm('apakah anda yakin?');">Hapus</a></li>
    <li><a href=" index.php">Kembali ke Daftar Barang</a></li>
  </ul>

</body>

</html>