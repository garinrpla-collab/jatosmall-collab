<?php
include "../../koneksi.php";

$nama   = $_POST['nama'];

// Ambil binary image
$gambar = $_FILES['gambar']['tmp_name'];
$gambarData = addslashes(file_get_contents($gambar));

// Simpan ke database
$sql = "
    INSERT INTO produk (NamaProduk, Harga, Harga_beli, Stok, Gambar)
    VALUES ('$nama', 0, 0, 0, '$gambarData')
";

mysqli_query($koneksi, $sql);

header("Location: ../index.php?page=produk");
exit();
?>
