<?php
require_once "../config/database.php";

/* Menghitung jumlah produk */
$query_jumlah = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah_produk
     FROM produk_skincare"
);

if (!$query_jumlah) {
    die("Jumlah produk gagal dihitung: " . mysqli_error($koneksi));
}

$data_jumlah = mysqli_fetch_assoc($query_jumlah);
$jumlah_produk = (int) ($data_jumlah["jumlah_produk"] ?? 0);

/* Mengambil empat produk terbaru */
$query_produk = mysqli_query(
    $koneksi,
    "SELECT *
     FROM produk_skincare
     ORDER BY id_produk DESC
     LIMIT 4"
);

if (!$query_produk) {
    die("Data produk gagal ditampilkan: " . mysqli_error($koneksi));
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

    <title>SherGlow - Beranda</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #342640;
            background:
                linear-gradient(
                    180deg,
                    #fffafd 0%,
                    #fff7fb 55%,
                    #f6f0fb 100%
                );
        }

        a {
            color: inherit;
        }

        .customer-page {
            min-height: 100vh;
            overflow: hidden;
        }

        /* NAVBAR */

        .customer-header {
            width: 100%;
            min-height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 22px;
            padding: 12px 7%;
            border-bottom: 1px solid #efdce8;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 5px 25px rgba(81, 49, 79, 0.06);
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .customer-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .customer-logo {
            width: 46px;
            height: 46px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            color: #ffffff;
            font-size: 21px;
            font-weight: bold;
            background:
                linear-gradient(
                    135deg,
                    #d970a8,
                    #9362c9
                );
            box-shadow: 0 10px 22px rgba(165, 83, 163, 0.25);
        }

        .customer-brand h2 {
            margin: 0 0 3px;
            font-size: 21px;
        }

        .customer-brand p {
            margin: 0;
            color: #a18d9e;
            font-size: 10px;
        }

        .customer-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .customer-menu a {
            padding: 10px 13px;
            border-radius: 999px;
            color: #685968;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .customer-menu a:hover,
        .customer-menu a.active {
            color: #ac4378;
            background: #fae7f1;
        }

        .customer-logout {
            padding: 11px 19px;
            border-radius: 999px;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: #392b49;
            transition: 0.2s;
            flex-shrink: 0;
        }

        .customer-logout:hover {
            transform: translateY(-2px);
            background: #4d395e;
        }

        /* HERO */

        .hero-wrapper {
            padding: 35px 6% 20px;
        }

        .hero {
            width: 100%;
            max-width: 1240px;
            min-height: 520px;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            align-items: center;
            gap: 45px;
            margin: auto;
            padding: 58px 62px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 37px;
            background:
                linear-gradient(
                    135deg,
                    #ffedf6 0%,
                    #f0e8fc 100%
                );
            box-shadow: 0 28px 70px rgba(87, 55, 91, 0.14);
            position: relative;
            overflow: hidden;
        }

        .bubble {
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.35);
            box-shadow: inset 0 0 30px rgba(255, 255, 255, 0.55);
            position: absolute;
            animation: bubbleMove 7s ease-in-out infinite;
        }

        .bubble-one {
            width: 155px;
            height: 155px;
            top: -50px;
            left: 35%;
        }

        .bubble-two {
            width: 80px;
            height: 80px;
            left: 30px;
            bottom: 35px;
            animation-delay: 1s;
        }

        .bubble-three {
            width: 115px;
            height: 115px;
            top: 35px;
            right: 25px;
            animation-delay: 2s;
        }

        .bubble-four {
            width: 55px;
            height: 55px;
            right: 42%;
            bottom: 45px;
            animation-delay: 3s;
        }

        @keyframes bubbleMove {
            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-17px) scale(1.05);
            }
        }

        .hero-content {
            position: relative;
            z-index: 5;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            margin: 0 0 20px;
            padding: 9px 14px;
            border-radius: 999px;
            color: #a63f77;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.7px;
            background: rgba(255, 255, 255, 0.72);
            box-shadow: 0 8px 20px rgba(100, 59, 98, 0.08);
        }

        .hero-content h1 {
            max-width: 650px;
            margin: 0 0 21px;
            font-size: clamp(43px, 5vw, 67px);
            line-height: 1.05;
            letter-spacing: -2.6px;
            color: #342440;
        }

        .hero-highlight {
            color: #bd437d;
            position: relative;
            z-index: 1;
        }

        .hero-highlight::after {
            content: "";
            width: 100%;
            height: 13px;
            border-radius: 999px;
            background: rgba(234, 124, 176, 0.23);
            position: absolute;
            left: 0;
            bottom: 4px;
            z-index: -1;
        }

        .hero-description {
            max-width: 580px;
            margin: 0 0 30px;
            color: #756473;
            font-size: 16px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .primary-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 165px;
            padding: 14px 22px;
            border-radius: 14px;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            background:
                linear-gradient(
                    135deg,
                    #bb4d85,
                    #8d59bd
                );
            box-shadow: 0 13px 28px rgba(165, 75, 144, 0.27);
            transition: 0.25s;
        }

        .primary-button:hover {
            transform: translateY(-3px);
        }

        /* FOTO OWNER */

        .hero-visual {
            min-height: 410px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 5;
        }

        .hero-glow {
            width: 375px;
            height: 375px;
            border-radius: 50%;
            background:
                radial-gradient(
                    circle,
                    rgba(255, 255, 255, 0.98) 0%,
                    rgba(255, 244, 250, 0.84) 52%,
                    rgba(224, 199, 244, 0.72) 100%
                );
            box-shadow:
                0 28px 60px rgba(125, 72, 129, 0.16),
                inset 0 0 75px rgba(255, 255, 255, 0.88);
            position: absolute;
        }

        .owner-photo {
            width: 315px;
            height: 395px;
            padding: 11px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 48% 48% 43% 43%;
            background: rgba(255, 255, 255, 0.58);
            box-shadow: 0 28px 48px rgba(91, 53, 87, 0.18);
            position: relative;
            z-index: 4;
            animation: ownerMove 4.8s ease-in-out infinite;
        }

        .owner-photo img {
            width: 100%;
            height: 100%;
            display: block;
            border-radius: 48% 48% 43% 43%;
            object-fit: cover;
            object-position: center top;
        }

        @keyframes ownerMove {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-14px);
            }
        }

        .floating-info {
            min-width: 155px;
            padding: 14px 16px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 17px;
            background: rgba(255, 255, 255, 0.84);
            box-shadow: 0 15px 35px rgba(80, 47, 78, 0.13);
            backdrop-filter: blur(12px);
            position: absolute;
            z-index: 7;
            animation: infoMove 5s ease-in-out infinite;
        }

        .floating-info strong {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .floating-info span {
            color: #998596;
            font-size: 11px;
        }

        .info-one {
            left: -5px;
            top: 70px;
        }

        .info-two {
            right: -5px;
            bottom: 65px;
            animation-delay: 1.5s;
        }

        @keyframes infoMove {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* STATISTIK */

        .statistics {
            width: 100%;
            max-width: 1180px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 19px;
            margin: 27px auto 0;
            padding: 0 28px;
        }

        .stat-card {
            padding: 27px 20px;
            border: 1px solid rgba(234, 210, 225, 0.78);
            border-radius: 23px;
            text-align: center;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 17px 40px rgba(82, 51, 82, 0.08);
            transition: 0.25s;
        }

        .stat-card:hover {
            transform: translateY(-7px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 13px;
            border-radius: 16px;
            font-size: 22px;
            background:
                linear-gradient(
                    135deg,
                    #fae4f0,
                    #eee5fb
                );
        }

        .stat-card strong {
            display: block;
            margin-bottom: 7px;
            color: #ad4178;
            font-size: 30px;
        }

        .stat-card span {
            color: #7c697a;
            font-size: 13px;
        }

        /* SECTION PRODUK */

        .home-section {
            width: 100%;
            max-width: 1240px;
            margin: auto;
            padding: 75px 28px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            margin-bottom: 30px;
        }

        .section-label {
            margin: 0 0 9px;
            color: #b23f78;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            margin: 0;
            font-size: clamp(29px, 4vw, 39px);
        }

        .section-description {
            max-width: 570px;
            margin: 11px 0 0;
            color: #857383;
            line-height: 1.7;
        }

        .section-link {
            color: #aa4277;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            min-width: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(236, 212, 227, 0.88);
            border-radius: 27px;
            background: #ffffff;
            box-shadow: 0 16px 38px rgba(81, 50, 81, 0.08);
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 26px 48px rgba(81, 50, 81, 0.15);
        }

        .product-image {
            width: 100%;
            height: 260px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 22px;
            background:
                linear-gradient(
                    145deg,
                    #fff1f8,
                    #f2eafb
                );
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            transition: 0.35s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.07) translateY(-5px);
        }

        .product-category {
            padding: 7px 11px;
            border-radius: 999px;
            color: #a53d72;
            font-size: 10px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.92);
            position: absolute;
            top: 15px;
            left: 15px;
        }

        .no-image {
            width: 100px;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 28px;
            color: #a94377;
            font-size: 38px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.8);
        }

        .product-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 22px;
        }

        .product-brand {
            margin: 0 0 9px;
            color: #b04c7f;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .product-content h3 {
            min-height: 46px;
            margin: 0 0 10px;
            font-size: 18px;
            line-height: 1.35;
        }

        .product-skin {
            margin: 0 0 10px;
            color: #857383;
            font-size: 12px;
        }

        .product-description {
            display: -webkit-box;
            margin: 0 0 19px;
            overflow: hidden;
            color: #887685;
            font-size: 12px;
            line-height: 1.65;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            margin-top: auto;
            padding-top: 17px;
            border-top: 1px solid #f1e4ec;
        }

        .product-footer small {
            display: block;
            margin-bottom: 5px;
            color: #9b8999;
            font-size: 10px;
        }

        .product-price {
            color: #ae3f77;
            font-size: 17px;
        }

        .detail-button {
            padding: 10px 14px;
            border-radius: 11px;
            color: #ffffff;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            background: #3b2c49;
            transition: 0.2s;
        }

        .detail-button:hover {
            background: #a74779;
        }

        /* PROMO */

        .promo-banner {
            width: calc(100% - 56px);
            max-width: 1184px;
            min-height: 315px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 35px;
            margin: 10px auto 65px;
            padding: 45px 55px;
            border-radius: 33px;
            color: #ffffff;
            background:
                linear-gradient(
                    135deg,
                    #aa4178,
                    #8055b1
                );
            box-shadow: 0 28px 62px rgba(116, 64, 122, 0.23);
            position: relative;
            overflow: hidden;
        }

        .promo-banner::before,
        .promo-banner::after {
            content: "";
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.11);
            position: absolute;
        }

        .promo-banner::before {
            width: 270px;
            height: 270px;
            top: -100px;
            right: -70px;
        }

        .promo-banner::after {
            width: 140px;
            height: 140px;
            bottom: -75px;
            left: 45%;
        }

        .promo-content {
            position: relative;
            z-index: 3;
        }

        .promo-label {
            margin: 0 0 13px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            opacity: 0.84;
        }

        .promo-content h2 {
            max-width: 610px;
            margin: 0 0 17px;
            font-size: clamp(31px, 4vw, 47px);
            line-height: 1.1;
        }

        .promo-description {
            max-width: 550px;
            margin: 0 0 25px;
            line-height: 1.7;
            opacity: 0.87;
        }

        .promo-button {
            display: inline-flex;
            padding: 13px 20px;
            border-radius: 13px;
            color: #913c69;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: #ffffff;
            transition: 0.2s;
        }

        .promo-button:hover {
            transform: translateY(-3px);
        }

        .promo-art {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 3;
        }

        .promo-circle {
            width: 225px;
            height: 225px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 50%;
            font-size: 86px;
            background: rgba(255, 255, 255, 0.13);
            animation: ownerMove 5s ease-in-out infinite;
        }

        /* KEUNGGULAN */

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .benefit-card {
            padding: 27px 22px;
            border: 1px solid rgba(234, 210, 225, 0.8);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 15px 36px rgba(80, 49, 80, 0.07);
            transition: 0.25s;
        }

        .benefit-card:hover {
            transform: translateY(-7px);
        }

        .benefit-icon {
            width: 52px;
            height: 52px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 17px;
            border-radius: 17px;
            font-size: 23px;
            background:
                linear-gradient(
                    135deg,
                    #fbe5f0,
                    #eee6fa
                );
        }

        .benefit-card h3 {
            margin: 0 0 9px;
            font-size: 16px;
        }

        .benefit-card p {
            margin: 0;
            color: #877585;
            font-size: 13px;
            line-height: 1.65;
        }

        /* FOOTER */

        .customer-footer {
            margin-top: 60px;
            padding: 34px 20px;
            color: rgba(255, 255, 255, 0.88);
            text-align: center;
            background:
                linear-gradient(
                    135deg,
                    #31243e,
                    #44304f
                );
        }

        .customer-footer p {
            margin: 0;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1080px) {
            .customer-header {
                flex-wrap: wrap;
                padding: 12px 4%;
            }

            .customer-menu {
                width: 100%;
                order: 3;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-content {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .benefit-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 760px) {
            .hero-wrapper {
                padding: 20px 12px;
            }

            .hero {
                min-height: auto;
                padding: 42px 22px;
                border-radius: 27px;
            }

            .hero-content h1 {
                font-size: 42px;
                letter-spacing: -1.8px;
            }

            .statistics {
                grid-template-columns: 1fr;
                padding: 0 14px;
            }

            .home-section {
                padding: 55px 15px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .promo-banner {
                width: calc(100% - 28px);
                grid-template-columns: 1fr;
                padding: 38px 25px;
                text-align: center;
            }

            .promo-content {
                display: flex;
                flex-direction: column;
                align-items: center;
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

            .hero-content h1 {
                font-size: 36px;
            }

            .hero-actions {
                width: 100%;
            }

            .primary-button {
                width: 100%;
            }

            .hero-visual {
                min-height: 340px;
            }

            .hero-glow {
                width: 285px;
                height: 285px;
            }

            .owner-photo {
                width: 235px;
                height: 305px;
            }

            .floating-info {
                min-width: 125px;
                padding: 11px 12px;
            }

            .product-grid,
            .benefit-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php if (
    isset($_GET["preview"]) &&
    $_GET["preview"] === "admin" &&
    isset($_SESSION["role"]) &&
    $_SESSION["role"] === "admin"
): ?>

    <div class="admin-preview-bar">

        <span>
            👁 Anda sedang melihat tampilan website pengguna
        </span>

        <a href="../admin/index.php">
            Kembali ke Dashboard Admin
        </a>

    </div>

<?php endif; ?>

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

            <a href="index.php" class="active">
                Beranda
            </a>

            <a href="katalog.php">
                Produk
            </a>

            <a href="keranjang.php">
                Keranjang
            </a>

            <a href="riwayat.php">
                Riwayat
            </a>

            <a href="tentang.php">
                Tentang Kami
            </a>

            <a href="profil.php">
                Profil
            </a>

        </nav>

        <a
            href="../auth/logout.php"
            class="customer-logout"
        >
            Logout
        </a>

    </header>

    <main>

        <section class="hero-wrapper">

            <div class="hero">

                <div class="bubble bubble-one"></div>
                <div class="bubble bubble-two"></div>
                <div class="bubble bubble-three"></div>
                <div class="bubble bubble-four"></div>

                <div class="hero-content">

                    <p class="hero-label">
                        ✦ Selamat Datang di SherGlow
                    </p>

                    <h1>
                        Temukan Rahasia
                        <span class="hero-highlight">
                            Kulit Glowing
                        </span>
                        Bersama SherGlow
                    </h1>

                    <p class="hero-description">
                        Temukan informasi produk skincare berdasarkan
                        jenis kulit, harga, merek, dan manfaat produk
                        agar kamu lebih mudah memilih perawatan yang tepat.
                    </p>

                    <div class="hero-actions">

                        <a
                            href="katalog.php"
                            class="primary-button"
                        >
                            Lihat Produk&nbsp; →
                        </a>

                    </div>

                </div>

                <div class="hero-visual">

                    <div class="hero-glow"></div>

                    <div class="floating-info info-one">
                        <strong>✨ Healthy Glow</strong>
                        <span>Perawatan untuk kulit sehat</span>
                    </div>

                    <div class="owner-photo">

                        <img
                            src="../assets/img/produk/owner-sherglow.jpg"
                            alt="Owner SherGlow"
                        >

                    </div>

                    <div class="floating-info info-two">
                        <strong>♡ Beauty Choice</strong>
                        <span>Produk skincare pilihan</span>
                    </div>

                </div>

            </div>

        </section>

        <section class="statistics">

            <div class="stat-card">

                <div class="stat-icon">
                    🧴
                </div>

                <strong>
                    <?= $jumlah_produk; ?>
                </strong>

                <span>Produk Skincare</span>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    🔍
                </div>

                <strong>Mudah</strong>

                <span>Pencarian Produk</span>

            </div>

            <div class="stat-card">

                <div class="stat-icon">
                    ♡
                </div>

                <strong>100%</strong>

                <span>Informasi Mudah Diakses</span>

            </div>

        </section>

        <section class="home-section">

            <div class="section-heading">

                <div>

                    <p class="section-label">
                        Produk Terbaru
                    </p>

                    <h2>
                        Rekomendasi Produk SherGlow
                    </h2>

                    <p class="section-description">
                        Pilihan produk terbaru untuk melengkapi
                        rutinitas perawatan kulitmu setiap hari.
                    </p>

                </div>

                <a
                    href="katalog.php"
                    class="section-link"
                >
                    Lihat Semua Produk →
                </a>

            </div>

            <div class="product-grid">

                <?php if (
                    mysqli_num_rows($query_produk) > 0
                ): ?>

                    <?php while (
                        $produk = mysqli_fetch_assoc($query_produk)
                    ): ?>

                        <article class="product-card">

                            <div class="product-image">

                                <div class="product-category">
                                    <?= htmlspecialchars(
                                        $produk["kategori"]
                                    ); ?>
                                </div>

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

                                    <div class="no-image">
                                        <?= strtoupper(
                                            substr(
                                                $produk["nama_produk"],
                                                0,
                                                1
                                            )
                                        ); ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="product-content">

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

                                <div class="product-footer">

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
                                        class="detail-button"
                                    >
                                        Lihat Detail
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>
                        Produk belum tersedia.
                    </p>

                <?php endif; ?>

            </div>

        </section>

        <section class="promo-banner">

            <div class="promo-content">

                <p class="promo-label">
                    Glow Everyday
                </p>

                <h2>
                    Perawatan Kulit Lebih Mudah dan Menyenangkan
                </h2>

                <p class="promo-description">
                    Jelajahi produk skincare SherGlow dan temukan
                    produk yang sesuai dengan kebutuhan serta
                    kondisi kulitmu.
                </p>

                <a
                    href="katalog.php"
                    class="promo-button"
                >
                    Belanja Sekarang
                </a>

            </div>

            <div class="promo-art">

                <div class="promo-circle">
                    ✨
                </div>

            </div>

        </section>

        <section class="home-section">

            <div class="section-heading">

                <div>

                    <p class="section-label">
                        Why SherGlow
                    </p>

                    <h2>
                        Kenapa Memilih SherGlow?
                    </h2>

                    <p class="section-description">
                        SherGlow membantu proses mencari dan memahami
                        informasi produk skincare menjadi lebih praktis.
                    </p>

                </div>

            </div>

            <div class="benefit-grid">

                <article class="benefit-card">

                    <div class="benefit-icon">
                        🔍
                    </div>

                    <h3>Pencarian Lebih Mudah</h3>

                    <p>
                        Gunakan halaman produk untuk menemukan
                        skincare berdasarkan nama atau merek.
                    </p>

                </article>

                <article class="benefit-card">

                    <div class="benefit-icon">
                        ✨
                    </div>

                    <h3>Informasi Lengkap</h3>

                    <p>
                        Tersedia informasi merek, harga, jenis kulit,
                        kategori, dan deskripsi produk.
                    </p>

                </article>

                <article class="benefit-card">

                    <div class="benefit-icon">
                        🫧
                    </div>

                    <h3>Tampilan Nyaman</h3>

                    <p>
                        Desain yang bersih membuat informasi produk
                        lebih nyaman untuk dibaca.
                    </p>

                </article>

                <article class="benefit-card">

                    <div class="benefit-icon">
                        🛒
                    </div>

                    <h3>Belanja Praktis</h3>

                    <p>
                        Produk dapat dimasukkan ke keranjang dan
                        dilanjutkan ke proses pembelian.
                    </p>

                </article>

            </div>

        </section>

    </main>

    <footer class="customer-footer">

        <p>
            &copy; 2026 SherGlow.
            Sistem Informasi Katalog Produk Skincare.
        </p>

    </footer>

</div>

</body>
</html>
```
