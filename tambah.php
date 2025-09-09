<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

require 'functions.php';

//cek apaah tombol tambah sudah di klik
if (isset($_POST['tambah'])) {
  if (tambah($_POST) > 0) {
    echo "<script>
          alert ('data berhasil ditambahkan');
          document.location.href='index.php';
          </script>";
  } else {
    echo "data gagal ditambahkan!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data Barang</title>
</head>

<body>
  <h1>Form Tambah Data Barang</h1>
  <form action="" method="POST" enctype="multipart/form-data">
    <ul>
      <li>
        <label>
          Nama :
          <input type="text" name="nama" autofocus required>
        </label>
      </li>
      <li>
        <label>
          Kode :
          <input type="text" name="kode" required>
        </label>
      </li>
      <li>
        <label>
          jenis :
          <input type="text" name="jenis" required>
        </label>
      </li>
      <li>
        <label>
          Jumlah :
          <input type="text" name="jumlah" required>
        </label>
      </li>
      <li>
        <label>
          Gambar :
          <input type="file" name="gambar" class="gambar" onchange="previewImage()">
        </label>
        <img src="img/nophoto.jpg" width="120" style="display:block;" class="img-preview">
      </li>
      <li>
        <button type="submit" name="tambah"> Tambah Data! </button>
      </li>
    </ul>
  </form>
  <script src="js/script.js"></script>
</body>

</html>