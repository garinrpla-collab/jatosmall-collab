<?php
include "../../koneksi.php";

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM produk WHERE ProdukID='$id'");
echo json_encode(mysqli_fetch_assoc($q));
?>
