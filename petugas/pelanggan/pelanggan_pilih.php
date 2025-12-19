<?php
include "../../koneksi.php";

$q = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY PelangganID ASC");

$data = "";
while($p = mysqli_fetch_assoc($q)){
    $data .= "
    <tr onclick='pilihPelanggan(\"{$p['PelangganID']}\", \"{$p['NamaPelanggan']}\")' style='cursor:pointer;'>
        <td>{$p['PelangganID']}</td>
        <td>{$p['NamaPelanggan']}</td>
        <td>{$p['Alamat']}</td>
        <td>{$p['NomorTelepon']}</td>
    </tr>
    ";
}

echo $data;
?>
