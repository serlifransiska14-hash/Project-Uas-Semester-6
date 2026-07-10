<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$keranjang = $_SESSION["keranjang"] ?? [];
$daftar_produk = [];
$total_harga = 0;

if (empty($keranjang)) {
    header("Location: keranjang.php");
    exit;
}

$id_produk = array_map("intval", array_keys($keranjang));
$daftar_id = implode(",", $id_produk);

$query = mysqli_query(
    $koneksi,
    "SELECT id_produk, nama_produk, harga, gambar
     FROM produk_skincare
     WHERE id_produk IN ($daftar_id)"
);

if (!$query) {
    die("Data checkout gagal ditampilkan: " . mysqli_error($koneksi));
}

while ($produk = mysqli_fetch_assoc($query)) {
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>SherGlow - Checkout</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>
        body {
            background: #fff8fb;
        }

        .checkout-page {
            width: 90%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .checkout-heading {
            margin-bottom: 28px;
        }

        .checkout-heading h1 {
            margin-bottom: 8px;
            color: #30243a;
        }

        .checkout-heading p {
            color: #806d80;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 25px;
            align-items: start;
        }

        .checkout-form,
        .checkout-summary {
            padding: 28px;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 15px 40px rgba(80, 50, 78, 0.09);
        }

        .checkout-form h2,
        .checkout-summary h2 {
            margin-bottom: 20px;
            color: #30243a;
        }

        .checkout-group {
            margin-bottom: 18px;
        }

        .checkout-group label {
            display: block;
            margin-bottom: 8px;
            color: #4b3a4f;
            font-weight: bold;
        }

        .checkout-group input,
        .checkout-group textarea,
        .checkout-group select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ead6e5;
            border-radius: 13px;
            outline: none;
            font-size: 14px;
            box-sizing: border-box;
        }

        .checkout-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .checkout-product {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #f0e3eb;
        }

        .checkout-product p {
            margin-top: 5px;
            color: #806d80;
            font-size: 13px;
        }

        .checkout-total {
            display: flex;
            justify-content: space-between;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 2px solid #eadce7;
            font-size: 19px;
            color: #30243a;
        }

        .pay-button {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: none;
            border-radius: 14px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            background: #3b2944;
        }

        .back-cart {
            display: block;
            margin-top: 14px;
            color: #a74776;
            text-align: center;
            text-decoration: none;
        }

        @media (max-width: 800px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<main class="checkout-page">

    <div class="checkout-heading">
        <h1>Checkout SherGlow</h1>

        <p>
            Lengkapi data penerima dan pilih metode pembayaran.
        </p>
    </div>

    <form
        action="proses-pembayaran.php"
        method="POST"
        class="checkout-layout"
    >

        <section class="checkout-form">

            <h2>Informasi Penerima</h2>

            <div class="checkout-group">
                <label for="nama_penerima">
                    Nama Penerima
                </label>

                <input
                    type="text"
                    id="nama_penerima"
                    name="nama_penerima"
                    value="<?= htmlspecialchars(
                        $_SESSION["nama"] ?? ""
                    ); ?>"
                    required
                >
            </div>

            <div class="checkout-group">
                <label for="no_hp">
                    Nomor Handphone
                </label>

                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    placeholder="Contoh: 081234567890"
                    required
                >
            </div>

            <div class="checkout-group">
                <label for="alamat">
                    Alamat Pengiriman
                </label>

                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    required
                ></textarea>
            </div>

            <div class="checkout-group">
                <label for="metode_pembayaran">
                    Metode Pembayaran
                </label>

                <select
                    id="metode_pembayaran"
                    name="metode_pembayaran"
                    required
                >
                    <option value="">
                        Pilih metode pembayaran
                    </option>

                    <option value="Transfer Bank">
                        Transfer Bank
                    </option>

                    <option value="E-Wallet">
                        E-Wallet
                    </option>

                    <option value="COD">
                        COD
                    </option>
                </select>
            </div>

        </section>

        <aside class="checkout-summary">

            <h2>Ringkasan Pesanan</h2>

            <?php foreach ($daftar_produk as $produk): ?>

                <div class="checkout-product">

                    <div>
                        <strong>
                            <?= htmlspecialchars(
                                $produk["nama_produk"]
                            ); ?>
                        </strong>

                        <p>
                            <?= (int) $produk["jumlah"]; ?>
                            ×
                            Rp<?= number_format(
                                $produk["harga"],
                                0,
                                ",",
                                "."
                            ); ?>
                        </p>
                    </div>

                    <strong>
                        Rp<?= number_format(
                            $produk["subtotal"],
                            0,
                            ",",
                            "."
                        ); ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div class="checkout-total">
                <span>Total Pembayaran</span>

                <strong>
                    Rp<?= number_format(
                        $total_harga,
                        0,
                        ",",
                        "."
                    ); ?>
                </strong>
            </div>

            <button type="submit" class="pay-button">
                Bayar Sekarang
            </button>

            <a href="keranjang.php" class="back-cart">
                Kembali ke Keranjang
            </a>

        </aside>

    </form>

</main>

</body>
</html>