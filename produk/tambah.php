<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Produk</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Harga (Rp)</label>
      <input type="number" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis</label>
      <input type="text" name="jenis" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stock" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $price = $_POST['price'];
    $jenis = $_POST['jenis'];
    $stock = $_POST['stock'];

    $query = "INSERT INTO produk (nama_produk, price, jenis, stock) VALUES ('$nama', '$price', '$jenis', '$stock')";
    if (mysqli_query($koneksi, $query)) {
      echo "<script>alert('Data produk berhasil disimpan!');window.location='tampil.php';</script>";
    } else {
      echo "<script>alert('Gagal menyimpan data!');</script>";
    }
  }
  ?>
</div>
</body>
</html>
