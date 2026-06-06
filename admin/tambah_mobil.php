<?php
include "../koneksi.php";
session_start();

if(isset($_POST['simpan'])) {
  $nama_mobil = $_POST['nama_mobil'];
  $jumlah = $_POST['jumlah'];
  $kondisi = $_POST['kondisi'];
  $harga_sewa = $_POST['harga_sewa'];

  mysqli_query($conn, "INSERT INTO mobil (nama_mobil, jumlah, kondisi, harga_sewa) VALUES ('$nama_mobil', '$jumlah', '$kondisi', '$harga_sewa')");

  header("Location: mobil.php");
  exit;
}

include "layout_admin.php";
?>

<h1>Tambah Mobil Baru</h1>


<div class="row mt-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <form action="" method="POST">
          <div class="mb-3">
            <label class="form-label">Nama Mobil</label>
            <input type="text" class="form-control" name="nama_mobil" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Jumlah Unit</label>
            <input type="number" class="form-control" name="jumlah" min="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Harga Sewa/Hari (Rp)</label>
            <input type="number" class="form-control" name="harga_sewa" min="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kondisi</label>
            <select class="form-control" name="kondisi" required>
              <option value="">Pilih kondisi</option>
              <option value="Baik">Baik</option>
              <option value="Cukup">Cukup</option>
              <option value="Rusak">Rusak</option>
            </select>
          </div>

          <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include "layout_admin_end.php"; ?>
