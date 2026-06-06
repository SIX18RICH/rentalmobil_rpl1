<?php
session_start();
include "../koneksi.php";
include "layout_penyewa.php";
?>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Daftar Mobil Rental</h1>
    <div class="text-muted small">Pilih mobil yang tersedia untuk melakukan penyewaan.</div>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Mobil</th>
            <th style="width:120px;">Jumlah</th>
            <th style="width:180px;">Kondisi</th>
            <th style="width:160px;">Harga Sewa</th>
            <th style="width:140px;">Status</th>
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $data = mysqli_query(
            $conn,
            "SELECT *,
status_mobil(jumlah) AS status
FROM mobil"
          );

          while($d = mysqli_fetch_array($data))
          {
          ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= $d['nama_mobil']; ?></div>
              </td>
              <td><?= $d['jumlah']; ?></td>
              <td><?= $d['kondisi']; ?></td>
              <td>Rp <?= number_format($d['harga_sewa']); ?></td>
              <td>
                <?php if((int)$d['jumlah'] > 0){ ?>
                  <span class="badge text-bg-success">Tersedia</span>
                <?php } else { ?>
                  <span class="badge text-bg-danger">Habis</span>
                <?php } ?>
              </td>
              <td>
                <?php if((int)$d['jumlah'] > 0){ ?>
                  <a href="sewa.php?id=<?=$d['id_mobil'];?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-bag-plus me-1"></i> Sewa
                  </a>
                <?php } else { ?>
                  <span class="text-muted">—</span>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</div>
</body>
</html>

