<?php
include "../koneksi.php";
$nama = isset($_POST['nama']) ? $koneksi->real_escape_string($_POST['nama']) : '';

$query = "SELECT * FROM petugas WHERE 1=1";

if ($nama != '') {
    $query .= " AND NamaPetugas LIKE '%$nama%'";
}

$query .= " ORDER BY PetugasID ASC";

$q = mysqli_query($koneksi, $query);
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Pendataan Petugas</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddPetugas">
        + Tambah Petugas
    </button>
</div>

<form method="post" class="mb-3">
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"
           class="form-control" placeholder="Cari petugas...">
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Petugas</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Level</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($q)) : ?>
                <tr>
                    <td><?= $row['PetugasID']; ?></td>
                    <td><?= $row['NamaPetugas']; ?></td>
                    <td><?= $row['Username']; ?></td>
                    <td><?= $row['Password']; ?></td>
                    <td><?= $row['Level']; ?></td>
                    <td>
                        <?php if ($row['PetugasID'] != $_SESSION['PetugasID']) : ?>
                        
                        <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPetugas"
                            data-id="<?= $row['PetugasID']; ?>"
                            data-nama="<?= $row['NamaPetugas']; ?>"
                            data-username="<?= $row['Username']; ?>"
                            data-password="<?= $row['Password']; ?>">
                            Edit
                        </button>

                        <a href="petugas/petugas_hapus.php?id=<?= $row['PetugasID']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus petugas ini?')">
                           Hapus
                        </a>

                        <?php else: ?>
                            <span class="text-muted small">Tidak dapat aksi</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAddPetugas" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Petugas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="petugas/petugas_tambah.php" method="POST">
        <div class="modal-body">
            <label class="form-label">Nama Petugas</label>
            <input type="text" name="nama" class="form-control" required>

            <label class="form-label mt-2">Username</label>
            <input type="text" name="username" class="form-control" required>

            <label class="form-label mt-2">Password</label>
            <input type="password" name="password" class="form-control" required>

            <label class="form-label mt-2">Level</label>
            <select name="level" class="form-select">
                <option value="Admin">Admin</option>
                <option value="Kasir">Kasir</option>
            </select>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditPetugas" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Petugas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form action="petugas/petugas_update.php" method="POST">
        <div class="modal-body">

            <input type="hidden" name="id" id="edit_id">

            <label class="form-label">Nama Petugas</label>
            <input type="text" name="nama" id="edit_nama" class="form-control" required>

            <label class="form-label mt-2">Username</label>
            <input type="text" name="username" id="edit_username" class="form-control" required>

            <label class="form-label mt-2">Password</label>
            <input type="text" name="password" id="edit_password" class="form-control" required>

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
var modalEdit = document.getElementById('modalEditPetugas')
modalEdit.addEventListener('show.bs.modal', function (e) {
    let button = e.relatedTarget

    document.getElementById('edit_id').value       = button.getAttribute('data-id')
    document.getElementById('edit_nama').value     = button.getAttribute('data-nama')
    document.getElementById('edit_username').value = button.getAttribute('data-username')
    document.getElementById('edit_password').value = button.getAttribute('data-password')
})
</script>
