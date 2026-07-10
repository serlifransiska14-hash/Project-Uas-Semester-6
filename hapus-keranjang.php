<?php
session_start();

$id_produk = (int) ($_GET["id"] ?? 0);

if (
    $id_produk > 0 &&
    isset($_SESSION["keranjang"][$id_produk])
) {
    unset($_SESSION["keranjang"][$id_produk]);
}

header("Location: keranjang.php");
exit;
?>