<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_pesanan = (int) ($_GET["id"] ?? 0);
$id_user = (int) $_SESSION["user_id"];

$query = mysqli_prepare(
    $koneksi,
    "SELECT *
     FROM pesanan
     WHERE id_pesanan = ?
     AND id_user = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query,
    "ii",
    $id_pesanan,
    $id_user
);

mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$pesanan = mysqli_fetch_assoc($hasil);

if (!$pesanan) {
    header("Location: index.php");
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

    <title>Pembayaran Berhasil</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: linear-gradient(
                135deg,
                #fff3f8,
                #eee8fa
            );
        }

        .success-card {
            width: 100%;
            max-width: 570px;
            padding: 42px;
            text-align: center;
            border-radius: 28px;
            background: #ffffff;
            box-shadow: 0 20px 60px rgba(76, 49, 79, 0.14);
        }

        .success-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            font-size: 42px;
            background: #4caf78;
        }

        .success-card h1 {
            margin-bottom: 10px;
            color: #30243a;
        }

        .success-description {
            margin-bottom: 28px;
            color: #806d80;
            line-height: 1.6;
        }

        .success-detail {
            margin-bottom: 25px;
            padding: 20px;
            text-align: left;
            border-radius: 18px;
            background: #fff7fb;
        }

        .success-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 13px;
        }

        .success-row:last-child {
            margin-bottom: 0;
        }

        .success-row span {
            color: #806d80;
        }

        .success-row strong {
            color: #30243a;
            text-align: right;
        }

        .success-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .success-primary,
        .success-secondary {
            padding: 13px 20px;
            border-radius: 13px;
            text-decoration: none;
            font-weight: bold;
        }

        .success-primary {
            color: white;
            background: #3b2944;
        }

        .success-secondary {
            color: #a74776;
            background: #fbe8f2;
        }
    </style>
</head>

<body>

<section class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>Pembayaran Berhasil</h1>

    <p class="success-description">
        Terima kasih. Pesananmu telah berhasil dibuat
        dan sedang diproses oleh SherGlow.
    </p>

    <div class="success-detail">

        <div class="success-row">
            <span>Kode pesanan</span>

            <strong>
                <?= htmlspecialchars(
                    $pesanan["kode_pesanan"]
                ); ?>
            </strong>
        </div>

        <div class="success-row">
            <span>Metode pembayaran</span>

            <strong>
                <?= htmlspecialchars(
                    $pesanan["metode_pembayaran"]
                ); ?>
            </strong>
        </div>

        <div class="success-row">
            <span>Status pembayaran</span>

            <strong>
                <?= htmlspecialchars(
                    $pesanan["status_pembayaran"]
                ); ?>
            </strong>
        </div>

        <div class="success-row">
            <span>Total pembayaran</span>

            <strong>
                Rp<?= number_format(
                    $pesanan["total_harga"],
                    0,
                    ",",
                    "."
                ); ?>
            </strong>
        </div>

    </div>

    <div class="success-actions">
        <a href="katalog.php" class="success-primary">
            Belanja Lagi
        </a>

        <a href="index.php" class="success-secondary">
            Kembali ke Beranda
        </a>
    </div>

</section>

</body>
</html>