```php
<?php
session_start();

require_once "../config/database.php";

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

$id_pesanan = (int) ($_GET["id"] ?? 0);

if ($id_pesanan <= 0) {
    header("Location: pesanan.php");
    exit;
}

$query_pesanan = mysqli_prepare(
    $koneksi,
    "SELECT *
     FROM pesanan
     WHERE id_pesanan = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query_pesanan,
    "i",
    $id_pesanan
);

mysqli_stmt_execute($query_pesanan);

$hasil_pesanan = mysqli_stmt_get_result($query_pesanan);
$pesanan = mysqli_fetch_assoc($hasil_pesanan);

if (!$pesanan) {
    header("Location: pesanan.php");
    exit;
}

$query_detail = mysqli_prepare(
    $koneksi,
    "SELECT *
     FROM detail_pesanan
     WHERE id_pesanan = ?
     ORDER BY id_detail ASC"
);

mysqli_stmt_bind_param(
    $query_detail,
    "i",
    $id_pesanan
);

mysqli_stmt_execute($query_detail);

$hasil_detail = mysqli_stmt_get_result($query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Detail Pesanan SherGlow</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #30243a;
            background: #fff8fb;
        }

        .page {
            width: 100%;
            max-width: 950px;
            margin: auto;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .heading h1 {
            margin: 0 0 7px;
        }

        .heading p {
            margin: 0;
            color: #806d80;
        }

        .back-button {
            padding: 12px 18px;
            border-radius: 11px;
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            background: #3b2944;
        }

        .card {
            margin-bottom: 22px;
            padding: 25px;
            border-radius: 19px;
            background: #ffffff;
            box-shadow: 0 15px 35px rgba(80, 50, 78, 0.08);
        }

        .card h2 {
            margin-top: 0;
        }

        .information-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 25px;
        }

        .information-item span {
            display: block;
            margin-bottom: 5px;
            color: #806d80;
            font-size: 13px;
        }

        .information-item strong {
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #f0e2eb;
        }

        th {
            color: #ffffff;
            background: #3b2944;
        }

        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 2px solid #eadce7;
            font-size: 18px;
        }

        @media (max-width: 650px) {
            .heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .information-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<main class="page">

    <div class="heading">
        <div>
            <h1>Detail Pesanan</h1>

            <p>
                <?= htmlspecialchars(
                    $pesanan["kode_pesanan"]
                ); ?>
            </p>
        </div>

        <a href="pesanan.php" class="back-button">
            Kembali
        </a>
    </div>

    <section class="card">

        <h2>Informasi Pesanan</h2>

        <div class="information-grid">

            <div class="information-item">
                <span>Nama Penerima</span>

                <strong>
                    <?= htmlspecialchars(
                        $pesanan["nama_penerima"]
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Nomor Handphone</span>

                <strong>
                    <?= htmlspecialchars(
                        $pesanan["no_hp"]
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Metode Pembayaran</span>

                <strong>
                    <?= htmlspecialchars(
                        $pesanan["metode_pembayaran"]
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Status Pembayaran</span>

                <strong>
                    <?= htmlspecialchars(
                        $pesanan["status_pembayaran"]
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Status Pesanan</span>

                <strong>
                    <?= htmlspecialchars(
                        $pesanan["status_pesanan"]
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Tanggal Pesanan</span>

                <strong>
                    <?= date(
                        "d-m-Y H:i",
                        strtotime($pesanan["created_at"])
                    ); ?>
                </strong>
            </div>

            <div class="information-item">
                <span>Alamat Pengiriman</span>

                <strong>
                    <?= nl2br(
                        htmlspecialchars($pesanan["alamat"])
                    ); ?>
                </strong>
            </div>

        </div>

    </section>

    <section class="card">

        <h2>Produk yang Dipesan</h2>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                <?php if (
                    mysqli_num_rows($hasil_detail) > 0
                ): ?>

                    <?php while (
                        $detail = mysqli_fetch_assoc($hasil_detail)
                    ): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars(
                                    $detail["nama_produk"]
                                ); ?>
                            </td>

                            <td>
                                Rp<?= number_format(
                                    $detail["harga"],
                                    0,
                                    ",",
                                    "."
                                ); ?>
                            </td>

                            <td>
                                <?= (int) $detail["jumlah"]; ?>
                            </td>

                            <td>
                                Rp<?= number_format(
                                    $detail["subtotal"],
                                    0,
                                    ",",
                                    "."
                                ); ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">
                            Detail produk tidak tersedia.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

        <div class="total">
            <span>Total Pesanan</span>

            <strong>
                Rp<?= number_format(
                    $pesanan["total_harga"],
                    0,
                    ",",
                    "."
                ); ?>
            </strong>
        </div>

    </section>

</main>

</body>
</html>
```
