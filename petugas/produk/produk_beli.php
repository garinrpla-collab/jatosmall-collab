<?php
session_start();
include "../../koneksi.php";

$produk = $_POST['produk_id'];
$jumlah = $_POST['jumlah'];
$supplier = $_POST['supplier_id'];
$harga_beli = $_POST['harga_beli'];
$petugas = $_SESSION['PetugasID'];

$subtotal = $harga_beli * $jumlah;
$harga_jual = $harga_beli * 1.1;

mysqli_query($koneksi, 
    "INSERT INTO pembelian (TanggalPembelian, TotalHarga, SupplierID, PetugasID)
     VALUES (NOW(), '$subtotal', '$supplier', '$petugas')");

$pembelianID = mysqli_insert_id($koneksi);

mysqli_query($koneksi,
    "INSERT INTO detailpembelian (PembelianID, ProdukID, JumlahProduk, HargaBeli, Subtotal)
     VALUES ('$pembelianID', '$produk', '$jumlah', '$harga_beli', '$subtotal')");

mysqli_query($koneksi,
    "UPDATE produk SET 
        Stok = Stok + $jumlah,
        Harga_beli = '$harga_beli',
        Harga = '$harga_jual'
     WHERE ProdukID='$produk'");

echo "OK";
?>
