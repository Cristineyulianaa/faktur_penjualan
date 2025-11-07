<?php
include("../koneksi.php");
$data = mysqli_query($koneksi, "SELECT * FROM customer ORDER BY id_customer ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Data Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { margin: 40px; }
  .judul { text-align: center; margin-bottom: 30px; }
</style>
</head>
<body>
  <h3 class="judul">Laporan Data Customer</h3>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Customer</th>
        <th>Alamat</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
          <td><?= $row['id_customer'] ?></td>
          <td><?= $row['nama_customer'] ?></td>
          <td><?= $row['alamat'] ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <button onclick="window.print()" class="btn btn-primary">🖨 Cetak</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </div>
</body>
</html>
