<?php
require_once '../../vendor/autoload.php';
include "../../koneksi.php";

use Dompdf\Dompdf;

$t1 = isset($_GET['t1']) ? $_GET['t1'] : date('Y-m-01');
$t2 = isset($_GET['t2']) ? $_GET['t2'] : date('Y-m-d');

$sql = "
SELECT 
    pembelian.PembelianID,
    pembelian.TanggalPembelian,
    pembelian.TotalHarga,
    supplier.NamaSupplier,
    petugas.NamaPetugas,
    produk.NamaProduk,
    detailpembelian.JumlahProduk,
    detailpembelian.HargaBeli,
    detailpembelian.Subtotal
FROM pembelian
JOIN detailpembelian ON pembelian.PembelianID = detailpembelian.PembelianID
JOIN produk ON detailpembelian.ProdukID = produk.ProdukID
JOIN supplier ON pembelian.SupplierID = supplier.SupplierID
JOIN petugas ON pembelian.PetugasID = petugas.PetugasID
WHERE pembelian.TanggalPembelian BETWEEN '$t1' AND '$t2'
ORDER BY pembelian.PembelianID DESC, produk.NamaProduk ASC
";

$q = mysqli_query($koneksi, $sql);

ob_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian Detail</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2, h4 { text-align: center; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        .total-box { margin-top: 10px; font-weight: bold; padding: 5px; background: #eee; width: fit-content; }
    </style>
</head>
<body>
<div>
    <h2>Laporan Pembelian Detail</h2>
    <h4>Periode: <?= $t1 ?> s/d <?= $t2 ?></h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pembelian</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Subtotal</th>
                <th>Supplier</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $total_semua = 0;
        while ($d = mysqli_fetch_assoc($q)) {
            $total_semua += $d['Subtotal'];
            echo "<tr>
                <td>{$no}</td>
                <td>{$d['PembelianID']}</td>
                <td>{$d['TanggalPembelian']}</td>
                <td>{$d['NamaProduk']}</td>
                <td>{$d['JumlahProduk']}</td>
                <td>Rp " . number_format($d['HargaBeli'], 0, ',', '.') . "</td>
                <td>Rp " . number_format($d['Subtotal'], 0, ',', '.') . "</td>
                <td>{$d['NamaSupplier']}</td>
                <td>{$d['NamaPetugas']}</td>
            </tr>";
            $no++;
        }
        ?>
        </tbody>
    </table>

    <div class="total-box">
        Total Keseluruhan: Rp <?= number_format($total_semua, 0, ',', '.') ?>
    </div>
</div>
</body>
</html>

<?php
$html = ob_get_clean();

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'potrait');
$dompdf->render();
$dompdf->stream("laporan_pembelian_detail.pdf", ["Attachment" => false]);
?>
