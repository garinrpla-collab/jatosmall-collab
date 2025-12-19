<?php
session_start();
include "../../koneksi.php";

$nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);

$qCek = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE NomorTelepon = '$telepon'");
if(mysqli_num_rows($qCek) > 0){
    echo "<script>
            alert('Nomor telepon sudah terdaftar!');
            history.back();
          </script>";
    exit;
}

$qInsert = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) 
            VALUES ('$nama', '$alamat', '$telepon')";

if(mysqli_query($koneksi, $qInsert)){
    echo "<script>
            alert('Data berhasil ditambahkan!');
            history.back();
          </script>";
    exit;
} else {
    echo "<script>
            alert('Gagal menambahkan data!');
            history.back();
          </script>";
    exit;
}
?>
