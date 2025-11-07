<?php
include("../koneksi.php");

// Generate nomor faktur otomatis
$query_last = mysqli_query($koneksi, "SELECT MAX(no_faktur) AS last_faktur FROM faktur");
$data_last  = mysqli_fetch_assoc($query_last);
$last_num   = (int) substr($data_last['last_faktur'], 3);
$new_num    = $last_num + 1;
$no_faktur  = "FKT" . str_pad($new_num, 3, "0", STR_PAD_LEFT);

// Proses simpan transaksi
if (isset($_POST['simpan'])) {
    $tgl_faktur    = date('Y-m-d');
    $id_customer   = $_POST['id_customer'];
    $id_perusahaan = $_POST['id_perusahaan'];
    $metode_bayar  = $_POST['metode_bayar'];
    $produk        = $_POST['produk'];
    $qty           = $_POST['qty'];

    // Simpan dulu faktur kosong dengan grand_total sementara = 0
    $query_faktur = "INSERT INTO faktur(no_faktur, tgl_faktur, id_customer, id_perusahaan, metode_bayar, grand_total)
                     VALUES('$no_faktur', '$tgl_faktur', '$id_customer', '$id_perusahaan', '$metode_bayar', 0)";
    mysqli_query($koneksi, $query_faktur);

    $grand_total = 0;

    // Loop untuk simpan detail produk
    for ($i = 0; $i < count($produk); $i++) {
        $id_produk = $produk[$i];
        $jumlah    = $qty[$i];

        // Ambil harga produk
        $q_harga = mysqli_query($koneksi, "SELECT price FROM produk WHERE id_produk='$id_produk'");
        $d_harga = mysqli_fetch_assoc($q_harga);
        $harga   = $d_harga['price'];

        // Hitung total per item
        $total   = $harga * $jumlah;
        $grand_total += $total;

        // Simpan ke detail_faktur (pakai kolom 'price')
        mysqli_query($koneksi, "INSERT INTO detail_faktur(no_faktur, id_produk, qty, price)
                                VALUES('$no_faktur', '$id_produk', '$jumlah', '$harga')");
    }

    // Update grand total setelah semua detail disimpan
    mysqli_query($koneksi, "UPDATE faktur SET grand_total='$grand_total' WHERE no_faktur='$no_faktur'");

    echo "<script>alert('✅ Transaksi berhasil disimpan!');window.location='tampil.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Transaksi Penjualan</h3>

  <form method="post">
    <div class="mb-3">
      <label>No Faktur</label>
      <input type="text" name="no_faktur" class="form-control" value="<?= $no_faktur ?>" readonly>
    </div>

    <div class="mb-3">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <option value="">-- Pilih Customer --</option>
        <?php
        $customer = mysqli_query($koneksi, "SELECT * FROM customer ORDER BY nama_customer ASC");
        while ($c = mysqli_fetch_assoc($customer)) {
          echo "<option value='{$c['id_customer']}'>{$c['nama_customer']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Perusahaan</label>
      <select name="id_perusahaan" class="form-control" required>
        <option value="">-- Pilih Perusahaan --</option>
        <?php
        $perusahaan = mysqli_query($koneksi, "SELECT * FROM perusahaan ORDER BY nama_perusahaan ASC");
        while ($p = mysqli_fetch_assoc($perusahaan)) {
          echo "<option value='{$p['id_perusahaan']}'>{$p['nama_perusahaan']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Metode Bayar</label>
      <select name="metode_bayar" class="form-control" required>
        <option value="Cash">Cash</option>
        <option value="Transfer">Transfer</option>
      </select>
    </div>

    <hr>
    <h5>Detail Produk</h5>

    <div id="produk-list">
      <div class="row mb-2">
        <div class="col-md-5">
          <select name="produk[]" class="form-control" required>
            <option value="">-- Pilih Produk --</option>
            <?php
            $produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
            while ($p = mysqli_fetch_assoc($produk)) {
              echo "<option value='{$p['id_produk']}'>{$p['nama_produk']} (Rp " . number_format($p['price'], 0, ',', '.') . ")</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-md-3">
          <input type="number" name="qty[]" class="form-control" placeholder="Qty" min="1" required>
        </div>
      </div>
    </div>

    <button type="button" class="btn btn-info btn-sm mb-3" id="add-produk">+ Tambah Produk</button>
    <br>
    <button type="submit" name="simpan" class="btn btn-success">Simpan Transaksi</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<script>
// Tambah baris produk dinamis
document.getElementById('add-produk').addEventListener('click', function(){
  const div = document.createElement('div');
  div.classList.add('row', 'mb-2');
  div.innerHTML = `
    <div class="col-md-5">
      <select name="produk[]" class="form-control" required>
        <option value="">-- Pilih Produk --</option>
        <?php
        $produk2 = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
        while ($p2 = mysqli_fetch_assoc($produk2)) {
          echo "<option value='{$p2['id_produk']}'>{$p2['nama_produk']} (Rp " . number_format($p2['price'], 0, ',', '.') . ")</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-3">
      <input type="number" name="qty[]" class="form-control" placeholder="Qty" min="1" required>
    </div>
  `;
  document.getElementById('produk-list').appendChild(div);
});
</script>
</body>
</html>
