<?php
session_start();

$grandTotal = 0;

if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $grandTotal += $item['harga'] * $item['qty'];
    }
}

echo $grandTotal;
?>
