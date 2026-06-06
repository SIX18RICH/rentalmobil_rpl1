<?php
session_start();
include "../koneksi.php";
include "layout_penyewa.php";
?>

<div class="grid-3">
  <div class="card">
    <h3>Katalog</h3>
    <?php
      $dataTotalMobil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM mobil");
      $row = mysqli_fetch_assoc($dataTotalMobil);
      $totalMobil = (int)($row['total'] ?? 0);
    ?>
    <div class="value"><?= $totalMobil; ?></div>
    <div class="desc">Total mobil yang tersedia.</div>
    <div style="margin-top:10px;">
      <a href="mobil.php" class="btn primary">Jelajahi</a>
    </div>
  </div>

  <div class="card">
    <h3>Transaksi</h3>
    <?php
      $id_user = $_SESSION['id_user'] ?? 0;
      $dataMy = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penyewaan WHERE id_user='$id_user'");
      $row = mysqli_fetch_assoc($dataMy);
      $totalSewa = (int)($row['total'] ?? 0);
    ?>
    <div class="value"><?= $totalSewa; ?></div>
    <div class="desc">Jumlah transaksi sewa Anda.</div>
    <div style="margin-top:10px;">
      <a href="mobil.php" class="btn primary">Sewa Lagi</a>
    </div>
  </div>

  <div class="card">
    <h3>Panduan</h3>
    <div class="desc" style="margin-top:8px;">
      <ul style="margin:0;padding-left:18px;">
        <li>Pilih mobil yang tersedia</li>
        <li>Isi jumlah sewa</li>
        <li>Pengembalian melalui admin</li>
      </ul>
    </div>
  </div>
</div>

<?php
include "layout_penyewa_end.php";
?>


