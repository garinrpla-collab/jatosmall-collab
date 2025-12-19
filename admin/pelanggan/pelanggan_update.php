<?php
include "../../koneksi.php";

$id       = $_POST['id'];
$nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telepon  = mysqli_real_escape_string($koneksi, $_POST['telepon']);

$cek = mysqli_query($koneksi, "
    SELECT * FROM pelanggan 
    WHERE NomorTelepon = '$telepon' AND PelangganID != '$id'
");

if(mysqli_num_rows($cek) > 0){
    header("Location: ../index.php?page=pelanggan");
    exit;
}

$update = mysqli_query($koneksi, "
    UPDATE pelanggan SET 
        NamaPelanggan = '$nama',
        Alamat       = '$alamat',
        NomorTelepon = '$telepon'
    WHERE PelangganID = '$id'
");

if($update){
    header("Location: ../index.php?page=pelanggan");
} else {
    header("Location: ../index.php?page=pelanggan");
}
