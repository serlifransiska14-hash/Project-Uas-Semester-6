<?php
require_once "../config/database.php";

$query_produk = mysqli_query(
    $koneksi,
    "SELECT * FROM produk_skincare ORDER BY id_produk DESC"
);

if (!$query_produk) {
    die("Data produk gagal ditampilkan: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SherGlow - Katalog Produk</title>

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

        <section class="catalog-hero">

            <div>
                <p class="catalog-label">Katalog SherGlow</p>

                <h1>
                    Temukan Produk Skincare yang Sesuai untuk Kulitmu
                </h1>

                <p>
                    Jelajahi berbagai pilihan skincare berdasarkan
                    kategori, jenis kulit, dan kebutuhan perawatanmu.
                </p>
            </div>

           <div
    class="hero-decoration"
    style="
        position: relative;
        width: 310px;
        height: 190px;
        overflow: hidden;
        border-radius: 50%;
    "
>
    <img
        src="../assets/img/produk/sherly.jpg"
        alt="Model SherGlow"
        style="
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center 25%;
        "
    >
        </section>

        <section class="catalog-section">

            <div class="catalog-heading">

                <div>
                    <h2>Produk Skincare</h2>
                    <p>
                        Pilih produk yang sesuai dengan kebutuhan kulitmu.
                    </p>
                </div>

                <div class="catalog-search">
                    <input
                        type="text"
                        id="searchProduct"
                        placeholder="Cari produk atau merek..."
                        onkeyup="cariProduk()"
                    >
                </div>

            </div>

            <div class="product-grid" id="productGrid">

                <?php if (mysqli_num_rows($query_produk) > 0): ?>

                    <?php while ($produk = mysqli_fetch_assoc($query_produk)): ?>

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
                                    <?= htmlspecialchars(
                                        $produk["kategori"]
                                    ); ?>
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

                                    <div class="product-action-buttons">

    <a
        href="detail-produk.php?id=<?= (int) $produk["id_produk"]; ?>"
        class="detail-customer-button"
    >
        Lihat Detail
    </a>

    <a
    href="tambah-keranjang.php?id=<?= (int) $produk["id_produk"]; ?>"
    class="cart-button"
>
    🛒 Tambah
</a>
</div>

                                </div>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="catalog-empty">
                        <h3>Produk belum tersedia</h3>

                        <p>
                            Data produk skincare belum ditambahkan.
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

<script>
function cariProduk() {
    const input = document
        .getElementById("searchProduct")
        .value
        .toLowerCase();

    const cards = document.querySelectorAll(".product-card");

    cards.forEach(function(card) {
        const text = card.textContent.toLowerCase();

        if (text.includes(input)) {
            card.style.display = "";
        } else {
            card.style.display = "none";
        }
    });
}
</script>

</body>
<h1 style="color:red;">TES KATALOG</h1>
</html>