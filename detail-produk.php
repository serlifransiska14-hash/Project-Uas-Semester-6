<?php
require_once "../config/database.php";

$id_produk = (int) ($_GET["id"] ?? 0);

if ($id_produk <= 0) {
    header("Location: katalog.php");
    exit;
}

$query = mysqli_prepare(
    $koneksi,
    "SELECT * FROM produk_skincare WHERE id_produk = ?"
);

mysqli_stmt_bind_param($query, "i", $id_produk);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$produk = mysqli_fetch_assoc($hasil);

if (!$produk) {
    die("Produk tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        SherGlow - <?= htmlspecialchars($produk["nama_produk"]); ?>
    </title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="customer-page">

    <header class="customer-header">

        <div class="customer-brand">
            <div class="customer-logo">S</div>

            <div>
                <h2>SherGlow</h2>
                <p>Beauty starts with healthy skin</p>
            </div>
        </div>

        <nav class="customer-menu">
            <a href="index.php">Beranda</a>
            <a href="katalog.php" class="active">Produk</a>
            <a href="kategori.php">Kategori</a>
            <a href="keranjang.php">Keranjang</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="profil.php">Profil</a>
        </nav>

        <a href="../auth/logout.php" class="customer-logout">
            Logout
        </a>

    </header>
php
<main class="detail-new-page">

    <a href="katalog.php" class="detail-new-back">
        ← Kembali ke Produk
    </a>

    <section class="detail-new-card">

        <div class="detail-new-left">

            <div class="detail-new-image-box">

                <?php if (!empty($produk["gambar"])): ?>

                    <img
                        src="../assets/img/produk/<?= htmlspecialchars(
                            $produk["gambar"]
                        ); ?>"
                        alt="<?= htmlspecialchars(
                            $produk["nama_produk"]
                        ); ?>"
                        class="detail-new-image"
                    >

                <?php else: ?>

                    <div class="detail-new-placeholder">
                        <?= strtoupper(
                            substr($produk["nama_produk"], 0, 1)
                        ); ?>
                    </div>

                <?php endif; ?>

            </div>

        </div>

        <div class="detail-new-right">

            <span class="detail-new-category">
                <?= htmlspecialchars($produk["kategori"]); ?>
            </span>

            <p class="detail-new-brand">
                <?= htmlspecialchars($produk["merek"]); ?>
            </p>

            <h1>
                <?= htmlspecialchars($produk["nama_produk"]); ?>
            </h1>

            <p class="detail-new-price">
                Rp<?= number_format(
                    $produk["harga"],
                    0,
                    ",",
                    "."
                ); ?>
            </p>

            <div class="detail-new-information">

                <div>
                    <span>Jenis Kulit</span>

                    <strong>
                        <?= htmlspecialchars(
                            $produk["jenis_kulit"]
                        ); ?>
                    </strong>
                </div>

                <div>
                    <span>Stok Produk</span>

                    <strong>
                        <?= (int) $produk["stok"]; ?> tersedia
                    </strong>
                </div>

            </div>

            <div class="detail-new-description">

                <h2>Deskripsi Produk</h2>

                <p>
                    <?= nl2br(
                        htmlspecialchars($produk["deskripsi"])
                    ); ?>
                </p>

            </div>

            <div class="detail-new-actions">

                <a
                    href="tambah-keranjang.php?id=<?= (int)
                        $produk["id_produk"]; ?>"
                    class="detail-new-cart"
                >
                    🛒 Tambah ke Keranjang
                </a>

                <a
                    href="katalog.php"
                    class="detail-new-other"
                >
                    Lihat Produk Lain
                </a>

            </div>

        </div>

    </section>

</main>


    <footer class="customer-footer">
        <p>
            &copy; 2026 SherGlow. Sistem Informasi Produk Skincare.
        </p>
    </footer>

</div>

</body>
</html>