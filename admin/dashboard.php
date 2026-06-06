<?php
session_start();
include "../koneksi.php";
include "layout_admin.php";
?>

<div class="mb-3">
  <h1 style="margin:0 0 6px 0;">Dashboard</h1>
  <div class="muted">Ringkasan data rental mobil</div>
</div>

<?php
$dataMobil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM mobil");
$rowMobil = mysqli_fetch_assoc($dataMobil);
$totalMobil = (int)($rowMobil['total'] ?? 0);

$dataPenyewaan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penyewaan");
$rowPenyewaan = mysqli_fetch_assoc($dataPenyewaan);
$totalPenyewaan = (int)($rowPenyewaan['total'] ?? 0);

$dataPenyewa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM user WHERE role!='admin'");
$rowPenyewa = mysqli_fetch_assoc($dataPenyewa);
$totalPenyewa = (int)($rowPenyewa['total'] ?? 0);
?>

<div class="grid-3">
  <div class="card">
    <h3>Total Mobil</h3>
    <div class="value"><?= $totalMobil; ?></div>
    <div class="desc">Jumlah data mobil</div>
    <div style="margin-top:10px;">
      <a href="mobil.php" class="btn primary">Kelola</a>
    </div>
  </div>

  <div class="card">
    <h3>Total Penyewaan</h3>
    <div class="value"><?= $totalPenyewaan; ?></div>
    <div class="desc">Jumlah transaksi sewa</div>
    <div style="margin-top:10px;">
      <a href="penyewaan.php" class="btn primary">Lihat</a>
    </div>
  </div>

  <div class="card">
    <h3>Total Penyewa</h3>
    <div class="value"><?= $totalPenyewa; ?></div>
    <div class="desc">Jumlah user non-admin</div>
    <div style="margin-top:10px;">
      <a href="laporan.php" class="btn primary">Laporan</a>
    </div>
  </div>
</div>

<?php include "layout_admin_end.php"; ?>

