<?php
// perusahaan/hapus.php
include("../koneksi.php");

if (!isset($_GET['id'])) {
    die("ID perusahaan tidak diberikan.");
}

$id = (int) $_GET['id'];

// Mulai transaction
mysqli_begin_transaction($koneksi);

try {
    // Cek apakah ada faktur terkait
    $cek = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM faktur WHERE id_perusahaan = $id");
    $c = mysqli_fetch_assoc($cek);
    if ($c['total'] > 0) {
        // Hapus detail_faktur terkait faktur milik perusahaan ini
        $delDetail = "
            DELETE d FROM detail_faktur d
            JOIN faktur f ON d.no_faktur = f.no_faktur
            WHERE f.id_perusahaan = $id
        ";
        mysqli_query($koneksi, $delDetail);

        // Hapus faktur terkait
        mysqli_query($koneksi, "DELETE FROM faktur WHERE id_perusahaan = $id");
    }

    // Hapus perusahaan sendiri
    mysqli_query($koneksi, "DELETE FROM perusahaan WHERE id_perusahaan = $id");

    // Commit
    mysqli_commit($koneksi);

    echo "<script>alert('Hapus berhasil.');window.location='tampil.php';</script>";
} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo "<script>alert('Gagal menghapus: " . mysqli_real_escape_string($koneksi, $e->getMessage()) . "');window.location='tampil.php';</script>";
}
