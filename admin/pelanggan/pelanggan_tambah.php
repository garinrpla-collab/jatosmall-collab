<?php
session_start();
include "../../koneksi.php";

$nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);

$qCek = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE NomorTelepon = '$telepon'");
if(mysqli_num_rows($qCek) > 0){
    header("Location: ../index.php?page=pelanggan");
    exit;
}

$qInsert = "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) 
            VALUES ('$nama', '$alamat', '$telepon')";

if(mysqli_query($koneksi, $qInsert)){
    header("Location: ../index.php?page=pelanggan");
} else {
    header("Location: ../index.php?page=pelanggan");
}
