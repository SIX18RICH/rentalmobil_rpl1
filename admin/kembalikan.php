<?php
include "../koneksi.php";

$id_sewa = $_GET['id'];

$data = mysqli_query(
$conn,
"SELECT * FROM penyewaan
WHERE id_sewa='$id_sewa'"
);

$sewa = mysqli_fetch_assoc($data);

$id_mobil = $sewa['id_mobil'];
$jumlah_sewa = $sewa['jumlah_sewa'];

$tanggal_sewa = $sewa['tanggal_sewa'];

$batas_sewa = 3;

$hari_sewa =
floor(
(
strtotime(date("Y-m-d"))
-
strtotime($tanggal_sewa)
)
/
86400
);

$terlambat = $hari_sewa - $batas_sewa;

if($terlambat > 0)
{
    $denda = $terlambat * 50000;
}
else
{
    $denda = 0;
}

mysqli_query(
$conn,
"UPDATE mobil
SET jumlah = jumlah + $jumlah_sewa
WHERE id_mobil='$id_mobil'"
);

mysqli_query(
$conn,
"UPDATE penyewaan
SET
status_sewa='Dikembalikan',
tanggal_kembali=CURDATE(),
denda='$denda'
WHERE id_sewa='$id_sewa'"
);

header("Location: penyewaan.php");
?>

