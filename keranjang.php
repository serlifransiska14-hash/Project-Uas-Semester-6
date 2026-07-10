<?php
session_start();

require_once "../config/database.php";

$keranjang = $_SESSION["keranjang"] ?? [];
$keranjang_manual = $_SESSION["keranjang_manual"] ?? [];

$daftar_produk = [];
$total_harga = 0;
$total_jumlah_produk = 0;

/* Mengambil produk biasa dari database */
if (!empty($keranjang)) {
    $id_produk = array_keys($keranjang);
    $id_produk = array_map("intval", $id_produk);
    $id_produk = array_filter($id_produk);

    if (!empty($id_produk)) {
        $daftar_id = implode(",", $id_produk);

        $query = mysqli_query(
            $koneksi,
            "SELECT *
             FROM produk_skincare
             WHERE id_produk IN ($daftar_id)
             ORDER BY nama_produk ASC"
        );

        if (!$query) {
            die(
                "Data keranjang gagal ditampilkan: " .
                mysqli_error($koneksi)
            );
        }

        while ($produk = mysqli_fetch_assoc($query)) {
            $jumlah = (int) (
                $keranjang[$produk["id_produk"]] ?? 1
            );

            $subtotal = $produk["harga"] * $jumlah;

            $produk["jumlah"] = $jumlah;
            $produk["subtotal"] = $subtotal;

            $total_harga += $subtotal;
            $total_jumlah_produk += $jumlah;
            $daftar_produk[] = $produk;
        }
    }
}

/* Menghitung jumlah produk manual */
foreach ($keranjang_manual as $produk_manual) {
    $total_jumlah_produk += (int) (
        $produk_manual["jumlah"] ?? 1
    );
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

    <title>SherGlow - Keranjang Belanja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: #30243a;
            background:
                linear-gradient(
                    135deg,
                    #fff9fc 0%,
                    #f9eff6 55%,
                    #f4effb 100%
                );
        }

        .customer-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .customer-header {
            width: 100%;
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 10px 7%;
            border-bottom: 1px solid #f0dfe9;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 20px rgba(78, 49, 78, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .customer-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .customer-logo {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: #ffffff;
            font-size: 20px;
            font-weight: bold;
            background:
                linear-gradient(
                    135deg,
                    #d26fa5,
                    #9a63c8
                );
            box-shadow: 0 8px 20px rgba(171, 91, 169, 0.24);
        }

        .customer-brand h2 {
            margin: 0 0 3px;
            font-size: 20px;
        }

        .customer-brand p {
            margin: 0;
            color: #9a8797;
            font-size: 10px;
        }

        .customer-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .customer-menu a {
            padding: 10px 12px;
            border-radius: 999px;
            color: #695968;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .customer-menu a:hover,
        .customer-menu a.active {
            color: #a94278;
            background: #f9e7f1;
        }

        .customer-logout {
            padding: 11px 18px;
            border-radius: 999px;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: #382b48;
            transition: 0.2s;
            flex-shrink: 0;
        }

        .customer-logout:hover {
            transform: translateY(-2px);
            background: #4d3a61;
        }

        /* Halaman keranjang */
        .cart-page {
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding: 45px 22px 60px;
            flex: 1;
        }

        .cart-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            margin-bottom: 25px;
            padding: 30px 32px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 18px 45px rgba(83, 51, 82, 0.09);
        }

        .catalog-label {
            margin: 0 0 9px;
            color: #b33f78;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .cart-heading h1 {
            margin: 0 0 10px;
            font-size: 32px;
            color: #30233d;
        }

        .cart-heading-description {
            margin: 0;
            color: #827181;
            line-height: 1.6;
        }

        .manual-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 19px;
            border: 1px solid #e4b7cf;
            border-radius: 13px;
            color: #a33c72;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: #ffffff;
            transition: 0.2s;
            white-space: nowrap;
        }

        .manual-button:hover {
            color: #ffffff;
            background: #af4e81;
            transform: translateY(-2px);
        }

        .cart-success {
            margin-bottom: 22px;
            padding: 14px 17px;
            border: 1px solid #bfe8d2;
            border-radius: 13px;
            color: #25724f;
            font-weight: bold;
            background: #e8f8ef;
        }

        /* Layout ketika ada produk */
        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 24px;
        }

        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 105px minmax(0, 1fr) 90px 155px;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border: 1px solid #f0e0e9;
            border-radius: 21px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 13px 35px rgba(77, 47, 77, 0.07);
            transition: 0.2s;
        }

        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 17px 38px rgba(77, 47, 77, 0.10);
        }

        .cart-product-image {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px;
            border-radius: 17px;
            background:
                linear-gradient(
                    135deg,
                    #fff2f8,
                    #f3edf9
                );
        }

        .cart-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 12px;
        }

        .cart-product-image span {
            color: #a54b7c;
            font-size: 28px;
            font-weight: bold;
        }

        .detail-category {
            display: inline-block;
            margin-bottom: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            color: #a44376;
            font-size: 11px;
            font-weight: bold;
            background: #fce9f3;
        }

        .cart-product-info h2 {
            margin: 0 0 7px;
            font-size: 18px;
            color: #352740;
        }

        .cart-product-info p {
            margin: 0 0 10px;
            color: #8a7888;
            font-size: 13px;
            line-height: 1.5;
        }

        .cart-product-info strong {
            color: #af3f77;
            font-size: 15px;
        }

        .cart-quantity,
        .cart-subtotal {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .cart-quantity span,
        .cart-subtotal span {
            color: #9a8898;
            font-size: 12px;
        }

        .cart-quantity strong,
        .cart-subtotal strong {
            color: #3d2c48;
            font-size: 14px;
        }

        .cart-subtotal a {
            width: fit-content;
            margin-top: 3px;
            color: #c23c5e;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .cart-subtotal a:hover {
            text-decoration: underline;
        }

        /* Ringkasan */
        .cart-summary {
            padding: 25px;
            border: 1px solid #eddae6;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 16px 40px rgba(77, 47, 77, 0.09);
            position: sticky;
            top: 95px;
        }

        .cart-summary h2 {
            margin: 0 0 22px;
            font-size: 20px;
        }

        .cart-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            color: #796878;
            border-bottom: 1px solid #f1e5ec;
        }

        .cart-summary-row strong {
            color: #3b2c44;
        }

        .cart-summary-row.total {
            margin-top: 5px;
            padding: 18px 0;
            border-bottom: none;
            font-size: 17px;
        }

        .cart-summary-row.total strong {
            color: #ae3f77;
            font-size: 19px;
        }

        .checkout-button {
            width: 100%;
            margin-top: 12px;
            padding: 14px 18px;
            border: none;
            border-radius: 13px;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            background:
                linear-gradient(
                    135deg,
                    #b84e85,
                    #8c59bd
                );
            box-shadow: 0 10px 22px rgba(167, 71, 138, 0.25);
            transition: 0.2s;
        }

        .checkout-button:hover {
            transform: translateY(-2px);
        }

        .cart-note {
            margin: 14px 0 0;
            color: #9a8998;
            font-size: 11px;
            line-height: 1.5;
            text-align: center;
        }

        /* Tampilan keranjang kosong */
        .cart-empty {
            min-height: 390px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 45px 25px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            text-align: center;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 18px 45px rgba(83, 51, 82, 0.09);
        }

        .cart-empty-icon {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            border-radius: 50%;
            font-size: 43px;
            background:
                linear-gradient(
                    135deg,
                    #fdebf4,
                    #eee6fa
                );
            box-shadow: 0 12px 28px rgba(153, 86, 151, 0.15);
        }

        .cart-empty h2 {
            margin: 0 0 10px;
            font-size: 25px;
            color: #35263f;
        }

        .cart-empty p {
            max-width: 440px;
            margin: 0 0 24px;
            color: #837181;
            line-height: 1.7;
        }

        .empty-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .primary-button,
        .secondary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 145px;
            padding: 13px 19px;
            border-radius: 13px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .primary-button {
            color: #ffffff;
            background:
                linear-gradient(
                    135deg,
                    #b64c83,
                    #8d5bbd
                );
            box-shadow: 0 9px 22px rgba(167, 71, 138, 0.23);
        }

        .secondary-button {
            color: #a33e72;
            border: 1px solid #e5b7d0;
            background: #ffffff;
        }

        .primary-button:hover,
        .secondary-button:hover {
            transform: translateY(-2px);
        }

        /* Footer */
        .customer-footer {
            width: 100%;
            padding: 28px 20px;
            color: #ffffff;
            text-align: center;
            background:
                linear-gradient(
                    135deg,
                    #352944,
                    #443251
                );
        }

        .customer-footer p {
            margin: 0;
            font-size: 12px;
        }

        @media (max-width: 1050px) {
            .customer-header {
                padding: 12px 25px;
                flex-wrap: wrap;
            }

            .customer-menu {
                width: 100%;
                order: 3;
            }

            .cart-layout {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }

        @media (max-width: 800px) {
            .cart-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .cart-item {
                grid-template-columns: 90px minmax(0, 1fr);
            }

            .cart-product-image {
                width: 85px;
                height: 85px;
            }

            .cart-quantity,
            .cart-subtotal {
                padding-top: 13px;
                border-top: 1px solid #f0e2ea;
            }
        }

        @media (max-width: 560px) {
            .customer-header {
                padding: 12px 15px;
            }

            .customer-menu {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 5px;
            }

            .customer-menu a {
                white-space: nowrap;
            }

            .cart-page {
                padding: 25px 13px 40px;
            }

            .cart-heading {
                padding: 24px 20px;
            }

            .cart-heading h1 {
                font-size: 26px;
            }

            .manual-button {
                width: 100%;
            }

            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .cart-product-image {
                margin: auto;
            }

            .cart-quantity,
            .cart-subtotal {
                align-items: center;
            }

            .empty-buttons {
                width: 100%;
                flex-direction: column;
            }

            .primary-button,
            .secondary-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="customer-page">

    <header class="customer-header">

        <div class="customer-brand">

            <div class="customer-logo">
                S
            </div>

            <div>
                <h2>SherGlow</h2>
                <p>Beauty starts with healthy skin</p>
            </div>

        </div>

        <nav class="customer-menu">
            <a href="index.php">Beranda</a>
            <a href="katalog.php">Produk</a>
            <a href="kategori.php">Kategori</a>
            <a href="keranjang.php" class="active">Keranjang</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="profil.php">Profil</a>
        </nav>

        <a
            href="../auth/logout.php"
            class="customer-logout"
        >
            Logout
        </a>

    </header>

    <main class="cart-page">

        <section class="cart-heading">

            <div>
                <p class="catalog-label">
                    Keranjang Belanja
                </p>

                <h1>Produk Pilihanmu</h1>

                <p class="cart-heading-description">
                    Periksa kembali produk sebelum melanjutkan
                    ke proses pembayaran.
                </p>
            </div>

            <a
                href="tambah-produk-manual.php"
                class="manual-button"
            >
                + Tambah Produk Manual
            </a>

        </section>

        <?php if (isset($_GET["pesan"])): ?>

            <div class="cart-success">
                Produk berhasil ditambahkan ke keranjang.
            </div>

        <?php endif; ?>

        <?php if (
            !empty($daftar_produk) ||
            !empty($keranjang_manual)
        ): ?>

            <section class="cart-layout">

                <div class="cart-list">

                    <?php foreach ($daftar_produk as $produk): ?>

                        <article class="cart-item">

                            <div class="cart-product-image">

                                <?php if (
                                    !empty($produk["gambar"])
                                ): ?>

                                    <img
                                        src="../assets/img/produk/<?= htmlspecialchars(
                                            $produk["gambar"]
                                        ); ?>"
                                        alt="<?= htmlspecialchars(
                                            $produk["nama_produk"]
                                        ); ?>"
                                    >

                                <?php else: ?>

                                    <span>
                                        <?= strtoupper(
                                            substr(
                                                $produk["nama_produk"],
                                                0,
                                                1
                                            )
                                        ); ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="cart-product-info">

                                <span class="detail-category">
                                    <?= htmlspecialchars(
                                        $produk["kategori"]
                                    ); ?>
                                </span>

                                <h2>
                                    <?= htmlspecialchars(
                                        $produk["nama_produk"]
                                    ); ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars(
                                        $produk["merek"]
                                    ); ?>
                                </p>

                                <strong>
                                    Rp<?= number_format(
                                        $produk["harga"],
                                        0,
                                        ",",
                                        "."
                                    ); ?>
                                </strong>

                            </div>

                            <div class="cart-quantity">
                                <span>Jumlah</span>

                                <strong>
                                    <?= (int) $produk["jumlah"]; ?>
                                </strong>
                            </div>

                            <div class="cart-subtotal">
                                <span>Subtotal</span>

                                <strong>
                                    Rp<?= number_format(
                                        $produk["subtotal"],
                                        0,
                                        ",",
                                        "."
                                    ); ?>
                                </strong>

                                <a
                                    href="hapus-keranjang.php?id=<?= (int)
                                        $produk["id_produk"]; ?>"
                                    onclick="return confirm('Hapus produk dari keranjang?');"
                                >
                                    Hapus Produk
                                </a>
                            </div>

                        </article>

                    <?php endforeach; ?>

                    <?php foreach (
                        $keranjang_manual as $produk_manual
                    ): ?>

                        <article class="cart-item">

                            <div class="cart-product-image">
                                <span>M</span>
                            </div>

                            <div class="cart-product-info">

                                <span class="detail-category">
                                    Produk Manual
                                </span>

                                <h2>
                                    <?= htmlspecialchars(
                                        $produk_manual["nama_produk"]
                                    ); ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars(
                                        !empty(
                                            $produk_manual["catatan"]
                                        )
                                            ? $produk_manual["catatan"]
                                            : "Tidak ada catatan tambahan."
                                    ); ?>
                                </p>

                                <strong>
                                    Harga menunggu konfirmasi
                                </strong>

                            </div>

                            <div class="cart-quantity">
                                <span>Jumlah</span>

                                <strong>
                                    <?= (int) (
                                        $produk_manual["jumlah"] ?? 1
                                    ); ?>
                                </strong>
                            </div>

                            <div class="cart-subtotal">
                                <span>Status</span>

                                <strong>
                                    Permintaan Produk
                                </strong>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <aside class="cart-summary">

                    <h2>Ringkasan Belanja</h2>

                    <div class="cart-summary-row">
                        <span>Jumlah produk</span>

                        <strong>
                            <?= $total_jumlah_produk; ?>
                        </strong>
                    </div>

                    <div class="cart-summary-row total">
                        <span>Total harga</span>

                        <strong>
                            Rp<?= number_format(
                                $total_harga,
                                0,
                                ",",
                                "."
                            ); ?>
                        </strong>
                    </div>

                    <button
                        type="button"
                        class="checkout-button"
                        onclick="window.location.href='checkout.php'"
                    >
                        Lanjutkan Pembelian
                    </button>

                    <?php if (!empty($keranjang_manual)): ?>

                        <p class="cart-note">
                            Harga produk manual belum masuk ke total
                            dan akan dikonfirmasi terlebih dahulu.
                        </p>

                    <?php else: ?>

                        <p class="cart-note">
                            Pastikan jumlah dan produk yang dipilih
                            sudah sesuai.
                        </p>

                    <?php endif; ?>

                </aside>

            </section>

        <?php else: ?>

            <section class="cart-empty">

                <div class="cart-empty-icon">
                    🛒
                </div>

                <h2>Keranjangmu Masih Kosong</h2>

                <p>
                    Belum ada produk di dalam keranjang.
                    Temukan produk skincare SherGlow yang sesuai
                    dengan kebutuhan kulitmu.
                </p>

                <div class="empty-buttons">

                    <a
                        href="katalog.php"
                        class="primary-button"
                    >
                        Lihat Produk
                    </a>

                    <a
                        href="tambah-produk-manual.php"
                        class="secondary-button"
                    >
                        Tambah Manual
                    </a>

                </div>

            </section>

        <?php endif; ?>

    </main>

    <footer class="customer-footer">
        <p>
            &copy; 2026 SherGlow. Sistem Informasi Produk Skincare.
        </p>
    </footer>

</div>

</body>
</html>