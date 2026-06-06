<?php
session_start();
include "../koneksi.php";

// Validasi session
if (!isset($_SESSION['id_user'])) {
  header("Location: ../login.php");
  exit;
}

// Untuk halaman ini ada 2 mode:
// 1) Tanpa ?id -> tampil daftar mobil (katalog)
// 2) Dengan ?id -> tampil form sewa mobil tersebut

$mobil = null;
$id_mobil = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id_mobil = (int)$_GET['id'];
  $data = mysqli_query(
    $conn,
    "SELECT * FROM mobil WHERE id_mobil='" . $id_mobil . "'"
  );
  $mobil = mysqli_fetch_array($data);

  if (!$mobil) {
    header("Location: mobil.php");
    exit;
  }
}

?>



<?php include "layout_penyewa.php"; ?>

<?php if (!isset($_GET['id']) || !is_numeric($_GET['id'])): ?>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Sewa Mobil</h1>
    <div class="text-muted small">Pilih mobil terlebih dahulu.</div>
  </div>
  <a href="mobil.php" class="btn btn-outline-secondary shadow-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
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
          $dataAll = mysqli_query(
            $conn,
            "SELECT *, status_mobil(jumlah) AS status FROM mobil"
          );
          while($row = mysqli_fetch_array($dataAll))
          {
          ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= $row['nama_mobil']; ?></div>
              </td>
              <td><?= $row['jumlah']; ?></td>
              <td><?= $row['kondisi']; ?></td>
              <td>Rp <?= number_format($row['harga_sewa']); ?></td>
              <td>
                <?php if((int)$row['jumlah'] > 0){ ?>
                  <span class="badge text-bg-success">Tersedia</span>
                <?php } else { ?>
                  <span class="badge text-bg-danger">Habis</span>
                <?php } ?>
              </td>
              <td>
                <?php if((int)$row['jumlah'] > 0){ ?>
                  <a href="sewa.php?id=<?=$row['id_mobil'];?>" class="btn btn-sm btn-primary">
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

<?php else: ?>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Sewa Mobil</h1>
    <div class="text-muted small">Isi jumlah sewa lalu konfirmasi.</div>
  </div>
  <a href="sewa.php" class="btn btn-outline-secondary shadow-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <form method="POST" class="row g-3">
      <div class="col-12">
        <label class="form-label">Nama Mobil</label>
        <input type="text" class="form-control" value="<?= $mobil['nama_mobil']; ?>" readonly>
      </div>

      <div class="col-md-4">
        <label class="form-label">Jumlah Sewa</label>
        <input type="number" class="form-control" name="jumlah_sewa" required>
      </div>

      <div class="col-md-8 d-flex align-items-end">
        <button type="submit" name="sewa" class="btn btn-primary w-100">
          <i class="bi bi-bag-plus me-2"></i>Sewa Mobil
        </button>
      </div>
    </form>
  </div>
</div>


<?php
if(isset($_POST['sewa']))
{

$id_user = $_SESSION['id_user'];

$jumlah = $_POST['jumlah_sewa'];

// Cast agar aman untuk prosedur
$id_user = (int)$id_user;
$jumlah = (int)$jumlah;

mysqli_query(
  $conn,
  "CALL sewa_mobil($id_user,$id_mobil,$jumlah)"
);

// Tutup result set dari stored procedure (mencegah error lanjutan)
while (mysqli_more_results($conn)) {
  mysqli_next_result($conn);
}

echo "
<script>

alert('Mobil berhasil disewa');

window.location='mobil.php';

</script>
";

}
?>

<?php endif; ?>
</div>
</body>
</html>


