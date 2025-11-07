<?php
include("../koneksi.php");

$id = $_GET['id'];
$query = "DELETE FROM produk WHERE id_produk='$id'";
if (mysqli_query($koneksi, $query)) {
  echo "<script>alert('Produk berhasil dihapus!');window.location='tampil.php';</script>";
} else {
  echo "<script>alert('Gagal menghapus produk: " . mysqli_error($koneksi) . "');window.location='tampil.php';</script>";
}
?>
