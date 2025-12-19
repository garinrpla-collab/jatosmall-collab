<?php
include "../../koneksi.php";

$id      = $_POST['id'];
$nama    = $_POST['nama'];
$alamat  = $_POST['alamat'];
$telepon = $_POST['telepon'];
 
$cek = mysqli_query($koneksi, 
    "SELECT SupplierID FROM supplier 
     WHERE NomorTelepon = '$telepon' AND SupplierID != '$id'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
            alert('Nomor sudah digunakan.');
            history.back();
          </script>";
    exit;
}
 
mysqli_query($koneksi,
    "UPDATE supplier SET 
        NamaSupplier='$nama', 
        Alamat='$alamat', 
        NomorTelepon='$telepon'
     WHERE SupplierID='$id'");

echo "<script>
            alert('Berhasil memperbarui data supplier.');
            window.location='../index.php?page=supplier';
          </script>";
?>
