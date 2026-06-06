<?php
// Common penyewa layout (UI only). Do not modify DB structure or PHP logic in pages.
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rental Mobil - Penyewa</title>
</head>
<body>
  <link rel="stylesheet" href="../styles.css">

  <div class="container">
    <div class="top">
      <div>
        <h2 style="margin:0;font-size:18px;">Rental Mobil - Penyewa</h2>
        <div class="muted">Selamat datang, <?= $_SESSION['nama'] ?? ($_SESSION['username'] ?? '') ; ?></div>
      </div>
      <div>
        <a href="../logout.php">Logout</a>
      </div>
    </div>

    <div class="layout">
      <aside class="sidebar">
        <div class="brand">🚗 Rental Mobil</div>
        <div class="nav">
          <a href="dashboard.php">Dashboard</a>
          <a href="mobil.php">Data Mobil</a>
          <a href="sewa.php">Penyewaan</a>
          <a href="../logout.php">Logout</a>
        </div>
      </aside>

      <main class="content">

