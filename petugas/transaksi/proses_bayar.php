<?php
session_start();
include "../../koneksi.php";

// --- CEK KERANJANG ---
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    echo "KERANJANG_KOSONG";
    exit;
}

// --- CEK PETUGAS LOGIN ---
if (!isset($_SESSION['PetugasID']) || empty($_SESSION['PetugasID'])) {
    echo "PETUGAS_TIDAK_LOGIN";
    exit;
}

$pelangganID = isset($_POST['pelangganID']) ? intval($_POST['pelangganID']) : 0;
$total       = isset($_POST['total']) ? intval($_POST['total']) : 0;
$petugasID   = intval($_SESSION['PetugasID']);

// Validasi minimal
if ($pelangganID <= 0) {
    echo "PELANGGAN_TIDAK_VALID";
    exit;
}
if ($total <= 0) {
    echo "TOTAL_TIDAK_VALID";
    exit;
}

// 1. INSERT PENJUALAN
$query = "INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID, PetugasID)
          VALUES (NOW(), '$total', '$pelangganID', '$petugasID')";

if (!mysqli_query($koneksi, $query)) {
    echo "ERROR_PENJUALAN: " . mysqli_error($koneksi);
    exit;
}

$penjualanID = mysqli_insert_id($koneksi);

// 2. INSERT DETAIL PENJUALAN & UPDATE STOK PRODUK
foreach ($_SESSION['keranjang'] as $produkID => $item) {

    $produkID = intval($produkID);
    $jumlah   = intval($item['qty']);
    $harga    = intval($item['harga']);
    $subtotal = $harga * $jumlah;

    // Insert detail penjualan
    $qDetail = "INSERT INTO detailpenjualan 
        (PenjualanID, ProdukID, JumlahProduk, Subtotal)
        VALUES ('$penjualanID', '$produkID', '$jumlah', '$subtotal')";

    if (!mysqli_query($koneksi, $qDetail)) {
        echo "ERROR_DETAIL: " . mysqli_error($koneksi);
        exit;
    }

    // Update stok produk
    $qStok = "UPDATE produk SET Stok = Stok - $jumlah WHERE ProdukID = $produkID";
    if (!mysqli_query($koneksi, $qStok)) {
        echo "ERROR_STOK: " . mysqli_error($koneksi);
        exit;
    }
}

// 3. HAPUS KERANJANG
unset($_SESSION['keranjang']);

// 4. RETURN ID PENJUALAN UNTUK STRUK
echo $penjualanID;
?>
