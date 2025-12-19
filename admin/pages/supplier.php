<?php
include "../koneksi.php";
$nama = isset($_POST['nama']) ? $koneksi->real_escape_string($_POST['nama']) : '';

$query = "SELECT * FROM supplier WHERE 1=1";
if($nama != ''){
    $query .= " AND NomorTelepon LIKE '%$nama%'";
}
$query .= " ORDER BY SupplierID ASC";
$q = mysqli_query($koneksi, $query);
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Supplier</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddSupplier">
        + Tambah Supplier
    </button>
</div>

<form method="post" class="mb-3">
    <input type="text" name="nama" placeholder="Cari supplier (Nomor Telepon)" 
           value="<?= htmlspecialchars($nama) ?>" class="form-control">
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($s = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $s['SupplierID']; ?></td>
                    <td><?= $s['NamaSupplier']; ?></td>
                    <td><?= $s['Alamat']; ?></td>
                    <td><?= $s['NomorTelepon']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditSupplier"
                            data-id="<?= $s['SupplierID']; ?>"
                            data-nama="<?= htmlspecialchars($s['NamaSupplier']); ?>"
                            data-alamat="<?= htmlspecialchars($s['Alamat']); ?>"
                            data-telepon="<?= htmlspecialchars($s['NomorTelepon']); ?>">
                            Edit
                        </button>

                        <a href="supplier/supplier_hapus.php?id=<?= $s['SupplierID']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Hapus supplier ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAddSupplier" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="supplier/supplier_tambah.php" method="POST">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Supplier</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <label class="form-label">Nama Supplier</label>
            <input type="text" name="nama" class="form-control" required>

            <label class="form-label mt-2">Alamat</label>
            <input type="text" name="alamat" class="form-control" required>

            <label class="form-label mt-2">Nomor Telepon</label>
            <input type="number" name="telepon" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditSupplier" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="supplier/supplier_update.php" method="POST">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Supplier</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_supplier_id">

            <label class="form-label">Nama Supplier</label>
            <input type="text" name="nama" id="edit_supplier_nama" class="form-control" required>

            <label class="form-label mt-2">Alamat</label>
            <input type="text" name="alamat" id="edit_supplier_alamat" class="form-control" required>

            <label class="form-label mt-2">Nomor Telepon</label>
            <input type="number" name="telepon" id="edit_supplier_telepon" class="form-control" required>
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
var modalEdit = document.getElementById('modalEditSupplier');
modalEdit.addEventListener('show.bs.modal', function(e){
    let button = e.relatedTarget;
    document.getElementById('edit_supplier_id').value   = button.getAttribute('data-id');
    document.getElementById('edit_supplier_nama').value = button.getAttribute('data-nama');
    document.getElementById('edit_supplier_alamat').value = button.getAttribute('data-alamat');
    document.getElementById('edit_supplier_telepon').value = button.getAttribute('data-telepon');
});
</script>
