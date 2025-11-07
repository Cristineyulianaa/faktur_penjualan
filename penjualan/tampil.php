<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Penjualan (Faktur)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Faktur Penjualan</h3>

  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <a href="tambah.php" class="btn btn-success mb-3">Tambah Transaksi</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No Faktur</th>
        <th>Tanggal</th>
        <th>Customer</th>
        <th>Perusahaan</th>
        <th>Metode Bayar</th>
        <th>Grand Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $query = "SELECT f.*, c.nama_customer, p.nama_perusahaan 
                FROM faktur f
                JOIN customer c ON f.id_customer = c.id_customer
                JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                ORDER BY f.no_faktur DESC";
      $data = mysqli_query($koneksi, $query);
      
      if (mysqli_num_rows($data) > 0) {
        while ($row = mysqli_fetch_assoc($data)) {
          echo "<tr>
            <td>{$row['no_faktur']}</td>
            <td>{$row['tgl_faktur']}</td>
            <td>{$row['nama_customer']}</td>
            <td>{$row['nama_perusahaan']}</td>
            <td>{$row['metode_bayar']}</td>
            <td>Rp " . number_format($row['grand_total'], 0, ',', '.') . "</td>
            <td>
              <a href='cetak.php?no_faktur={$row['no_faktur']}' class='btn btn-info btn-sm'>Cetak</a>
              <a href='hapus.php?no_faktur={$row['no_faktur']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus faktur ini?\")'>Hapus</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='7' class='text-center'>Belum ada data transaksi.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
