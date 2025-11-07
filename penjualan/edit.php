<?php
include("../koneksi.php");
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Data Produk</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Harga</label>
      <input type="number" name="price" class="form-control" value="<?= $data['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Jenis</label>
      <input type="text" name="jenis" class="form-control" value="<?= $data['jenis'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stock" class="form-control" value="<?= $data['stock'] ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if(isset($_POST['update'])){
    $nama = $_POST['nama_produk'];
    $price = $_POST['price'];
    $jenis = $_POST['jenis'];
    $stock = $_POST['stock'];
    mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', price='$price', jenis='$jenis', stock='$stock' WHERE id_produk='$id'");
    echo "<script>alert('Data produk berhasil diperbarui!');window.location='tampil.php';</script>";
  }
  ?>
</div>
</body>
</html>
