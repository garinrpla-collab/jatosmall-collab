<?php
require '../../vendor/autoload.php';
include "../../koneksi.php";

use Dompdf\Dompdf;

if (!isset($_GET['id'])) exit("ID tidak ditemukan!");

$id = intval($_GET['id']);

$sale = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT p.*, pelanggan.NamaPelanggan, petugas.NamaPetugas
    FROM penjualan p
    JOIN pelanggan ON p.PelangganID = pelanggan.PelangganID
    JOIN petugas ON p.PetugasID = petugas.PetugasID
    WHERE p.PenjualanID = $id
"));

$detail = mysqli_query($koneksi, "
    SELECT d.*, produk.NamaProduk
    FROM detailpenjualan d
    JOIN produk ON d.ProdukID = produk.ProdukID
    WHERE d.PenjualanID = $id
");

$html = '
<style>
body{ font-family: Consolas, monospace; font-size:12px; }
h2{text-align:center;margin:0;}
.line{border-top:1px dashed #000;margin:5px 0;}
.right{text-align:right;}
.small{font-size:10px;}
table{width:100%;}
</style>

<h2>KASIR</h2>
<div>
   
</div>
<div class="small">
Tanggal: '.$sale['TanggalPenjualan'].'<br>
Kasir: '.$sale['NamaPetugas'].'<br>
Pelanggan: '.$sale['NamaPelanggan'].'
</div>

<div class="line"></div>

<table>';

while($d = mysqli_fetch_assoc($detail)){
    $harga_satuan = number_format($d['Subtotal'] / $d['JumlahProduk'], 0, ',', '.');
    $subtotal     = number_format($d['Subtotal'],0,',','.');
    $html .= '
    <tr>
        <td>'.$d['NamaProduk'].'<br><span class="small">'.$d['JumlahProduk'].' x '.$harga_satuan.'</span></td>
        <td class="right">Rp '.$subtotal.'</td>
    </tr>';
}

$html .= '
</table>

<div class="line"></div>

<table>
<tr>
    <td><b>Total</b></td>
    <td class="right"><b>Rp '.number_format($sale['TotalHarga'],0,',','.').'</b></td>
</tr>
</table>

<div class="line"></div>

<center class="small">
Terima Kasih<br>
Barang yang sudah dibeli tidak dapat dikembalikan
</center>
';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper(array(0, 0, 226.77, 566.93));
$dompdf->render();
$dompdf->stream("struk_penjualan_$id.pdf", ["Attachment" => false]);

exit;
