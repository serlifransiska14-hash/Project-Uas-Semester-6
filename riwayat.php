<?php
session_start();

$riwayat_manual = $_SESSION["riwayat_manual"] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>SherGlow - Riwayat Produk</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>
        body {
            background: #fff9fc;
        }

        .history-page {
            width: 90%;
            max-width: 1000px;
            margin: 45px auto;
        }

        .history-heading {
            margin-bottom: 28px;
        }

        .history-heading h1 {
            color: #30243a;
            margin-bottom: 8px;
        }

        .history-heading p {
            color: #806d80;
        }

        .history-success {
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 13px;
            color: #7d365a;
            background: #fce7f1;
        }

        .history-list {
            display: grid;
            gap: 18px;
        }

        .history-card {
            padding: 22px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
            border: 1px solid #f0dce8;
            border-radius: 20px;
            background: white;
            box-shadow: 0 12px 30px rgba(88, 55, 83, 0.08);
        }

        .history-card h2 {
            color: #30243a;
            margin-bottom: 8px;
        }

        .history-card p {
            color: #806d80;
            margin-bottom: 6px;
        }

        .history-status {
            padding: 9px 14px;
            border-radius: 999px;
            color: #a64675;
            font-size: 13px;
            font-weight: bold;
            background: #fce8f2;
        }

        .history-empty {
            padding: 50px;
            text-align: center;
            border-radius: 22px;
            background: white;
        }

        .history-back {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            border-radius: 13px;
            color: white;
            text-decoration: none;
            background: #3b2944;
        }
    </style>
</head>

<body>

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
        <a href="kategori.php">Kategori</a>
        <a href="keranjang.php">Keranjang</a>
        <a href="riwayat.php" class="active">Riwayat</a>
        <a href="tentang.php">Tentang Kami</a>
        <a href="profil.php">Profil</a>
    </nav>

    <a href="../auth/logout.php" class="customer-logout">
        Logout
    </a>

</header>

<main class="history-page">

    <div class="history-heading">
        <h1>Riwayat Permintaan Produk</h1>

        <p>
            Daftar produk manual yang pernah kamu tambahkan.
        </p>
    </div>

    <?php if (isset($_GET["pesan"])): ?>
        <div class="history-success">
            Produk manual berhasil ditambahkan.
        </div>
    <?php endif; ?>

    <?php if (!empty($riwayat_manual)): ?>

        <section class="history-list">

            <?php foreach (array_reverse($riwayat_manual) as $produk): ?>

                <article class="history-card">

                    <div>
                        <h2>
                            <?= htmlspecialchars($produk["nama_produk"]); ?>
                        </h2>

                        <p>
                            Jumlah:
                            <strong>
                                <?= (int) $produk["jumlah"]; ?>
                            </strong>
                        </p>

                        <p>
                            Catatan:
                            <?= htmlspecialchars(
                                $produk["catatan"] !== ""
                                    ? $produk["catatan"]
                                    : "Tidak ada catatan."
                            ); ?>
                        </p>

                        <p>
                            Tanggal:
                            <?= htmlspecialchars(
                                $produk["tanggal"] ?? "-"
                            ); ?>
                        </p>
                    </div>

                    <span class="history-status">
                        Menunggu Konfirmasi
                    </span>

                </article>

            <?php endforeach; ?>

        </section>

    <?php else: ?>

        <section class="history-empty">
            <h2>Belum ada riwayat produk</h2>

            <p>
                Tambahkan produk manual terlebih dahulu.
            </p>
        </section>

    <?php endif; ?>

    <a href="keranjang.php" class="history-back">
        Kembali ke Keranjang
    </a>

</main>

</div>

</body>
</html>