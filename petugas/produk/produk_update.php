<?php
include "../../koneksi.php";

$id   = $_POST['id'];
$nama = $_POST['nama'];
$stok = $_POST['stok'];

// Cek apakah ada gambar yang diupload
if (!empty($_FILES['gambar']['tmp_name'])) {

    $gambar = addslashes(file_get_contents($_FILES['gambar']['tmp_name']));

    $sql = "
        UPDATE produk SET 
            NamaProduk='$nama',
            Stok='$stok',
            Gambar='$gambar'
        WHERE ProdukID='$id'
    ";

} else {

    // Update tanpa gambar
    $sql = "
        UPDATE produk SET 
            NamaProduk='$nama',
            Stok='$stok'
        WHERE ProdukID='$id'
    ";
}

mysqli_query($koneksi, $sql);

header("Location: ../index.php?page=produk");
exit();
?>
