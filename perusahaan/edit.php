<?php
include("../koneksi.php");
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM perusahaan WHERE id_perusahaan='$id'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Perusahaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Edit Data Perusahaan</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Perusahaan</label>
      <input type="text" name="nama_perusahaan" class="form-control" value="<?= $data['nama_perusahaan'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>No. Telp</label>
      <input type="text" name="no_telp" class="form-control" value="<?= $data['no_telp'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Fax</label>
      <input type="text" name="fax" class="form-control" value="<?= $data['fax'] ?>">
    </div>
    <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if(isset($_POST['update'])){
    $nama = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['no_telp'];
    $fax = $_POST['fax'];
    mysqli_query($koneksi, "UPDATE perusahaan SET nama_perusahaan='$nama', alamat='$alamat', no_telp='$telp', fax='$fax' WHERE id_perusahaan='$id'");
    echo "<script>alert('Data berhasil diperbarui!');window.location='tampil.php';</script>";
  }
  ?>
</div>
</body>
</html>
