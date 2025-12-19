<?php
include "../koneksi.php";

$nama   = isset($_POST['nama']) ? $koneksi->real_escape_string($_POST['nama']) : '';
$status = isset($_POST['status']) ? $koneksi->real_escape_string($_POST['status']) : '';

$query = "SELECT ProdukID, NamaProduk, Harga, Stok, Harga_beli, Status FROM produk WHERE 1=1";

if ($nama != '') {
    $query .= " AND NamaProduk LIKE '%$nama%'";
}

if ($status != '') {
    $query .= " AND Status = '$status'";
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

<form method="post" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="nama" placeholder="Cari produk..."
               value="<?= htmlspecialchars($nama) ?>"
               class="form-control">
    </div>

    <div class="col-md-4">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="aktif"     <?= ($status == 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif"  <?= ($status == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-secondary w-100">Cari</button>
    </div>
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
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $p['ProdukID']; ?></td>
                    <td><?= $p['NamaProduk']; ?></td>
                    <td>Rp <?= number_format($p['Harga'], 0, ',', '.'); ?></td>
                    <td><?= $p['Stok']; ?></td>

                    <td>
                        <?php if ($p['Status'] == 'aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditProduk"
                            data-id="<?= $p['ProdukID']; ?>"
                            data-nama="<?= htmlspecialchars($p['NamaProduk']); ?>"
                            data-stok="<?= $p['Stok']; ?>">
                            Edit
                        </button>

                        <button class="btn btn-success btn-sm"
                            onclick="beliProduk('<?= $p['ProdukID']; ?>')">
                            Beli
                        </button>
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
      <form id="formAddProduk">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" class="form-control" required>
            <label class="form-label mt-2">Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" accept="image/*" required>


        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" onclick="saveProduk()">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditProduk" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditProduk" enctype="multipart/form-data">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <input type="hidden" name="id" id="edit_id">

            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama" id="edit_nama" class="form-control" required>

            <label class="form-label mt-2">Stok</label>
            <input type="number" name="stok" id="edit_stok" class="form-control" required>

            <label class="form-label mt-2">Gambar Produk</label>
            <input type="file" name="gambar" id="edit_gambar" class="form-control" accept="image/*">

            <img id="preview_gambar_edit" class="img-fluid rounded mt-2" style="max-height:150px;">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-warning" onclick="updateProduk()">Update</button>
        </div>

      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalBeli" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formBeliProduk">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Beli Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <input type="hidden" name="produk_id" id="beli_id">

            <label class="form-label">Nama Produk</label>
            <input type="text" id="beli_nama" class="form-control" disabled>

            <label class="form-label mt-2">Harga Beli</label>
            <input type="number" name="harga_beli" id="beli_harga_beli" class="form-control" required>

            <label class="form-label mt-2">Jumlah</label>
            <input type="number" name="jumlah" id="beli_jumlah" class="form-control" required>

            <label class="form-label mt-2">Supplier</label>
            <select name="supplier_id" id="beli_supplier" class="form-control" required>
                <?php
                $qs = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY SupplierID ASC");
                while ($s = mysqli_fetch_assoc($qs)) {
                    echo "<option value='$s[SupplierID]'>$s[NamaSupplier]</option>";
                }
                ?>
            </select>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-success" onclick="simpanPembelian()">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>

      </form>
    </div>
  </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>

function saveProduk() {
    let form = document.getElementById("formAddProduk");
    let data = new FormData(form);

    fetch("produk/produk_tambah.php", {
        method: "POST",
        body: data
    })
    .then(response => {
        if (!response.ok) {
            throw new Error("Gagal menyimpan produk");
        }
        return response.text();
    })
    .then(result => {
        console.log(result); // jika butuh debugging
        location.reload();   // refresh setelah sukses
    })
    .catch(error => {
        alert("Terjadi kesalahan: " + error.message);
    });
}


var modalEdit = document.getElementById('modalEditProduk');
modalEdit.addEventListener('show.bs.modal', function(e){
    let btn = e.relatedTarget;

    document.getElementById('edit_id').value = btn.getAttribute('data-id');
    document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
    document.getElementById('edit_stok').value = btn.getAttribute('data-stok');

    fetch("produk/produk_pilih.php?id=" + btn.getAttribute('data-id'))
        .then(r => r.json())
        .then(p => {
            document.getElementById('edit_status').value = p.Status;
        });
});

function updateProduk() {
    let form = document.getElementById("formEditProduk");
    let data = new FormData(form);

    fetch("produk/produk_update.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(() => location.reload());
}
document.getElementById("edit_gambar").addEventListener("change", function() {
    const file = this.files[0];
    if (file) {
        document.getElementById("preview_gambar_edit").src = URL.createObjectURL(file);
    }
});


function beliProduk(id) {
    fetch("produk/produk_pilih.php?id=" + id)
        .then(r => r.json())
        .then(p => {
            document.getElementById("beli_id").value = p.ProdukID;
            document.getElementById("beli_nama").value = p.NamaProduk;
            document.getElementById("beli_harga_beli").value = p.Harga_beli;

            new bootstrap.Modal(document.getElementById("modalBeli")).show();
        });
}

function simpanPembelian() {
    let data = new FormData(document.getElementById("formBeliProduk"));
    fetch("produk/produk_beli.php", { method: "POST", body: data })
        .then(() => location.reload());
}

</script>
