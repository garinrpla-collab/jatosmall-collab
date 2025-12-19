<?php
include "../../koneksi.php";

$id         = $_POST['id'];
$nama       = $_POST['nama'];
$stok       = $_POST['stok'];
$harga      = $_POST['harga'];

mysqli_query($koneksi, "UPDATE produk SET 
                        NamaProduk='$nama',
                        Stok='$stok',
                        Harga='$harga'
                        WHERE ProdukID='$id'");

header("Location: ../index.php?page=produk");
?>

