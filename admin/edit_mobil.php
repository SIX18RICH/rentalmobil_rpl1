<?php
include "../koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mobil WHERE id_mobil='$id'");
$d = mysqli_fetch_array($data);

session_start();
include "layout_admin.php";
?>

<h1>Edit Mobil</h1>

<div class="row mt-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Nama Mobil</label>
            <input type="text" class="form-control" name="nama_mobil" value="<?php echo $d['nama_mobil']; ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Jumlah Unit</label>
            <input type="number" class="form-control" name="jumlah" value="<?php echo $d['jumlah']; ?>" min="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Harga Sewa/Hari (Rp)</label>
            <input type="number" class="form-control" name="harga_sewa" value="<?php echo $d['harga_sewa']; ?>" min="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kondisi</label>
            <select class="form-control" name="kondisi" required>
              <option value="Baik" <?php echo $d['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
              <option value="Cukup" <?php echo $d['kondisi'] == 'Cukup' ? 'selected' : ''; ?>>Cukup</option>
              <option value="Rusak" <?php echo $d['kondisi'] == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
            </select>
          </div>

          <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
if(isset($_POST['update'])) {
  mysqli_query($conn, "UPDATE mobil SET nama_mobil='$_POST[nama_mobil]', jumlah='$_POST[jumlah]', kondisi='$_POST[kondisi]', harga_sewa='$_POST[harga_sewa]' WHERE id_mobil='$id'");
  header("Location: mobil.php");
}
?>

<?php include "layout_admin_end.php"; ?>
