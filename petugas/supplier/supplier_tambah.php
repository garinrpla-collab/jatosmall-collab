<?php
include "../../koneksi.php";

$nama    = $_POST['nama'];
$alamat  = $_POST['alamat'];
$telepon = $_POST['telepon'];

$cek = mysqli_query($koneksi, 
    "SELECT NomorTelepon FROM supplier WHERE NomorTelepon = '$telepon'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
            alert('Nomor sudah digunakan.');
            history.back();
          </script>";
    exit;
}

mysqli_query($koneksi,
    "INSERT INTO supplier (NamaSupplier, Alamat, NomorTelepon)
     VALUES ('$nama', '$alamat', '$telepon')");

echo "<script>
            alert('Berhasil menambahkan supplier baru.');
            window.location='../index.php?page=supplier';
          </script>";
?>
