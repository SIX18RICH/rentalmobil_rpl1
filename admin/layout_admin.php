<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>

    <link rel="stylesheet" href="../styles.css">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="container">

    <div class="top">

        <div>
            <h2>Rental Mobil</h2>

            <div class="muted">
                Login sebagai :
                <?= $_SESSION['nama'] ?? ($_SESSION['username'] ?? 'Administrator'); ?>
            </div>
        </div>

        <div>
            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </div>

    </div>

    <div class="layout">

        <aside class="sidebar">

            <div class="brand">
                Rental Mobil
            </div>

            <div class="nav">

                <a href="dashboard.php"
                class="<?= ($currentPage=='dashboard.php') ? 'active':'' ?>">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="mobil.php"
                class="<?= ($currentPage=='mobil.php') ? 'active':'' ?>">
                    <i class="bi bi-car-front-fill"></i>
                    Data Mobil
                </a>

                <a href="penyewaan.php"
                class="<?= ($currentPage=='penyewaan.php') ? 'active':'' ?>">
                    <i class="bi bi-journal-text"></i>
                    Penyewaan
                </a>

                <a href="laporan.php"
                class="<?= ($currentPage=='laporan.php') ? 'active':'' ?>">
                    <i class="bi bi-bar-chart-fill"></i>
                    Laporan
                </a>

            </div>

        </aside>

        <main class="content">