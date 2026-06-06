<?php
session_start();
include "../koneksi.php";
include "layout_admin.php";
?>

<h1>Laporan Penyewaan</h1>

<div class="card mt-3 mb-3">
  <div class="card-body">
    <form method="POST" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" class="form-control" name="tgl_awal" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal Akhir</label>
        <input type="date" class="form-control" name="tgl_akhir" required>
      </div>
      <div class="col-md-4 align-self-end">
        <button type="submit" name="cari" class="btn btn-primary w-100">Cari</button>
      </div>
    </form>
  </div>
</div>

<?php
if(isset($_POST['cari'])) {
  $tgl_awal = $_POST['tgl_awal'];
  $tgl_akhir = $_POST['tgl_akhir'];

  $data = mysqli_query($conn, "
    SELECT penyewaan.*, user.nama, mobil.nama_mobil 
    FROM penyewaan
    JOIN user ON penyewaan.id_user = user.id_user
    JOIN mobil ON penyewaan.id_mobil = mobil.id_mobil
    WHERE tanggal_sewa BETWEEN '$tgl_awal' AND '$tgl_akhir'
  ");
?>

<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID Sewa</th>
        <th>Nama Penyewa</th>
        <th>Nama Mobil</th>
        <th>Hari Sewa</th>
        <th>Tgl Sewa</th>
        <th>Status</th>
        <th>Denda</th>
      </tr>
    </thead>
    <tbody>
      <?php
      while($d=mysqli_fetch_array($data)) {
      ?>
        <tr>
          <td><?= $d['id_sewa']; ?></td>
          <td><?= $d['nama']; ?></td>
          <td><?= $d['nama_mobil']; ?></td>
          <td><?= $d['jumlah_sewa']; ?> hari</td>
          <td><?= date('d-m-Y', strtotime($d['tanggal_sewa'])); ?></td>
          <td><?= $d['status_sewa']; ?></td>
          <td>Rp <?= number_format($d['denda']); ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php } ?>

<?php include "layout_admin_end.php"; ?>
