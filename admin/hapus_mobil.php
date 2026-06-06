<?php
include "../koneksi.php";

session_start();

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM mobil
WHERE id_mobil='$id'"
);

header("Location: mobil.php");
?>

