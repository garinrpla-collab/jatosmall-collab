<?php
include "../koneksi.php";

$t1 = isset($_GET['t1']) ? $_GET['t1'] : '';
$t2 = isset($_GET['t2']) ? $_GET['t2'] : '';

$sql = "
SELECT 
    pembelian.PembelianID,
    pembelian.TanggalPembelian,
    pembelian.TotalHarga,
    supplier.NamaSupplier,
    petugas.NamaPetugas,
    GROUP_CONCAT(CONCAT(produk.NamaProduk, ' (', detailpembelian.JumlahProduk, ')') SEPARATOR ', ') AS ProdukList
FROM pembelian
JOIN detailpembelian ON pembelian.PembelianID = detailpembelian.PembelianID
JOIN produk ON detailpembelian.ProdukID = produk.ProdukID
JOIN supplier ON pembelian.SupplierID = supplier.SupplierID
JOIN petugas ON pembelian.PetugasID = petugas.PetugasID
WHERE 1=1
";

if ($t1 != "" && $t2 != "") {
    $sql .= " AND DATE(pembelian.TanggalPembelian) BETWEEN '$t1' AND '$t2' ";
}

$sql .= "
GROUP BY pembelian.PembelianID
ORDER BY pembelian.PembelianID DESC
";

$q = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Laporan Pembelian</h1>
        <a href="../admin/laporan/laporan_pembelian_pdf.php?t1=<?= $t1 ?>&t2=<?= $t2 ?>" 
           target="_blank" class="btn btn-primary">
            📄 Print PDF
        </a>
    </div>
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="page" value="laporan_pembelian">

        <div class="col-auto">
            <label>Dari:</label>
            <input type="date" name="t1" value="<?= $t1 ?>" class="form-control">
        </div>
        <div class="col-auto">
            <label>Sampai:</label>
            <input type="date" name="t2" value="<?= $t2 ?>" class="form-control">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button type="submit" class="btn btn-success me-2">Filter</button>
            <a href="index.php?page=laporan_pembelian" class="btn btn-secondary">Reset</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Produk Dibeli</th>
                    <th>Supplier</th>
                    <th>Petugas</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $total_semua = 0;
            while ($d = mysqli_fetch_assoc($q)) {
                $total_semua += $d['TotalHarga'];
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$d['TanggalPembelian']}</td>
                        <td>{$d['ProdukList']}</td>
                        <td>{$d['NamaSupplier']}</td>
                        <td>{$d['NamaPetugas']}</td>
                        <td>Rp " . number_format($d['TotalHarga'], 0, ',', '.') . "</td>
                      </tr>";
                $no++;
            }
            ?>
            </tbody>
        </table>
    </div>
    <div class="alert alert-info fw-bold w-auto mt-3">
        Total Seluruh Pembelian: Rp <?= number_format($total_semua, 0, ',', '.') ?>
    </div>
</div>
<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
