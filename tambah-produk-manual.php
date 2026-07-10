<?php
session_start();

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_produk = trim($_POST["nama_produk"] ?? "");
    $jumlah = (int) ($_POST["jumlah"] ?? 1);
    $catatan = trim($_POST["catatan"] ?? "");

    if ($nama_produk === "") {
        $pesan_error = "Nama produk wajib diisi.";
    } else {
        if ($jumlah < 1) {
            $jumlah = 1;
        }

        if (!isset($_SESSION["keranjang_manual"])) {
            $_SESSION["keranjang_manual"] = [];
        }

       $produk_manual = [
    "id_manual" => uniqid("manual_"),
    "nama_produk" => $nama_produk,
    "jumlah" => $jumlah,
    "catatan" => $catatan,
    "tanggal" => date("d-m-Y H:i")
];

$_SESSION["keranjang_manual"][] = $produk_manual;

if (!isset($_SESSION["riwayat_manual"])) {
    $_SESSION["riwayat_manual"] = [];
}

$_SESSION["riwayat_manual"][] = $produk_manual;

header("Location: riwayat.php?pesan=tambah");
exit;

    } // penutup else nama produk
} // penutup if REQUEST_METHOD
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tambah Produk Manual</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>
        .manual-page {
            max-width: 650px;
            margin: 60px auto;
            padding: 35px;
            border-radius: 25px;
            background: #ffffff;
            box-shadow: 0 18px 45px rgba(91, 56, 86, 0.12);
        }

        .manual-page h1 {
            margin-bottom: 10px;
            color: #30243a;
        }

        .manual-page > p {
            margin-bottom: 25px;
            color: #806d80;
            line-height: 1.6;
        }

        .manual-form-group {
            margin-bottom: 18px;
        }

        .manual-form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #4b3a4f;
        }

        .manual-form-group input,
        .manual-form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ead6e5;
            border-radius: 13px;
            outline: none;
            font-size: 14px;
        }

        .manual-form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .manual-form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .manual-submit {
            padding: 13px 22px;
            border: none;
            border-radius: 13px;
            cursor: pointer;
            color: #ffffff;
            font-weight: bold;
            background: #3b2944;
        }

        .manual-back {
            padding: 13px 22px;
            border-radius: 13px;
            color: #a74776;
            text-decoration: none;
            background: #faeaf2;
        }

        .manual-error {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 12px;
            color: #b33458;
            background: #ffe7ee;
        }
    </style>
</head>

<body>

    <main class="manual-page">
        <h1>Tambah Produk Manual</h1>

        <p>
            Ketik produk skincare yang belum tersedia di katalog SherGlow.
        </p>

        <?php if ($pesan_error !== ""): ?>
            <div class="manual-error">
                <?= htmlspecialchars($pesan_error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="manual-form-group">
                <label for="nama_produk">Nama Produk</label>

                <input
                    type="text"
                    id="nama_produk"
                    name="nama_produk"
                    placeholder="Contoh: Toner untuk kulit berminyak"
                    required
                >
            </div>

            <div class="manual-form-group">
                <label for="jumlah">Jumlah</label>

                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    value="1"
                    required
                >
            </div>

            <div class="manual-form-group">
                <label for="catatan">Catatan Produk</label>

                <textarea
                    id="catatan"
                    name="catatan"
                    placeholder="Contoh: Merek bebas, maksimal harga Rp100.000"
                ></textarea>
            </div>

            <div class="manual-form-actions">
                <button type="submit" class="manual-submit">
                    Tambahkan ke Keranjang
                </button>

                <a href="keranjang.php" class="manual-back">
                    Kembali
                </a>
            </div>

        </form>
    </main>

</body>
</html>