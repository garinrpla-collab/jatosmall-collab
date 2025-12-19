<?php
if(session_status()===PHP_SESSION_NONE) session_start();
$grandTotal=0;
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="container mt-3">

<?php if(empty($_SESSION['keranjang'])): ?>
    <div class="alert alert-warning text-center">Keranjang kosong</div>
<?php else: ?>
    <div class="row g-3 mb-5">
        <?php foreach($_SESSION['keranjang'] as $id=>$item):
            $total = $item['harga'] * $item['qty'];
            $grandTotal += $total;
        ?>
        <div class="col-12">
            <div class="card shadow-sm keranjang-item" data-id="<?= $id ?>">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start">
                    <div>
                        <h5 class="card-title text-primary"><?= htmlspecialchars($item['nama']) ?></h5>
                        <p class="mb-0">Qty: <span class="qty-display"><?= $item['qty'] ?></span></p>
                        <p class="mb-0 fw-bold">Rp<?= number_format($total,0,',','.') ?></p>
                    </div>
                    <div class="mt-2 mt-md-0 ms-md-3 ms-auto d-flex gap-2">
                        <button class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button class="btn btn-primary position-fixed end-0 bottom-0 m-4 p-3 shadow-lg rounded-pill" onclick="openTransaksi()">
        Total: Rp<?= number_format($grandTotal,0,',','.') ?>
    </button>
<?php endif; ?>
</div>

<div class="modal fade" id="transaksiModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Transaksi</h5>
        <button type="button" class="btn-close" onclick="closeTransaksi()"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="cariPelanggan" class="form-control mb-3" placeholder="Cari pelanggan..." onkeyup="filterPelanggan()">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                    </tr>
                </thead>
                <tbody id="listPelanggan"></tbody>
            </table>
        </div>
        <button class="btn btn-success w-100 mt-2" onclick="openTambahPelanggan()">+ Tambah Pelanggan</button>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary w-100" onclick="closeTransaksi()">Tutup</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formTambahPelanggan" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-primary">Tambah Pelanggan</h5>
        <button type="button" class="btn-close" onclick="tutupTambahPelanggan()"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Pelanggan</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Nomor Telepon</label>
          <input type="text" name="telepon" class="form-control" required>
        </div>
        <button type="button" class="btn btn-success w-100" onclick="simpanPelanggan()">Simpan</button>
        <button type="button" class="btn btn-secondary w-100 mt-2" onclick="tutupTambahPelanggan()">Batal</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalPembayaran" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <h5 class="text-center text-primary">Pembayaran</h5>
      <div class="mb-2">
        <label class="form-label">Pelanggan</label>
        <input type="text" id="namaPelangganDipilih" class="form-control" readonly>
      </div>
      <div class="mb-2">
        <label class="form-label">Total</label>
        <input type="text" id="totalTransaksi" class="form-control" readonly>
      </div>
      <div class="mb-2">
        <label class="form-label">Jumlah Bayar</label>
        <input type="number" id="jumlahBayar" class="form-control" oninput="hitungKembalian()">
      </div>
      <div class="mb-2">
        <label class="form-label">Kembalian</label>
        <input type="text" id="kembalian" class="form-control" readonly>
      </div>
      <button class="btn btn-success w-100" onclick="prosesBayarFinal()">Bayar Sekarang</button>
      <button class="btn btn-secondary w-100 mt-2" onclick="tutupPembayaran()">Tutup</button>
    </div>
  </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
function openTransaksi(){ document.getElementById("transaksiModal").classList.add("show"); document.getElementById("transaksiModal").style.display="block"; loadPelanggan(); }
function closeTransaksi(){ document.getElementById("transaksiModal").classList.remove("show"); document.getElementById("transaksiModal").style.display="none"; }
function loadPelanggan(){ fetch("pelanggan/pelanggan_pilih.php").then(r=>r.text()).then(html=>document.getElementById("listPelanggan").innerHTML=html); }
function filterPelanggan(){ let filter = document.getElementById("cariPelanggan").value.toLowerCase(); document.querySelectorAll("#listPelanggan tr").forEach(r=>{ r.style.display = r.innerText.toLowerCase().includes(filter) ? "" : "none"; }); }
document.getElementById("jumlahBayar").addEventListener("input", function(){ let total=Number(document.getElementById("totalTransaksi").value), bayar=Number(this.value); document.getElementById("kembalian").value=(bayar-total>=0?bayar-total:0); });
function pilihPelanggan(id,nama){ document.getElementById("namaPelangganDipilih").value=nama; document.getElementById("namaPelangganDipilih").dataset.id=id; fetch("keranjang/get_total.php").then(r=>r.text()).then(total=>{ document.getElementById("totalTransaksi").value=total; document.getElementById("modalPembayaran").classList.add("show"); document.getElementById("modalPembayaran").style.display="block"; }); }
function hitungKembalian(){ let total=parseInt(document.getElementById("totalTransaksi").value)||0, bayar=parseInt(document.getElementById("jumlahBayar").value)||0; document.getElementById("kembalian").value=bayar-total; }
function tutupPembayaran(){ document.getElementById("modalPembayaran").classList.remove("show"); document.getElementById("modalPembayaran").style.display="none"; }
function prosesBayarFinal(){ let total=parseInt(document.getElementById("totalTransaksi").value)||0, bayar=parseInt(document.getElementById("jumlahBayar").value)||0, pelanggan=document.getElementById("namaPelangganDipilih").dataset.id; if(!pelanggan){alert("Pilih pelanggan terlebih dahulu!");return;} if(bayar<total){alert("Jumlah bayar tidak boleh kurang dari total!");return;} let fd=new FormData(); fd.append("total",total); fd.append("pelangganID",pelanggan); fetch("transaksi/proses_bayar.php",{method:"POST",body:fd}).then(r=>r.text()).then(res=>{if(!isNaN(res)){alert("Transaksi berhasil!"); window.open("transaksi/struk.php?id="+res,"_blank"); window.location.reload();}else{alert("Gagal: "+res);}}); }
function openTambahPelanggan(){ document.getElementById("modalTambahPelanggan").classList.add("show"); document.getElementById("modalTambahPelanggan").style.display="block"; }
function tutupTambahPelanggan(){ document.getElementById("modalTambahPelanggan").classList.remove("show"); document.getElementById("modalTambahPelanggan").style.display="none"; }
document.getElementById("formTambahPelanggan").addEventListener("submit", function(e){ e.preventDefault(); let formData=new FormData(this); fetch("pelanggan/pelanggan_tambah_transaksi.php",{method:"POST",body:formData}).then(r=>r.text()).then(res=>{ if(res.trim()==="OK"){ tutupTambahPelanggan(); loadPelanggan(); window.location.reload();} }); });
function simpanPelanggan(){ let formData=new FormData(document.getElementById("formTambahPelanggan")); fetch("pelanggan/pelanggan_tambah_transaksi.php",{method:"POST",body:formData}).then(r=>r.text()).then(res=>{ if(res.trim()==="OK"){ tutupTambahPelanggan(); loadPelanggan(); window.location.reload();} }); }
</script>
