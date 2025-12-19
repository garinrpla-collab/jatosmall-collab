<?php
include "../../koneksi.php";
$nama = $_POST['nama'];
mysqli_query($koneksi, "INSERT INTO produk (NamaProduk, Harga, Harga_beli, Stok)
                        VALUES ('$nama', 0, 0, 0)");

header("Location: ../index.php?page=produk");
?>

