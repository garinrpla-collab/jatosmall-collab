<?php
include "../../koneksi.php";

$id       = $_POST['id'];
$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query($koneksi, "SELECT PetugasID FROM petugas WHERE Username = '$username' AND PetugasID != '$id'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
            alert('Username sudah digunakan.');
            history.back();
          </script>";
    exit;
}

mysqli_query($koneksi, "UPDATE petugas SET 
    NamaPetugas = '$nama',
    Username    = '$username',
    Password    = '$password'
    WHERE PetugasID = '$id'
");
echo "<script>
            alert('Berhasil memperbarui data petugas.');
            window.location='../index.php?page=petugas';
          </script>";
exit;
