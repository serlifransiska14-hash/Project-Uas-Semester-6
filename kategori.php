<?php
require_once "../config/database.php";

/* Mengambil kategori yang dipilih */
$kategori_dipilih = trim($_GET["kategori"] ?? "");

/* Mengambil daftar kategori dari satu tabel produk_skincare */
$query_daftar_kategori = mysqli_query(
    $koneksi,
    "SELECT DISTINCT kategori
     FROM produk_skincare
     ORDER BY kategori ASC"
);

if (!$query_daftar_kategori) {
    die("Kategori gagal ditampilkan: " . mysqli_error($koneksi));
}

/* Menampilkan seluruh produk atau produk berdasarkan kategori */
if ($kategori_dipilih !== "") {
    $query_produk = mysqli_prepare(
        $koneksi,
        "SELECT * FROM produk_skincare
         WHERE kategori = ?
         ORDER BY nama_produk ASC"
    );

    mysqli_stmt_bind_param(
        $query_produk,
        "s",
        $kategori_dipilih
    );

    mysqli_stmt_execute($query_produk);
    $hasil_produk = mysqli_stmt_get_result($query_produk);
} else {
    $hasil_produk = mysqli_query(
        $koneksi,
        "SELECT * FROM produk_skincare
         ORDER BY nama_produk ASC"
    );
}

if (!$hasil_produk) {
    die("Produk gagal ditampilkan: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>SherGlow - Kategori Produk</title>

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
    <a href="katalog.php">Produk</a>
    <a href="kategori.php" class="active">Kategori</a>
    <a href="keranjang.php">Keranjang</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="tentang.php">Tentang Kami</a>
    <a href="profil.php">Profil</a>
</nav>

        <a href="../auth/logout.php" class="customer-logout">
            Logout
        </a>

    </header>

    <main>

        <section class="category-hero">
            <p class="catalog-label">Kategori SherGlow</p>

            <h1>Pilih Produk Berdasarkan Kategori</h1>

            <p>
                Temukan skincare yang sesuai dengan kebutuhan perawatan kulitmu.
            </p>
        </section>

        <section class="category-section">

            <div class="category-filter">

                <a
                    href="kategori.php"
                    class="<?= $kategori_dipilih === ""
                        ? "category-filter-button active"
                        : "category-filter-button"; ?>"
                >
                    Semua Produk
                </a>

                <?php while (
                    $kategori = mysqli_fetch_assoc($query_daftar_kategori)
                ): ?>

                    <a
                        href="kategori.php?kategori=<?= urlencode(
                            $kategori["kategori"]
                        ); ?>"
                        class="<?= $kategori_dipilih === $kategori["kategori"]
                            ? "category-filter-button active"
                            : "category-filter-button"; ?>"
                    >
                        <?= htmlspecialchars($kategori["kategori"]); ?>
                    </a>

                <?php endwhile; ?>

            </div>

            <div class="category-result-header">

                <div>
                    <h2>
                        <?= $kategori_dipilih !== ""
                            ? htmlspecialchars($kategori_dipilih)
                            : "Semua Produk"; ?>
                    </h2>

                    <p>
                        <?= mysqli_num_rows($hasil_produk); ?>
                        produk ditemukan
                    </p>
                </div>

            </div>

            <div class="product-grid">

                <?php if (mysqli_num_rows($hasil_produk) > 0): ?>

                    <?php while (
                        $produk = mysqli_fetch_assoc($hasil_produk)
                    ): ?>

                        <article class="product-card">

                            <div class="product-card-image">

    <?php if (!empty($produk["gambar"])): ?>

        <img
            src="../assets/img/produk/<?= htmlspecialchars($produk["gambar"]); ?>"
            alt="<?= htmlspecialchars($produk["nama_produk"]); ?>"
            class="product-image"
        >

    <?php else: ?>

        <span>
            <?= strtoupper(
                substr($produk["nama_produk"], 0, 1)
            ); ?>
        </span>

    <?php endif; ?>

    <div class="product-category">
        <?= htmlspecialchars($produk["kategori"]); ?>
    </div>

</div>

                            <div class="product-card-content">

                                <p class="product-brand">
                                    <?= htmlspecialchars(
                                        $produk["merek"]
                                    ); ?>
                                </p>

                                <h3>
                                    <?= htmlspecialchars(
                                        $produk["nama_produk"]
                                    ); ?>
                                </h3>

                                <p class="product-skin">
                                    Cocok untuk:
                                    <strong>
                                        <?= htmlspecialchars(
                                            $produk["jenis_kulit"]
                                        ); ?>
                                    </strong>
                                </p>

                                <p class="product-description">
                                    <?= htmlspecialchars(
                                        $produk["deskripsi"]
                                    ); ?>
                                </p>

                                <div class="product-card-footer">

                                    <div>
                                        <small>Harga</small>

                                        <strong class="product-price">
                                            Rp<?= number_format(
                                                $produk["harga"],
                                                0,
                                                ",",
                                                "."
                                            ); ?>
                                        </strong>
                                    </div>

                                    <a
                                        href="detail-produk.php?id=<?= (int)
                                            $produk["id_produk"]; ?>"
                                        class="detail-customer-button"
                                    >
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="catalog-empty">
                        <h3>Produk tidak ditemukan</h3>

                        <p>
                            Belum ada produk dalam kategori ini.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer class="customer-footer">
        <p>
            &copy; 2026 SherGlow. Sistem Informasi Katalog Produk Skincare.
        </p>
    </footer>

</div>

</body>
</html>