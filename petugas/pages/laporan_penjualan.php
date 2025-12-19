<?php
include "../koneksi.php";

$t1 = isset($_GET['t1']) ? $_GET['t1'] : '';
$t2 = isset($_GET['t2']) ? $_GET['t2'] : '';
$pelanggan = isset($_GET['pelanggan']) ? $_GET['pelanggan'] : '';

$sql = "
SELECT 
    penjualan.PenjualanID,
    penjualan.TanggalPenjualan,
    penjualan.TotalHarga,
    pelanggan.NamaPelanggan,
    petugas.NamaPetugas,
    GROUP_CONCAT(
        CONCAT(produk.NamaProduk, ' (', detailpenjualan.JumlahProduk, ')')
        SEPARATOR ', '
    ) AS ProdukList
FROM penjualan
JOIN detailpenjualan ON penjualan.PenjualanID = detailpenjualan.PenjualanID
JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID
JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID
JOIN petugas ON penjualan.PetugasID = petugas.PetugasID
WHERE 1=1
";

if ($t1 != "" && $t2 != "") {
    $sql .= " AND DATE(penjualan.TanggalPenjualan) BETWEEN '$t1' AND '$t2' ";
}

if ($pelanggan != "") {
    $sql .= " AND pelanggan.NamaPelanggan LIKE '%$pelanggan%' ";
}
$sql .= "
GROUP BY penjualan.PenjualanID
ORDER BY penjualan.PenjualanID DESC
";

$q = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">Laporan Penjualan</h2>
        <a href="../admin/laporan/laporan_penjualan_pdf.php?t1=<?= $t1 ?>&t2=<?= $t2 ?>" 
           target="_blank" class="btn btn-primary">
           📄 Print PDF
        </a>
    </div>

    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="page" value="laporan_penjualan">
        <div class="col-auto">
            <label for="t1" class="form-label">Dari</label>
            <input type="date" name="t1" id="t1" class="form-control" value="<?= $t1 ?>">
        </div>
        <div class="col-auto">
            <label for="t2" class="form-label">Sampai</label>
            <input type="date" name="t2" id="t2" class="form-control" value="<?= $t2 ?>">
        </div>
        <div class="col-auto">
            <label for="pelanggan" class="form-label">Pelanggan</label>
            <input type="text" name="pelanggan" id="pelanggan" class="form-control" value="<?= $pelanggan ?>">
        </div>
        <div class="col-auto align-self-end">
            <button type="submit" class="btn btn-success">Filter</button>
            <a href="index.php?page=laporan_penjualan" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Pelanggan</th>
                <th>Petugas</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $total_semua = 0;
        while ($d = mysqli_fetch_assoc($q)) {
            $total_semua += $d['TotalHarga'];
            ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $d['TanggalPenjualan'] ?></td>
                <td><?= $d['ProdukList'] ?></td>
                <td><?= $d['NamaPelanggan'] ?></td>
                <td><?= $d['NamaPetugas'] ?></td>
                <td>Rp <?= number_format($d['TotalHarga'], 0, ',', '.') ?></td>

                <!-- Tombol Print Struk Sesuai ID -->
                <td>
                    <a href="transaksi/struk.php?id=<?= $d['PenjualanID'] ?>" 
                       target="_blank" 
                       class="btn btn-sm btn-primary">
                        🧾 Print
                    </a>
                </td>
            </tr>
            <?php
            $no++;
        }
        ?>
        </tbody>
    </table>
</div>

    <div class="alert alert-info mt-3 w-auto">
        <strong>Total Seluruh Penjualan:</strong> Rp <?= number_format($total_semua, 0, ',', '.') ?>
    </div>

</div>
<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
