<?php
include("../koneksi.php"); // pastikan file koneksi ada di folder utama

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_customer']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // Simpan ke database
    $query = "INSERT INTO customer (nama_customer, alamat) VALUES ('$nama', '$alamat')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data customer berhasil ditambahkan!'); window.location='tampil.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Customer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Data Customer</h3>
  <a href="tampil.php" class="btn btn-secondary mb-3">Kembali</a>

  <form method="post">
    <div class="mb-3">
      <label for="nama_customer" class="form-label">Nama Customer</label>
      <input type="text" name="nama_customer" id="nama_customer" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="alamat" class="form-label">Alamat</label>
      <textarea name="alamat" id="alamat" class="form-control" required></textarea>
    </div>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
  </form>
</div>
</body>
</html>
