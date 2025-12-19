<?php
include "../../koneksi.php";

if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID pelanggan tidak ditemukan.');
            window.location='../index.php?page=pelanggan';
          </script>";
    exit;
}

$id = intval($_GET['id']);

$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan WHERE PelangganID = $id");
$data = mysqli_fetch_assoc($cek);

if ($data['total'] > 0) {
    echo "<script>
            alert('Pelanggan tidak dapat dihapus karena sudah memiliki transaksi.');
            window.location='../index.php?page=pelanggan';
          </script>";
    exit;
}

$sql = "DELETE FROM pelanggan WHERE PelangganID = $id";
if (mysqli_query($koneksi, $sql)) {
    echo "<script>
            alert('Pelanggan berhasil dihapus.');
            window.location='../index.php?page=pelanggan';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus pelanggan: " . mysqli_error($koneksi) . "');
            window.location='../index.php?page=pelanggan';
          </script>";
}
