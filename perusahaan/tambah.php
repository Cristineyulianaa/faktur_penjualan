<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Perusahaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Data Perusahaan</h3>
  <form method="post">
    <div class="mb-3">
      <label>Nama Perusahaan</label>
      <input type="text" name="nama_perusahaan" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>No. Telp</label>
      <input type="text" name="no_telp" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Fax</label>
      <input type="text" name="fax" class="form-control">
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if(isset($_POST['simpan'])){
    $nama = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['no_telp'];
    $fax = $_POST['fax'];
    mysqli_query($koneksi, "INSERT INTO perusahaan(nama_perusahaan, alamat, no_telp, fax) VALUES('$nama','$alamat','$telp','$fax')");
    echo "<script>alert('Data perusahaan berhasil disimpan!');window.location='tampil.php';</script>";
  }
  ?>
</div>
</body>
</html>
