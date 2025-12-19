<?php
$koneksi = mysqli_connect("localhost", "root", "", "dbukkkasir");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
