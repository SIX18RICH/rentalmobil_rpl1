<?php
session_start();
include "../koneksi.php";
include "layout_admin.php";
?>

<h1>Data Penyewaan</h1>

<div class="table-responsive mt-3">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID Sewa</th>
        <th>ID User</th>
        <th>ID Mobil</th>
        <th>Jumlah</th>
        <th>Tgl Sewa</th>
        <th>Status</th>
        <th>Tgl Kembali</th>
        <th>Denda</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $data = mysqli_query($conn, "SELECT * FROM penyewaan");
      while($d=mysqli_fetch_array($data)) {
      ?>
        <tr>
          <td><?php echo $d['id_sewa']; ?></td>
          <td><?php echo $d['id_user']; ?></td>
          <td><?php echo $d['id_mobil']; ?></td>
          <td><?php echo $d['jumlah_sewa']; ?> hari</td>
          <td><?php echo date('d-m-Y', strtotime($d['tanggal_sewa'])); ?></td>
          <td><?php echo $d['status_sewa']; ?></td>
          <td><?php echo $d['tanggal_kembali'] ? date('d-m-Y', strtotime($d['tanggal_kembali'])) : '-'; ?></td>
          <td>Rp <?php echo number_format($d['denda']); ?></td>
          <td>
            <?php if($d['status_sewa']=="Disewa") { ?>
              <a href="kembalikan.php?id=<?php echo $d['id_sewa']; ?>" class="btn btn-primary btn-sm">Kembalikan</a>
            <?php } else { ?>
              <span>Selesai</span>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include "layout_admin_end.php"; ?>
