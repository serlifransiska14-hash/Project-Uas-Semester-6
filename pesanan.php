<?php
session_start();

require_once "../config/database.php";

/* Hanya admin yang boleh membuka halaman ini */
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

/* Mengambil semua data pesanan */
$query_pesanan = mysqli_query(
    $koneksi,
    "SELECT * FROM pesanan
     ORDER BY id_pesanan DESC"
);

if (!$query_pesanan) {
    die(
        "Data pesanan gagal ditampilkan: " .
        mysqli_error($koneksi)
    );
}

/* Mengambil data dengan beberapa kemungkinan nama kolom */
function ambilData(
    array $data,
    array $daftarKolom,
    string $default = "-"
): string {
    foreach ($daftarKolom as $kolom) {
        if (
            isset($data[$kolom]) &&
            $data[$kolom] !== ""
        ) {
            return (string) $data[$kolom];
        }
    }

    return $default;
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

    <title>Kelola Pesanan - SherGlow</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: Arial, sans-serif;
            color: #34425b;
            background: #f3f6fb;
        }

        .container {
            width: 100%;
            max-width: 1300px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding: 25px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(45, 67, 105, 0.10);
        }

        .header h1 {
            margin: 0 0 7px;
            color: #30476d;
            font-size: 29px;
        }

        .header p {
            margin: 0;
            color: #7c8799;
        }

        .back-button {
            padding: 12px 17px;
            border-radius: 10px;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: #476b9d;
        }

        .table-box {
            overflow-x: auto;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(45, 67, 105, 0.10);
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            padding: 15px;
            color: #ffffff;
            text-align: left;
            font-size: 13px;
            background: #476b9d;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e6ebf2;
            color: #556176;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #f6f8fc;
        }

        .kode {
            color: #365987;
            font-weight: bold;
        }

        .harga {
            color: #2f6c61;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            color: #3c5e8b;
            font-size: 11px;
            font-weight: bold;
            background: #e8eef8;
        }

        .detail-button {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 9px;
            color: #ffffff;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            background: #4d9183;
        }

        .empty {
            padding: 60px 20px;
            text-align: center;
            color: #7c8799;
        }

        @media (max-width: 700px) {
            body {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .back-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>📦 Kelola Pesanan</h1>

            <p>
                Melihat pesanan yang dibuat oleh pelanggan.
            </p>
        </div>

        <a href="index.php" class="back-button">
            Kembali ke Dashboard
        </a>

    </div>

    <div class="table-box">

        <?php if (mysqli_num_rows($query_pesanan) > 0): ?>

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Total Harga</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $nomor = 1;

                    while (
                        $pesanan = mysqli_fetch_assoc(
                            $query_pesanan
                        )
                    ):
                    ?>

                        <?php
                        $id_pesanan = (int) (
                            $pesanan["id_pesanan"] ?? 0
                        );

                        $kode_pesanan = ambilData(
                            $pesanan,
                            [
                                "kode_pesanan",
                                "kode_order",
                                "id_pesanan"
                            ]
                        );

                        $nama_pelanggan = ambilData(
                            $pesanan,
                            [
                                "nama_penerima",
                                "nama_pelanggan",
                                "nama_user",
                                "nama"
                            ]
                        );

                        $telepon = ambilData(
                            $pesanan,
                            [
                                "no_telepon",
                                "nomor_telepon",
                                "telepon",
                                "phone"
                            ]
                        );

                        $alamat = ambilData(
                            $pesanan,
                            [
                                "alamat_pengiriman",
                                "alamat"
                            ]
                        );

                        $total_harga = ambilData(
                            $pesanan,
                            [
                                "total_harga",
                                "total_bayar",
                                "grand_total"
                            ],
                            "0"
                        );

                        $metode_bayar = ambilData(
                            $pesanan,
                            [
                                "metode_pembayaran",
                                "metode_bayar"
                            ]
                        );

                        $status = ambilData(
                            $pesanan,
                            [
                                "status_pesanan",
                                "status"
                            ],
                            "Menunggu"
                        );

                        $tanggal = ambilData(
                            $pesanan,
                            [
                                "created_at",
                                "tanggal_pesanan",
                                "tanggal"
                            ]
                        );
                        ?>

                        <tr>

                            <td>
                                <?= $nomor++; ?>
                            </td>

                            <td class="kode">
                                <?= htmlspecialchars($kode_pesanan); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($nama_pelanggan); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($telepon); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($alamat); ?>
                            </td>

                            <td class="harga">
                                Rp<?= number_format(
                                    (float) $total_harga,
                                    0,
                                    ",",
                                    "."
                                ); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($metode_bayar); ?>
                            </td>

                            <td>
                                <span class="status">
                                    <?= htmlspecialchars($status); ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($tanggal); ?>
                            </td>

                            <td>
                                <a
                                    href="detail-pesanan.php?id=<?= $id_pesanan; ?>"
                                    class="detail-button"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty">
                <h2>Belum Ada Pesanan</h2>

                <p>
                    Pesanan pelanggan akan muncul di halaman ini.
                </p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
```
