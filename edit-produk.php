<?php
session_start();

require_once "../config/database.php";

/* Memastikan hanya admin yang bisa membuka halaman */
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

/* Mengambil ID produk dari URL */
$id_produk = (int) ($_GET["id"] ?? 0);
$pesan_error = "";

if ($id_produk <= 0) {
    header("Location: produk.php");
    exit;
}

/* Mengambil data produk yang akan diedit */
$query_produk = mysqli_prepare(
    $koneksi,
    "SELECT *
     FROM produk_skincare
     WHERE id_produk = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query_produk,
    "i",
    $id_produk
);

mysqli_stmt_execute($query_produk);

$hasil_produk = mysqli_stmt_get_result($query_produk);
$produk = mysqli_fetch_assoc($hasil_produk);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

/* Proses ketika tombol Simpan Perubahan ditekan */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_produk = trim($_POST["nama_produk"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $merek = trim($_POST["merek"] ?? "");
    $harga = (float) ($_POST["harga"] ?? 0);
    $jenis_kulit = trim($_POST["jenis_kulit"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    /* Tetap memakai gambar lama */
    $nama_gambar = $produk["gambar"] ?? "";

    if (
        $nama_produk === "" ||
        $kategori === "" ||
        $merek === "" ||
        $harga <= 0 ||
        $jenis_kulit === "" ||
        $deskripsi === ""
    ) {
        $pesan_error = "Semua data produk wajib diisi.";
    }

    /* Mengganti foto jika admin memilih foto baru */
    if (
        $pesan_error === "" &&
        isset($_FILES["gambar"]) &&
        $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES["gambar"]["error"] !== UPLOAD_ERR_OK) {
            $pesan_error = "Foto produk gagal diunggah.";
        } else {
            $nama_asli = $_FILES["gambar"]["name"];

            $ekstensi = strtolower(
                pathinfo($nama_asli, PATHINFO_EXTENSION)
            );

            $ekstensi_diizinkan = [
                "jpg",
                "jpeg",
                "png",
                "webp"
            ];

            if (!in_array($ekstensi, $ekstensi_diizinkan, true)) {
                $pesan_error =
                    "Format foto harus JPG, JPEG, PNG, atau WEBP.";
            } elseif ($_FILES["gambar"]["size"] > 3 * 1024 * 1024) {
                $pesan_error = "Ukuran foto maksimal 3 MB.";
            } else {
                $nama_gambar_baru =
                    uniqid("produk_", true) . "." . $ekstensi;

                $lokasi_tujuan =
                    __DIR__ .
                    "/../assets/img/produk/" .
                    $nama_gambar_baru;

                if (
                    move_uploaded_file(
                        $_FILES["gambar"]["tmp_name"],
                        $lokasi_tujuan
                    )
                ) {
                    $nama_gambar = $nama_gambar_baru;
                } else {
                    $pesan_error = "Foto produk gagal disimpan.";
                }
            }
        }
    }

    /* Memperbarui data produk */
    if ($pesan_error === "") {
        $query_update = mysqli_prepare(
            $koneksi,
            "UPDATE produk_skincare
             SET nama_produk = ?,
                 kategori = ?,
                 merek = ?,
                 harga = ?,
                 jenis_kulit = ?,
                 deskripsi = ?,
                 gambar = ?
             WHERE id_produk = ?"
        );

        if (!$query_update) {
            $pesan_error =
                "Query gagal: " . mysqli_error($koneksi);
        } else {
            mysqli_stmt_bind_param(
                $query_update,
                "sssdsssi",
                $nama_produk,
                $kategori,
                $merek,
                $harga,
                $jenis_kulit,
                $deskripsi,
                $nama_gambar,
                $id_produk
            );

            if (mysqli_stmt_execute($query_update)) {
                header("Location: produk.php?pesan=edit");
                exit;
            }

            $pesan_error =
                "Produk gagal diperbarui: " .
                mysqli_stmt_error($query_update);
        }
    }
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

    <title>Edit Produk SherGlow</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #30243a;
            background: #fff8fb;
        }

        .edit-card {
            width: 100%;
            max-width: 700px;
            margin: auto;
            padding: 32px;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 18px 45px rgba(80, 50, 78, 0.12);
        }

        .edit-card h1 {
            margin: 0 0 8px;
        }

        .edit-description {
            margin: 0 0 25px;
            color: #806d80;
        }

        .error-message {
            margin-bottom: 20px;
            padding: 13px 15px;
            border-radius: 12px;
            color: #b33458;
            background: #ffe7ee;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .input-group input,
        .input-group textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ead6e5;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
        }

        .input-group input:focus,
        .input-group textarea:focus {
            border-color: #c9749f;
            box-shadow: 0 0 0 4px rgba(201, 116, 159, 0.12);
        }

        .input-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .current-image {
            width: 160px;
            height: 160px;
            display: block;
            margin-bottom: 12px;
            padding: 10px;
            object-fit: contain;
            border-radius: 16px;
            background: #fbeef5;
        }

        .image-note {
            margin: 8px 0 0;
            color: #806d80;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .save-button,
        .back-button {
            padding: 13px 20px;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .save-button {
            color: #ffffff;
            background: #3b2944;
        }

        .back-button {
            color: #a74776;
            background: #fbe8f2;
        }
    </style>
</head>

<body>

<div class="edit-card">

    <h1>Edit Produk</h1>

    <p class="edit-description">
        Perbarui informasi produk SherGlow.
    </p>

    <?php if ($pesan_error !== ""): ?>
        <div class="error-message">
            <?= htmlspecialchars($pesan_error); ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        enctype="multipart/form-data"
    >

        <div class="input-group">
            <label for="nama_produk">
                Nama Produk
            </label>

            <input
                type="text"
                id="nama_produk"
                name="nama_produk"
                value="<?= htmlspecialchars(
                    $_POST["nama_produk"]
                    ?? $produk["nama_produk"]
                ); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label for="kategori">
                Kategori
            </label>

            <input
                type="text"
                id="kategori"
                name="kategori"
                value="<?= htmlspecialchars(
                    $_POST["kategori"]
                    ?? $produk["kategori"]
                ); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label for="merek">
                Merek
            </label>

            <input
                type="text"
                id="merek"
                name="merek"
                value="<?= htmlspecialchars(
                    $_POST["merek"]
                    ?? $produk["merek"]
                ); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label for="harga">
                Harga
            </label>

            <input
                type="number"
                id="harga"
                name="harga"
                min="1"
                value="<?= htmlspecialchars(
                    $_POST["harga"]
                    ?? $produk["harga"]
                ); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label for="jenis_kulit">
                Jenis Kulit
            </label>

            <input
                type="text"
                id="jenis_kulit"
                name="jenis_kulit"
                value="<?= htmlspecialchars(
                    $_POST["jenis_kulit"]
                    ?? $produk["jenis_kulit"]
                ); ?>"
                required
            >
        </div>

        <div class="input-group">
            <label for="deskripsi">
                Deskripsi
            </label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                required
            ><?= htmlspecialchars(
                $_POST["deskripsi"]
                ?? $produk["deskripsi"]
            ); ?></textarea>
        </div>

        <div class="input-group">
            <label>Foto Produk Saat Ini</label>

            <?php if (!empty($produk["gambar"])): ?>
                <img
                    src="../assets/img/produk/<?= htmlspecialchars(
                        $produk["gambar"]
                    ); ?>"
                    alt="<?= htmlspecialchars(
                        $produk["nama_produk"]
                    ); ?>"
                    class="current-image"
                >
            <?php else: ?>
                <p>Produk belum mempunyai foto.</p>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <label for="gambar">
                Ganti Foto Produk
            </label>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <p class="image-note">
                Kosongkan jika tidak ingin mengganti foto.
            </p>
        </div>

        <div class="form-actions">
            <button type="submit" class="save-button">
                Simpan Perubahan
            </button>

            <a href="produk.php" class="back-button">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>