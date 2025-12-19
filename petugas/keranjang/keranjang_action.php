<?php
if(session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['keranjang'])) $_SESSION['keranjang']=[];

if(isset($_POST['ProdukID'], $_POST['NamaProduk'], $_POST['Harga'], $_POST['Qty'])){
    $id = $_POST['ProdukID'];
    $nama = $_POST['NamaProduk'];
    $harga = intval($_POST['Harga']);
    $qty = intval($_POST['Qty']);
    if($qty>0){
        $_SESSION['keranjang'][$id] = ['nama'=>$nama,'harga'=>$harga,'qty'=>$qty];
    }
}

if(isset($_POST['updateID'], $_POST['qty'])){
    $id = $_POST['updateID'];
    $qty = intval($_POST['qty']);
    if(isset($_SESSION['keranjang'][$id])){
        $_SESSION['keranjang'][$id]['qty']=$qty;
    }
}

if(isset($_POST['hapusID'])){
    $id = $_POST['hapusID'];
    if(isset($_SESSION['keranjang'][$id])) unset($_SESSION['keranjang'][$id]);
}
?>
