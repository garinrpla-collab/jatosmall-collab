<?php
include "../koneksi.php";
$nama = isset($_POST['nama']) ? $koneksi->real_escape_string($_POST['nama']) : '';

$query = "SELECT ProdukID, NamaProduk, Harga, Stok, status FROM produk WHERE 1=1";
if($nama != ''){
    $query .= " AND NamaProduk LIKE '%$nama%'";
}
$query .= " ORDER BY ProdukID ASC";
$q = mysqli_query($koneksi, $query);
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Produk</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddProduk">
        + Tambah Produk
    </button>
</div>

<form method="post" class="mb-3">
    <input type="text" name="nama" placeholder="Cari produk..." 
           value="<?= htmlspecialchars($nama) ?>" class="form-control">
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $p['ProdukID']; ?></td>
                    <td><?= $p['NamaProduk']; ?></td>
                    <td>Rp <?= number_format($p['Harga'],0,',','.'); ?></td>
                    <td><?= $p['Stok']; ?></td>
                    
                    <td><?= $p['status']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditProduk"
                            data-id="<?= $p['ProdukID']; ?>"
                            data-nama="<?= htmlspecialchars($p['NamaProduk']); ?>"
                            data-harga="<?= $p['Harga']; ?>"
                            data-stok="<?= $p['Stok']; ?>">
                            Edit
                        </button>
                        <a href="produk/produk_hapus.php?id=<?= $p['ProdukID']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus produk ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAddProduk" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="produk/produk_tambah.php" method="POST">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditProduk" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="produk/produk_update.php" method="POST">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">

            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" id="edit_nama" class="form-control" required>

            <label class="form-label mt-2">Harga</label>
            <input type="number" name="harga" id="edit_harga" class="form-control" required>

            <label class="form-label mt-2">Stok</label>
            <input type="number" name="stok" id="edit_stok" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-warning">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
var modalEdit = document.getElementById('modalEditProduk');
modalEdit.addEventListener('show.bs.modal', function(e){
    let button = e.relatedTarget;
    document.getElementById('edit_id').value     = button.getAttribute('data-id');
    document.getElementById('edit_nama').value   = button.getAttribute('data-nama');
    document.getElementById('edit_harga').value  = button.getAttribute('data-harga');
    document.getElementById('edit_stok').value   = button.getAttribute('data-stok');
});
</script>
