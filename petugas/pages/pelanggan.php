<?php
include "../koneksi.php";

$sql = "SELECT * FROM pelanggan ORDER BY PelangganID ASC";
$q = mysqli_query($koneksi, $sql);
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Pelanggan</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddPelanggan">
        + Tambah Pelanggan
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['NamaPelanggan']); ?></td>
                    <td><?= htmlspecialchars($d['Alamat']); ?></td>
                    <td><?= htmlspecialchars($d['NomorTelepon']); ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPelanggan"
                            data-id="<?= $d['PelangganID']; ?>"
                            data-nama="<?= htmlspecialchars($d['NamaPelanggan']); ?>"
                            data-alamat="<?= htmlspecialchars($d['Alamat']); ?>"
                            data-telepon="<?= htmlspecialchars($d['NomorTelepon']); ?>">
                            Edit
                        </button>

                        <a href="pelanggan/pelanggan_hapus.php?id=<?= $d['PelangganID']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin hapus pelanggan ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAddPelanggan" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="pelanggan/pelanggan_tambah.php" method="POST">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Pelanggan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama" class="form-control" required>

            <label class="form-label mt-2">Alamat</label>
            <input type="text" name="alamat" class="form-control" required>

            <label class="form-label mt-2">Nomor Telepon</label>
            <input type="number" name="telepon" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditPelanggan" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="pelanggan/pelanggan_update.php" method="POST">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Pelanggan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="edit_pelanggan_id">

            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama" id="edit_pelanggan_nama" class="form-control" required>

            <label class="form-label mt-2">Alamat</label>
            <input type="text" name="alamat" id="edit_pelanggan_alamat" class="form-control" required>

            <label class="form-label mt-2">Nomor Telepon</label>
            <input type="number" name="telepon" id="edit_pelanggan_telepon" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-warning">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
var modalEdit = document.getElementById('modalEditPelanggan');
modalEdit.addEventListener('show.bs.modal', function (e) {
    var button = e.relatedTarget;
    document.getElementById('edit_pelanggan_id').value = button.getAttribute('data-id');
    document.getElementById('edit_pelanggan_nama').value = button.getAttribute('data-nama');
    document.getElementById('edit_pelanggan_alamat').value = button.getAttribute('data-alamat');
    document.getElementById('edit_pelanggan_telepon').value = button.getAttribute('data-telepon');
});
</script>
