<?php include("../koneksi.php"); 
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM customer WHERE id_customer='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Data Customer</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Customer</label>
      <input type="text" name="nama_customer" class="form-control" value="<?= $data['nama_customer'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
    </div>
    <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>
  <?php
  if(isset($_POST['update'])){
    $nama = $_POST['nama_customer'];
    $alamat = $_POST['alamat'];
    mysqli_query($koneksi, "UPDATE customer SET nama_customer='$nama', alamat='$alamat' WHERE id_customer='$id'");
    echo "<script>alert('Data berhasil diperbarui!');window.location='tampil.php';</script>";
  }
  ?>
</div>
</body>
</html>
