<?php
session_start();
include "./koneksi.php";

$result = mysqli_query($koneksi, "
  SELECT p.*, pl.nama, pl.no_hp 
  FROM pemesanan p
  JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
  ORDER BY p.id_pemesanan DESC
  LIMIT 1
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="bootstrap.css"/>
  <title>Detail Pemesanan</title>
</head>
<body>
  <?php while ($data = mysqli_fetch_assoc($result)) { ?>
    <hr class="my-4" />
    <div class="bg-light p-3 rounded shadow-sm">
      <h5 class="fw-bold text-center mb-3">Detail Pemesanan</h5>
      <table class="table table-bordered">
        <tr><th>Cabang</th><td><?=$data['cabang']?></td></tr>
        <tr><th>Nama</th><td><?=$data['nama']?></td></tr>
        <tr><th>No. HP</th><td><?=$data['no_hp']?></td></tr>
        <tr><th>Jumlah Kotak</th><td><?=$data['jumlah_kotak']?></td></tr>
        <tr><th>Harga Satuan</th><td>Rp <?=$data['hargaSatuan']?></td></tr>
        <tr><th>Tagihan Awal</th><td>Rp <?=$data['tagihan_awal']?></td></tr>
        <tr><th>Diskon</th><td>Rp <?=$data['diskon']?></td></tr>
        <tr class="table-warning">
          <th>Total Tagihan Akhir</th>
          <td><strong>Rp <?= number_format($data['tagihan_akhir'], 0, ',', '.') ?></strong></td>
        </tr>
      </table>
    </div>
  <?php } ?>
</body>
</html>
