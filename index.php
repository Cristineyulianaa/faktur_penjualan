<?php
session_start();

// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

include("koneksi.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Faktur Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
// Fungsi untuk konfirmasi logout
function confirmLogout() {
  return confirm("Apakah Anda yakin ingin keluar?");
}
</script>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">Sistem Faktur Penjualan</span>
    <div class="d-flex">
      <!-- Tambahkan konfirmasi di tombol logout -->
      <a href="logout.php" onclick="return confirmLogout();" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center mb-4">Selamat Datang di Dashboard Admin</h2>
  
  <div class="row g-4">

    <div class="col-md-3">
      <a href="customer/tampil.php" class="btn btn-outline-primary btn-lg w-100">
        Kelola Customer
      </a>
    </div>

    <div class="col-md-3">
      <a href="perusahaan/tampil.php" class="btn btn-outline-success btn-lg w-100">
        Kelola Perusahaan
      </a>
    </div>

    <div class="col-md-3">
      <a href="produk/tampil.php" class="btn btn-outline-warning btn-lg w-100">
        Kelola Produk
      </a>
    </div>

    <div class="col-md-3">
      <a href="penjualan/tampil.php" class="btn btn-outline-danger btn-lg w-100">
        Kelola Penjualan
      </a>
    </div>

  </div>
</div>

<footer class="text-center mt-5 text-secondary">
  <p>&copy; <?php echo date('Y'); ?> Sistem Faktur Penjualan - Dibuat oleh Admin</p>
</footer>

</body>
</html>
