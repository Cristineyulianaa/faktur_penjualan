<?php include("../koneksi.php");
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$row = mysqli_fetch_assoc($data);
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
  <h3>Edit Produk</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Produk</label>
      <input type="text" name="nama_produk" value="<?php echo $row['nama_produk']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Harga (Rp)</label>
      <input type="number" name="price" value="<?php echo $row['price']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis</label>
      <input type="text" name="jenis" value="<?php echo $row['jenis']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stock" value="<?php echo $row['stock']; ?>" class="form-control" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['update'])) {
    $nama  = $_POST['nama_produk'];
    $price = $_POST['price'];
    $jenis = $_POST['jenis'];
    $stock = $_POST['stock'];

    $update = "UPDATE produk SET nama_produk='$nama', price='$price', jenis='$jenis', stock='$stock' WHERE id_produk='$id'";
    if (mysqli_query($koneksi, $update)) {
      echo "<script>alert('Data produk berhasil diperbarui!');window.location='tampil.php';</script>";
    } else {
      echo "<script>alert('Gagal memperbarui data!');</script>";
    }
  }
  ?>
</div>
</body>
</html>
