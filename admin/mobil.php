<?php
session_start();
include "../koneksi.php";
include "layout_admin.php";
?>

<div class="mb-3">
  <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
    <div>
      <h1 class="h3 mb-1">Data Mobil</h1>
      <div class="text-muted small">Kelola data mobil, kondisi, dan harga sewa</div>
    </div>
    <a href="tambah_mobil.php" class="btn btn-primary shadow-sm" style="border-radius:12px;">
      <i class="bi bi-plus-lg me-1"></i> Tambah Mobil
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Nama Mobil</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Harga Sewa</th>
            <th style="width: 170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $data = mysqli_query($conn, "SELECT * FROM mobil");
          while($d = mysqli_fetch_array($data)) {
          ?>
            <tr>
              <td><?php echo $d['id_mobil']; ?></td>
              <td class="fw-semibold"><?php echo $d['nama_mobil']; ?></td>
              <td><?php echo $d['jumlah']; ?></td>
              <td>
                <?php
                  $kondisi = $d['kondisi'];
                  if($kondisi === 'Baik'){
                    echo '<span class="badge text-bg-success">Baik</span>';
                  } elseif($kondisi === 'Cukup'){
                    echo '<span class="badge text-bg-warning">Cukup</span>';
                  } else {
                    echo '<span class="badge text-bg-danger">Rusak</span>';
                  }
                ?>
              </td>
              <td>Rp <?php echo number_format($d['harga_sewa']); ?></td>
              <td>
                <div class="d-flex gap-2">
                  <a href="edit_mobil.php?id=<?php echo $d['id_mobil']; ?>" class="btn btn-warning btn-sm shadow-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <a href="hapus_mobil.php?id=<?php echo $d['id_mobil']; ?>" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Yakin?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "layout_admin_end.php"; ?>

