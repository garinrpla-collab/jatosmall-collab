<?php
include "../../koneksi.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];

$cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE Username = '$username'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>
            alert('Username sudah digunakan.');
            history.back();
          </script>";
    exit;
}

mysqli_query($koneksi, "INSERT INTO petugas (NamaPetugas, Username, Password, Level)
VALUES ('$nama', '$username', '$password', '$level')");

echo "<script>
            alert('Berhasil menambahkan petugas baru.');
            window.location='../index.php?page=petugas';
          </script>";
?>
