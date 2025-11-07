<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Customer</h3>

  <!-- Tombol navigasi -->
  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <a href="tambah.php" class="btn btn-success mb-3">Tambah Customer</a>
  <a href="cetak.php" class="btn btn-primary mb-3">Cetak Data Customer</a>

  <!-- Tabel data -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Customer</th>
        <th>Alamat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $data = mysqli_query($koneksi, "SELECT * FROM customer ORDER BY id_customer ASC");
      if (mysqli_num_rows($data) > 0) {
        while($row = mysqli_fetch_assoc($data)){
          echo "<tr>
            <td>{$row['id_customer']}</td>
            <td>{$row['nama_customer']}</td>
            <td>{$row['alamat']}</td>
            <td>
              <a href='edit.php?id={$row['id_customer']}' class='btn btn-warning btn-sm'>Edit</a>
              <a href='hapus.php?id={$row['id_customer']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='4' class='text-center'>Belum ada data customer.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
