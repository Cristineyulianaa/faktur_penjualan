<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Produk</h3>
  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <a href="tambah.php" class="btn btn-success mb-3">Tambah Produk</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jenis</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk ASC");
      if (mysqli_num_rows($data) > 0) {
        while($row = mysqli_fetch_assoc($data)){
          echo "<tr>
            <td>{$row['id_produk']}</td>
            <td>{$row['nama_produk']}</td>
            <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
            <td>{$row['jenis']}</td>
            <td>{$row['stock']}</td>
            <td>
              <a href='edit.php?id={$row['id_produk']}' class='btn btn-warning btn-sm'>Edit</a>
              <a href='hapus.php?id={$row['id_produk']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus produk ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='6' class='text-center'>Belum ada data produk.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
