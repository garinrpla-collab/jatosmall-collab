<?php
require_once '../../vendor/autoload.php';
include "../../koneksi.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$t1 = isset($_GET['t1']) ? $_GET['t1'] : '';
$t2 = isset($_GET['t2']) ? $_GET['t2'] : '';

$sql = "
SELECT 
    penjualan.PenjualanID,
    penjualan.TanggalPenjualan,
    penjualan.TotalHarga,
    pelanggan.NamaPelanggan,
    petugas.NamaPetugas,
    produk.NamaProduk,
    detailpenjualan.JumlahProduk,
    detailpenjualan.Subtotal
FROM penjualan
JOIN detailpenjualan ON penjualan.PenjualanID = detailpenjualan.PenjualanID
JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID
JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID
JOIN petugas ON penjualan.PetugasID = petugas.PetugasID
WHERE 1=1
";

if ($t1 && $t2) {
    $sql .= " AND DATE(penjualan.TanggalPenjualan) BETWEEN '$t1' AND '$t2' ";
}

$sql .= " ORDER BY penjualan.PenjualanID DESC, produk.NamaProduk ASC ";

$q = mysqli_query($koneksi, $sql);

$html = "
<h2 style='text-align:center;'>LAPORAN PENJUALAN DETAIL</h2>
<p style='font-size:12px; text-align:center;'>";
$html .= ($t1 && $t2) ? "Periode: <b>$t1</b> sampai <b>$t2</b>" : "Semua data penjualan";
$html .= "</p>

<table border='1' cellspacing='0' cellpadding='5' width='100%' style='border-collapse:collapse; font-size:12px;'>
<thead style='background:#f2f2f2;'>
<tr>
    <th>No</th>
    <th>ID Penjualan</th>
    <th>Tanggal</th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
    <th>Pelanggan</th>
    <th>Petugas</th>
</tr>
</thead>
<tbody>
";

$no = 1;
$total_semua = 0;

while ($d = mysqli_fetch_assoc($q)) {
    $total_semua += $d['Subtotal'];
    $html .= "
    <tr>
        <td>{$no}</td>
        <td>{$d['PenjualanID']}</td>
        <td>{$d['TanggalPenjualan']}</td>
        <td>{$d['NamaProduk']}</td>
        <td>{$d['JumlahProduk']}</td>
        <td>Rp " . number_format($d['Subtotal'],0,',','.') . "</td>
        <td>{$d['NamaPelanggan']}</td>
        <td>{$d['NamaPetugas']}</td>
    </tr>";
    $no++;
}

$html .= "
</tbody>
</table>

<h3 style='margin-top:10px;'>Total Keseluruhan: Rp " . number_format($total_semua,0,',','.') . "</h3>
";

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Laporan_Penjualan_Detail.pdf", ["Attachment" => false]);
exit();
?>
