<?php
session_start();

require_once "../config/database.php";

/* Hanya admin yang boleh menghapus produk */
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

/* Mengambil ID produk dari URL */
$id_produk = (int) ($_GET["id"] ?? 0);

if ($id_produk <= 0) {
    header("Location: produk.php");
    exit;
}

/* Mengambil nama gambar produk */
$query_produk = mysqli_prepare(
    $koneksi,
    "SELECT gambar
     FROM produk_skincare
     WHERE id_produk = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query_produk,
    "i",
    $id_produk
);

mysqli_stmt_execute($query_produk);

$hasil_produk = mysqli_stmt_get_result($query_produk);
$produk = mysqli_fetch_assoc($hasil_produk);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

/* Menghapus produk dari database */
$query_hapus = mysqli_prepare(
    $koneksi,
    "DELETE FROM produk_skincare
     WHERE id_produk = ?"
);

mysqli_stmt_bind_param(
    $query_hapus,
    "i",
    $id_produk
);

if (mysqli_stmt_execute($query_hapus)) {

    /* Menghapus file gambar produk */
    if (!empty($produk["gambar"])) {
        $lokasi_gambar =
            __DIR__ .
            "/../assets/img/produk/" .
            basename($produk["gambar"]);

        if (file_exists($lokasi_gambar)) {
            unlink($lokasi_gambar);
        }
    }

    header("Location: produk.php?pesan=hapus");
    exit;
}

die(
    "Produk gagal dihapus: " .
    htmlspecialchars(mysqli_stmt_error($query_hapus))
);
?>