<?php
include "../koneksi.php";
$nama = isset($_POST['nama']) ? $koneksi->real_escape_string($_POST['nama']) : '';

$query = "SELECT ProdukID, NamaProduk, Harga, Stok, Harga_beli, status, Gambar 
          FROM produk 
          WHERE status = 'aktif'";

if ($nama != '') {
    $query .= " AND NamaProduk LIKE '%$nama%'";
}

$query .= " ORDER BY ProdukID ASC";

$q = mysqli_query($koneksi, $query);
?>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<div class="container-fluid mt-3">

    <h3 class="mb-3">Daftar Produk</h3>

    <form method="post" class="mb-3">
        <input type="text" 
               name="nama" 
               class="form-control"
               placeholder="Cari produk..."
               value="<?= htmlspecialchars($nama) ?>">
    </form>

    <div class="row">
        <div class="col-md-9">
            <div class="row g-3">

                <?php while ($d = mysqli_fetch_array($q)) { ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm"
                        data-id="<?= $d['ProdukID'] ?>" 
                        data-stok="<?= $d['Stok'] ?>"
                        data-harga="<?= $d['Harga'] ?>">

                        <div class="card-body">

                            <?php if (!empty($d['Gambar'])): ?>
    <div class="text-center mb-2">
        <img src="data:image/jpeg;base64,<?= base64_encode($d['Gambar']) ?>"
            class="img-fluid rounded"
            style="
                width: 100%;
                height: 180px;
                object-fit: contain;
                background: #fff;
                padding: 5px;
            ">
    </div>
<?php endif; ?>

                            <p class="mb-1">
                                <span class="badge bg-primary">Rp<?= number_format($d['Harga'],0,',','.') ?></span>
                            </p>

                            <p class="text-muted small">Stok: <?= $d['Stok'] ?></p>

                            <div class="input-group mb-3">
                                <button onclick="kurang(this)">-</button>

                                <input type="number" 
                                       class="form-control text-center"
                                       value="0"
                                       oninput="cekInput(this)">

                                <button onclick="tambah(this)">+</button>
                            </div>

                            <button class="btn btn-primary w-100 btn-beli">
                                Tambah ke Keranjang
                            </button>

                        </div>
                    </div>
                </div>
                <?php } ?>

            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm position-sticky" style="top: 70px;">
                <div class="card-header bg-primary text-white">
                    <strong>Keranjang</strong>
                </div>
                <div class="card-body" id="keranjang-list">
                    <?php include "keranjang/keranjang.php"; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
function tambah(btn){
    let card = btn.closest('.card');
    let stok = parseInt(card.dataset.stok);
    let input = card.querySelector('input');
    let v = parseInt(input.value);

    if(v < stok) input.value = v + 1;
    else alert("Jumlah melebihi stok!");
}

function kurang(btn){
    let input = btn.closest('.card').querySelector('input');
    let v = parseInt(input.value);
    if(v > 0) input.value = v - 1;
}

function cekInput(inp){
    let c = inp.closest('.card');
    let stok = parseInt(c.dataset.stok);
    let v = parseInt(inp.value);

    if(isNaN(v) || v < 0) inp.value = 0;
    if(v > stok) inp.value = stok;
}

function refreshKeranjang(){
    fetch('keranjang/keranjang.php')
    .then(r => r.text())
    .then(html => {
        document.getElementById('keranjang-list').innerHTML = html;
        attachEvents();
    });
}

document.querySelectorAll('.btn-beli').forEach(btn=>{
    btn.onclick = () => {
        let card = btn.closest('.card');
        let produkID = card.dataset.id;
        let nama = card.querySelector('.card-title').innerText;
        let harga = parseInt(card.dataset.harga);
        let qty = parseInt(card.querySelector('input').value);

        if(qty <= 0){
            alert("Masukkan jumlah minimal 1!");
            return;
        }

        let fd = new FormData();
        fd.append('ProdukID', produkID);
        fd.append('NamaProduk', nama);
        fd.append('Harga', harga);
        fd.append('Qty', qty);

        fetch('keranjang/keranjang_action.php', { method:'POST', body: fd })
        .then(() => refreshKeranjang());

        card.querySelector('input').value = 0;
    };
});

function attachEvents(){
    document.querySelectorAll('.btn-plus').forEach(btn=>{
        btn.onclick = ()=>{
            let cont = btn.closest('.keranjang-item');
            let input = cont.querySelector('input');
            input.value = parseInt(input.value) + 1;
            updateQty(cont);
        }
    });

    document.querySelectorAll('.btn-minus').forEach(btn=>{
        btn.onclick = ()=>{
            let cont = btn.closest('.keranjang-item');
            let input = cont.querySelector('input');

            if(parseInt(input.value) > 1){
                input.value = parseInt(input.value) - 1;
                updateQty(cont);
            }
        }
    });

    document.querySelectorAll('.btn-hapus').forEach(btn=>{
        btn.onclick = ()=>{
            let id = btn.closest('.keranjang-item').dataset.id;
            let fd = new FormData();
            fd.append('hapusID', id);

            fetch('keranjang/keranjang_action.php',{method:'POST',body:fd})
            .then(()=>refreshKeranjang());
        }
    });
}

function updateQty(c){
    let id = c.dataset.id;
    let qty = c.querySelector('input').value;

    let fd = new FormData();
    fd.append('updateID', id);
    fd.append('qty', qty);

    fetch('keranjang/keranjang_action.php',{method:'POST',body:fd})
    .then(()=>refreshKeranjang());
}

refreshKeranjang();
</script>
