<?php
require_once "../config/database.php";

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_produk = trim($_POST["nama_produk"] ?? "");
    $merek = trim($_POST["merek"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $jenis_kulit = trim($_POST["jenis_kulit"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);
    $stok = (int) ($_POST["stok"] ?? 0);
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if (
        $nama_produk === "" ||
        $merek === "" ||
        $kategori === "" ||
        $jenis_kulit === "" ||
        $harga <= 0 ||
        $stok < 0
    ) {
        $pesan_error = "Semua data wajib diisi dengan benar.";
    } else {
        $query = mysqli_prepare(
            $koneksi,
            "INSERT INTO produk_skincare
            (nama_produk, merek, kategori, jenis_kulit, harga, stok, deskripsi)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$query) {
            die("Query gagal: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param(
            $query,
            "ssssiis",
            $nama_produk,
            $merek,
            $kategori,
            $jenis_kulit,
            $harga,
            $stok,
            $deskripsi
        );

        if (mysqli_stmt_execute($query)) {
            header("Location: produk.php?pesan=tambah-berhasil");
            exit;
        }

        $pesan_error = "Data gagal disimpan.";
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
    <title>SherGlow - Tambah Produk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="app-wrapper">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">S</div>

            <div>
                <h2>SherGlow</h2>
                <p>Skincare Product Management</p>
            </div>
        </div>

        <nav class="sidebar-menu">

            <a href="index.php" class="menu-item">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="produk.php" class="menu-item">
                <span class="menu-icon">▣</span>
                <span>Data Produk</span>
            </a>

            <a href="tambah-produk.php" class="menu-item active">
                <span class="menu-icon">＋</span>
                <span>Tambah Produk</span>
            </a>

            <a href="profil.php" class="menu-item">
                <span class="menu-icon">●</span>
                <span>Profil</span>
            </a>

        </nav>

        <div class="sidebar-footer">
            <a href="../auth/logout.php" class="logout-button">
                ↪ Logout
            </a>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <p class="page-label">Manajemen Produk</p>
                <h1>Tambah Produk Skincare</h1>

                <p class="page-description">
                    Masukkan data produk skincare baru ke dalam database.
                </p>
            </div>

        </header>

        <section class="form-card">

            <div class="form-card-header">
                <h2>Form Tambah Produk</h2>
                <p>Lengkapi seluruh informasi produk dengan benar.</p>
            </div>

            <?php if ($pesan_error !== ""): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($pesan_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="product-form">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="nama_produk">Nama Produk</label>

                        <input
                            type="text"
                            id="nama_produk"
                            name="nama_produk"
                            placeholder="Contoh: Brightening Serum"
                            value="<?= htmlspecialchars($_POST["nama_produk"] ?? ""); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="merek">Merek</label>

                        <input
                            type="text"
                            id="merek"
                            name="merek"
                            placeholder="Contoh: Glow Beauty"
                            value="<?= htmlspecialchars($_POST["merek"] ?? ""); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>

                        <select id="kategori" name="kategori" required>
                            <option value="">Pilih kategori</option>
                            <option value="Facial Wash">Facial Wash</option>
                            <option value="Toner">Toner</option>
                            <option value="Serum">Serum</option>
                            <option value="Moisturizer">Moisturizer</option>
                            <option value="Sunscreen">Sunscreen</option>
                            <option value="Masker">Masker</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kulit">Jenis Kulit</label>

                        <select id="jenis_kulit" name="jenis_kulit" required>
                            <option value="">Pilih jenis kulit</option>
                            <option value="Semua jenis kulit">Semua jenis kulit</option>
                            <option value="Kulit kering">Kulit kering</option>
                            <option value="Kulit berminyak">Kulit berminyak</option>
                            <option value="Kulit sensitif">Kulit sensitif</option>
                            <option value="Kulit berjerawat">Kulit berjerawat</option>
                            <option value="Kulit kombinasi">Kulit kombinasi</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>

                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            min="1"
                            placeholder="Contoh: 65000"
                            value="<?= htmlspecialchars($_POST["harga"] ?? ""); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="stok">Stok</label>

                        <input
                            type="number"
                            id="stok"
                            name="stok"
                            min="0"
                            placeholder="Contoh: 10"
                            value="<?= htmlspecialchars($_POST["stok"] ?? ""); ?>"
                            required
                        >
                    </div>

                    <div class="form-group form-full">
                        <label for="deskripsi">Deskripsi</label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            placeholder="Tuliskan deskripsi singkat produk..."
                        ><?= htmlspecialchars($_POST["deskripsi"] ?? ""); ?></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="produk.php" class="secondary-button">
                        Batal
                    </a>

                    <button type="submit" class="primary-button">
                        Simpan Produk
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>