<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

$nama_penerima = trim($_POST["nama_penerima"] ?? "");
$no_hp = trim($_POST["no_hp"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$metode_pembayaran = trim(
    $_POST["metode_pembayaran"] ?? ""
);

$keranjang = $_SESSION["keranjang"] ?? [];

if (
    $nama_penerima === "" ||
    $no_hp === "" ||
    $alamat === "" ||
    $metode_pembayaran === "" ||
    empty($keranjang)
) {
    header("Location: checkout.php");
    exit;
}

$id_user = (int) $_SESSION["user_id"];

$id_produk = array_map("intval", array_keys($keranjang));
$daftar_id = implode(",", $id_produk);

$query_produk = mysqli_query(
    $koneksi,
    "SELECT id_produk, nama_produk, harga
     FROM produk_skincare
     WHERE id_produk IN ($daftar_id)"
);

if (!$query_produk) {
    die("Produk gagal diproses: " . mysqli_error($koneksi));
}

$daftar_produk = [];
$total_harga = 0;

while ($produk = mysqli_fetch_assoc($query_produk)) {
    $jumlah = (int) ($keranjang[$produk["id_produk"]] ?? 1);
    $subtotal = (float) $produk["harga"] * $jumlah;

    $produk["jumlah"] = $jumlah;
    $produk["subtotal"] = $subtotal;

    $total_harga += $subtotal;
    $daftar_produk[] = $produk;
}

if (empty($daftar_produk)) {
    header("Location: keranjang.php");
    exit;
}

$kode_pesanan =
    "SHG-" .
    date("YmdHis") .
    "-" .
    random_int(100, 999);

mysqli_begin_transaction($koneksi);

try {
    $query_pesanan = mysqli_prepare(
        $koneksi,
        "INSERT INTO pesanan (
            id_user,
            kode_pesanan,
            nama_penerima,
            no_hp,
            alamat,
            metode_pembayaran,
            total_harga,
            status_pembayaran,
            status_pesanan
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'Berhasil', 'Diproses')"
    );

    if (!$query_pesanan) {
        throw new Exception(mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param(
        $query_pesanan,
        "isssssd",
        $id_user,
        $kode_pesanan,
        $nama_penerima,
        $no_hp,
        $alamat,
        $metode_pembayaran,
        $total_harga
    );

    if (!mysqli_stmt_execute($query_pesanan)) {
        throw new Exception(mysqli_stmt_error($query_pesanan));
    }

    $id_pesanan = mysqli_insert_id($koneksi);

    $query_detail = mysqli_prepare(
        $koneksi,
        "INSERT INTO detail_pesanan (
            id_pesanan,
            id_produk,
            nama_produk,
            harga,
            jumlah,
            subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$query_detail) {
        throw new Exception(mysqli_error($koneksi));
    }

    foreach ($daftar_produk as $produk) {
        $id_produk_detail = (int) $produk["id_produk"];
        $nama_produk = $produk["nama_produk"];
        $harga = (float) $produk["harga"];
        $jumlah = (int) $produk["jumlah"];
        $subtotal = (float) $produk["subtotal"];

        mysqli_stmt_bind_param(
            $query_detail,
            "iisdid",
            $id_pesanan,
            $id_produk_detail,
            $nama_produk,
            $harga,
            $jumlah,
            $subtotal
        );

        if (!mysqli_stmt_execute($query_detail)) {
            throw new Exception(mysqli_stmt_error($query_detail));
        }
    }

    mysqli_commit($koneksi);

    /* Mengosongkan keranjang setelah pembayaran */
    $_SESSION["keranjang"] = [];

    header(
        "Location: pembayaran-berhasil.php?id=" .
        $id_pesanan
    );
    exit;

} catch (Throwable $error) {
    mysqli_rollback($koneksi);

    die(
        "Pembayaran gagal diproses: " .
        htmlspecialchars($error->getMessage())
    );
}
?>