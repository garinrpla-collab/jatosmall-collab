<?php
include "../../koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM petugas WHERE PetugasID='$id'");

header("Location: ../index.php?page=petugas");
?>
