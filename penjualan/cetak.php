<?php
include("../koneksi.php");

if (!isset($_GET['no_faktur'])) {
    die("Nomor faktur tidak ditemukan!");
}

$no_faktur = $_GET['no_faktur'];

// Ambil data header faktur
$query_faktur = "
    SELECT f.*, c.nama_customer, c.alamat AS alamat_customer,
           p.nama_perusahaan, p.alamat AS alamat_perusahaan
    FROM faktur f
    JOIN customer c ON f.id_customer = c.id_customer
    JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
    WHERE f.no_faktur = '$no_faktur'
";
$result_faktur = mysqli_query($koneksi, $query_faktur);

if (mysqli_num_rows($result_faktur) == 0) {
    die("Nomor faktur tidak ditemukan!");
}

$faktur = mysqli_fetch_assoc($result_faktur);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Faktur Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { margin: 40px; }
.table th, .table td { vertical-align: middle; }
</style>
</head>
<body>

<h3 class="text-center mb-4">FAKTUR PENJUALAN</h3>

<div class="row mb-4">
  <div class="col-md-6">
    <strong>Perusahaan</strong><br>
    <?= htmlspecialchars($faktur['nama_perusahaan']) ?><br>
    <?= htmlspecialchars($faktur['alamat_perusahaan']) ?><br>
  </div>
  <div class="col-md-6 text-end">
    <strong>Customer</strong><br>
    <?= htmlspecialchars($faktur['nama_customer']) ?><br>
    <?= htmlspecialchars($faktur['alamat_customer']) ?><br>
  </div>
</div>

<div class="mb-3">
  <strong>No Faktur:</strong> <?= $faktur['no_faktur'] ?><br>
  <strong>Tanggal:</strong> <?= $faktur['tgl_faktur'] ?><br>
  <strong>Metode Bayar:</strong> <?= $faktur['metode_bayar'] ?><br>
</div>

<h5>Detail Penjualan</h5>
<table class="table table-bordered">
  <thead class="table-light">
    <tr>
      <th>No</th>
      <th>Nama Produk</th>
      <th>Qty</th>
      <th>Harga Satuan</th>
      <th>Subtotal</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $query_detail = "
      SELECT pr.nama_produk, df.qty, pr.price
      FROM detail_faktur df
      JOIN produk pr ON df.id_produk = pr.id_produk
      WHERE df.no_faktur = '$no_faktur'
  ";
  $result_detail = mysqli_query($koneksi, $query_detail);
  $no = 1;
  $total = 0;

  while ($row = mysqli_fetch_assoc($result_detail)) {
      $subtotal = $row['qty'] * $row['price'];
      $total += $subtotal;
      echo "
      <tr>
        <td>{$no}</td>
        <td>{$row['nama_produk']}</td>
        <td>{$row['qty']}</td>
        <td>Rp " . number_format($row['price'], 0, ',', '.') . "</td>
        <td>Rp " . number_format($subtotal, 0, ',', '.') . "</td>
      </tr>";
      $no++;
  }
  ?>
  </tbody>
  <tfoot>
    <tr>
      <th colspan="4" class="text-end">Grand Total</th>
      <th>Rp <?= number_format($total, 0, ',', '.') ?></th>
    </tr>
  </tfoot>
</table>

<div class="text-center mt-4">
  <button class="btn btn-primary" onclick="window.print()">🖨 Cetak</button>
  <a href="tampil.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
