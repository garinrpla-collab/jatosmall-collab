<?php
session_start();
if (!isset($_SESSION['PetugasID'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kasir</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <button class="btn btn-outline-light me-2" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            ☰
        </button>
        <span class="navbar-text ms-auto text-white">
            <?= htmlspecialchars($_SESSION['Nama']); ?>
        </span>
    </div>
</nav>

<div class="offcanvas offcanvas-start bg-white" tabindex="-1" id="sidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu Kasir</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">

        <a href="index.php" class="btn btn-outline-primary w-100 mb-2">
            Dashboard
        </a>

        <div class="accordion" id="menuAccordion">

            <!-- Master Data -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingMaster">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#masterData">
                        Master Data
                    </button>
                </h2>
                <div id="masterData" class="accordion-collapse collapse show" data-bs-parent="#menuAccordion">
                    <div class="accordion-body p-2">
                        <a href="index.php?page=produk" class="btn btn-light w-100 mb-2">Data Produk</a>
                        <a href="index.php?page=supplier" class="btn btn-light w-100 mb-2">Data Supplier</a>
                        <a href="index.php?page=penjualan" class="btn btn-light w-100 mb-2">Penjualan</a>
                        <a href="index.php?page=pelanggan" class="btn btn-light w-100 mb-2">Pelanggan</a>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingLaporan">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#laporanMenu">
                        Laporan
                    </button>
                </h2>
                <div id="laporanMenu" class="accordion-collapse collapse" data-bs-parent="#menuAccordion">
                    <div class="accordion-body p-2">
                        <a href="index.php?page=laporan_penjualan" class="btn btn-light w-100 mb-2">Laporan Penjualan</a>
                    </div>
                </div>
            </div>

        </div>

        <a href="../logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
    </div>
</div>

<div class="container p-4">

<?php
if (isset($_GET['page'])) {
    include "pages/" . basename($_GET['page']) . ".php";
} else {
?>

<h2 class="mb-4">Dashboard</h2>

<?php
include "../koneksi.php";

$qProduk     = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk");
$qSupplier   = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM supplier");
$qTransaksi  = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan");
$qPelanggan  = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan");

$dProduk    = mysqli_fetch_assoc($qProduk);
$dSupplier  = mysqli_fetch_assoc($qSupplier);
$dTransaksi = mysqli_fetch_assoc($qTransaksi);
$dPelanggan = mysqli_fetch_assoc($qPelanggan);
?>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Produk</h5>
                <h2><?= $dProduk['total']; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Supplier</h5>
                <h2><?= $dSupplier['total']; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Pelanggan</h5>
                <h2><?= $dPelanggan['total']; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5>Total Transaksi</h5>
                <h2><?= $dTransaksi['total']; ?></h2>
            </div>
        </div>
    </div>
</div>

<?php } ?>

</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
