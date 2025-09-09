<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

require 'functions.php';

//jika id tidak ada di URL
if (!isset($_GET['id'])) {
  header("location: index.php");
  exit;
}

//ambil id dari url
$id = $_GET['id'];

//query mahasiswa berdasarkan id
$m = query("SELECT * FROM barang WHERE id=$id");

//cek apaah tombol ubah sudah di klik
if (isset($_POST['ubah'])) {
  if (ubah($_POST) > 0) {
    echo "<script>
          alert ('data berhasil diubah');
          document.location.href='index.php';
          </script>";
  } else {
    echo "<script>
          alert ('data gagal diubah');
          document.location.href='index.php';
          </script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Data Barang</title>
</head>

<body>
  <h1>Form Ubah Data Barang</h1>
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value=<?= $m['id']; ?>>
    <ul>
      <li>
        <label>
          Nama :
          <input type="text" name="nama" autofocus required value="<?= $m['nama']; ?>">
        </label>
      </li>
      <li>
        <label>
          Kode :
          <input type="text" name="kode" required value="<?= $m['kode']; ?>">
        </label>
      </li>
      <li>
        <label>
          jenis :
          <input type="text" name="jenis" required value="<?= $m['jenis']; ?>">
        </label>
      </li>
      <li>
        <label>
          Jumlah :
          <input type="text" name="jumlah" required value="<?= $m['jumlah']; ?>">
        </label>
      </li>
      <li>
        <input type="hidden" name="gambar_lama" value="<?= $m['gambar']; ?>">
        <label>
          Gambar :
          <input type="file" name="gambar" class="gambar" onchange="previewImage()">
        </label>
        <img src="img/<?= $m['gambar']; ?>" width="120" style="display:block;" class="img-preview">
      </li>
      <li>
        <button type="submit" name="ubah"> Ubah Data! </button>
      </li>
    </ul>
  </form>
  <script src="js/script.js"></script>
</body>

</html>