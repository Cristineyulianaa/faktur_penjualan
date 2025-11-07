<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Perusahaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Perusahaan</h3>
  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <a href="tambah.php" class="btn btn-success mb-3">Tambah Perusahaan</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Perusahaan</th>
        <th>Alamat</th>
        <th>No. Telp</th>
        <th>Fax</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $data = mysqli_query($koneksi, "SELECT * FROM perusahaan ORDER BY id_perusahaan ASC");
      while($row = mysqli_fetch_assoc($data)){
        echo "<tr>
          <td>{$row['id_perusahaan']}</td>
          <td>{$row['nama_perusahaan']}</td>
          <td>{$row['alamat']}</td>
          <td>{$row['no_telp']}</td>
          <td>{$row['fax']}</td>
          <td>
            <a href='edit.php?id={$row['id_perusahaan']}' class='btn btn-warning btn-sm'>Edit</a>
            <a href='hapus.php?id={$row['id_perusahaan']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data ini?\")'>Hapus</a>
          </td>
        </tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
