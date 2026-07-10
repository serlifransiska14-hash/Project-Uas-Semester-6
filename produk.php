<?php
require_once "../config/database.php";

/* Mengambil seluruh data produk skincare */
$query_produk = mysqli_query(
    $koneksi,
    "SELECT * FROM produk_skincare ORDER BY id_produk DESC"
);

if (!$query_produk) {
    die("Data produk gagal ditampilkan: " . mysqli_error($koneksi));
}

/* Menghitung jumlah produk */
$query_jumlah_produk = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jumlah_produk FROM produk_skincare"
);

$data_jumlah_produk = mysqli_fetch_assoc($query_jumlah_produk);
$jumlah_produk = $data_jumlah_produk['jumlah_produk'] ?? 0;

/* Menghitung jumlah seluruh stok */
$query_total_stok = mysqli_query(
    $koneksi,
    "SELECT COALESCE(SUM(stok), 0) AS total_stok FROM produk_skincare"
);

$data_total_stok = mysqli_fetch_assoc($query_total_stok);
$total_stok = $data_total_stok['total_stok'] ?? 0;

/* Menghitung jumlah kategori */
$query_kategori = mysqli_query(
    $koneksi,
    "SELECT COUNT(DISTINCT kategori) AS jumlah_kategori
     FROM produk_skincare"
);

$data_kategori = mysqli_fetch_assoc($query_kategori);
$jumlah_kategori = $data_kategori['jumlah_kategori'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <<title>SherGlow - Data Produk Skincare</title>

    <link
        rel="stylesheet"
        href="../assets/style.css"
    >
</head>

<body>

<div class="app-wrapper">

    <!-- Sidebar -->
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

            <a href="produk.php" class="menu-item active">
                <span class="menu-icon">▣</span>
                <span>Data Produk</span>
            </a>

            <a href="tambah-produk.php" class="menu-item">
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
                <span>↪</span>
                Logout
            </a>
        </div>

    </aside>

    <!-- Konten utama -->
    <main class="main-content">

        <!-- Header -->
        <header class="topbar">

            <div>
                <p class="page-label">Manajemen Produk</p>
                <h1>Data Produk Skincare</h1>
                <p class="page-description">
                    Kelola informasi produk skincare dalam satu halaman.
                </p>
            </div>

            <div class="user-profile">
                <div class="user-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <span>Pengelola Data</span>
                </div>
            </div>

        </header>

        <!-- Ringkasan data -->
        <section class="summary-grid">

            <article class="summary-card">
                <div class="summary-icon">▣</div>

                <div>
                    <p>Total Produk</p>
                    <h3><?= htmlspecialchars($jumlah_produk); ?></h3>
                    <span>Produk tersimpan</span>
                </div>
            </article>

            <article class="summary-card">
                <div class="summary-icon">◫</div>

                <div>
                    <p>Total Stok</p>
                    <h3><?= htmlspecialchars($total_stok); ?></h3>
                    <span>Seluruh stok produk</span>
                </div>
            </article>

            <article class="summary-card">
                <div class="summary-icon">◆</div>

                <div>
                    <p>Kategori</p>
                    <h3><?= htmlspecialchars($jumlah_kategori); ?></h3>
                    <span>Kategori produk</span>
                </div>
            </article>

        </section>

        <!-- Tabel produk -->
        <section class="content-card">

            <div class="content-card-header">

                <div>
                    <h2>Daftar Produk</h2>
                    <p>
                        Informasi produk yang tersimpan di database.
                    </p>
                </div>

                <a href="tambah-produk.php" class="primary-button">
                    <span>＋</span>
                    Tambah Produk
                </a>

            </div>

            <div class="table-toolbar">

                <div class="search-box">
                    <span>⌕</span>

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari nama, merek, atau kategori..."
                        onkeyup="cariProduk()"
                    >
                </div>

                <div class="table-information">
                    <?= htmlspecialchars($jumlah_produk); ?> produk tersedia
                </div>

            </div>

            <div class="table-responsive">

                <table id="produkTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Merek</th>
                            <th>Kategori</th>
                            <th>Jenis Kulit</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($query_produk) > 0): ?>

                        <?php
                        $nomor = 1;

                        while ($produk = mysqli_fetch_assoc($query_produk)):
                            $stok = (int) $produk['stok'];

                            if ($stok <= 0) {
                                $kelas_stok = "stock-empty";
                                $teks_stok = "Habis";
                            } elseif ($stok <= 5) {
                                $kelas_stok = "stock-low";
                                $teks_stok = $stok . " tersisa";
                            } else {
                                $kelas_stok = "stock-available";
                                $teks_stok = $stok . " tersedia";
                            }
                        ?>

                            <tr>

                                <td>
                                    <span class="number-badge">
                                        <?= $nomor++; ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="product-name">
                                        <div class="product-thumbnail">
                                            <?= strtoupper(
                                                substr(
                                                    $produk['nama_produk'],
                                                    0,
                                                    1
                                                )
                                            ); ?>
                                        </div>

                                        <strong>
                                            <?= htmlspecialchars(
                                                $produk['nama_produk']
                                            ); ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <?= htmlspecialchars($produk['merek']); ?>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        <?= htmlspecialchars(
                                            $produk['kategori']
                                        ); ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $produk['jenis_kulit']
                                    ); ?>
                                </td>

                                <td class="price-text">
                                    Rp<?= number_format(
                                        $produk['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td>
                                    <span class="stock-badge <?= $kelas_stok; ?>">
                                        <?= htmlspecialchars($teks_stok); ?>
                                    </span>
                                </td>

                                <td>
                                    <p
                                        class="description-text"
                                        title="<?= htmlspecialchars(
                                            $produk['deskripsi']
                                        ); ?>"
                                    >
                                        <?= htmlspecialchars(
                                            $produk['deskripsi']
                                        ); ?>
                                    </p>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="detail-produk.php?id=<?= (int) $produk['id_produk']; ?>"
                                            class="action-button detail"
                                            title="Lihat detail"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="edit-produk.php?id=<?= (int) $produk['id_produk']; ?>"
                                            class="action-button edit"
                                            title="Edit produk"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="hapus-produk.php?id=<?= (int) $produk['id_produk']; ?>"
                                            class="action-button delete"
                                            title="Hapus produk"
                                            onclick="return confirm(
                                                'Apakah Anda yakin ingin menghapus produk ini?'
                                            );"
                                        >
                                            Hapus
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9">

                                <div class="empty-state">
                                    <div class="empty-icon">▣</div>

                                    <h3>Belum ada data produk</h3>

                                    <p>
                                        Silakan tambahkan produk skincare
                                        terlebih dahulu.
                                    </p>

                                    <a
                                        href="tambah-produk.php"
                                        class="primary-button"
                                    >
                                        Tambah Produk
                                    </a>
                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="footer">
            <p>
                Sistem Informasi Data Produk Skincare &copy; 2026
            </p>
        </footer>

    </main>

</div>

<script>
function cariProduk() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const table = document.getElementById("produkTable");
    const rows = table.getElementsByTagName("tbody")[0]
        .getElementsByTagName("tr");

    for (let index = 0; index < rows.length; index++) {
        const rowText = rows[index].textContent.toLowerCase();

        if (rowText.includes(filter)) {
            rows[index].style.display = "";
        } else {
            rows[index].style.display = "none";
        }
    }
}
</script>

</body>
</html>