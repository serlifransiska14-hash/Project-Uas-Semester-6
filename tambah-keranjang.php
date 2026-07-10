<?php
session_start();

require_once "../config/database.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: katalog.php");
    exit;
}

$id_produk = (int) $_GET["id"];

/* Memastikan produk benar-benar ada */
$query = mysqli_prepare(
    $koneksi,
    "SELECT id_produk
     FROM produk_skincare
     WHERE id_produk = ?"
);

mysqli_stmt_bind_param($query, "i", $id_produk);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    header("Location: katalog.php");
    exit;
}

/* Membuat session keranjang */
if (!isset($_SESSION["keranjang"])) {
    $_SESSION["keranjang"] = [];
}

/* Kalau produk sudah ada, jumlahnya ditambah */
if (isset($_SESSION["keranjang"][$id_produk])) {
    $_SESSION["keranjang"][$id_produk]++;
} else {
    $_SESSION["keranjang"][$id_produk] = 1;
}

header("Location: keranjang.php?pesan=tambah");
exit;
?>