<?php
session_start();

require_once "../config/database.php";

$user = null;

/* Nanti aktif setelah login berhasil */
if (isset($_SESSION["user_id"])) {
    $id_user = (int) $_SESSION["user_id"];

    $query = mysqli_prepare(
        $koneksi,
        "SELECT id_user, nama, username, email, created_at
         FROM users
         WHERE id_user = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($query, "i", $id_user);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);
}

/* Data sementara sebelum login selesai */
if (!$user) {
    $user = [
        "nama" => "Pengguna SherGlow",
        "username" => "belum_login",
        "email" => "Silakan login terlebih dahulu",
        "created_at" => date("Y-m-d H:i:s")
    ];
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

    <title>SherGlow - Profil</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="customer-page">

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
            <a href="riwayat.php">Riwayat</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="profil.php" class="active">Profil</a>
        </nav>

        <a href="../auth/logout.php" class="customer-logout">
            Logout
        </a>

    </header>

    <main class="profile-page">

        <section class="profile-heading">

            <p class="catalog-label">Akun Pengguna</p>

            <h1>Profil Saya</h1>

            <p>
                Informasi akun pengguna SherGlow.
            </p>

        </section>

        <section class="profile-card">

            <div class="profile-summary">

                <div class="profile-avatar">
                    <?= strtoupper(
                        substr($user["nama"], 0, 1)
                    ); ?>
                </div>

                <div>
                    <h2>
                        <?= htmlspecialchars($user["nama"]); ?>
                    </h2>

                    <p>
                        @<?= htmlspecialchars($user["username"]); ?>
                    </p>

                    <span class="profile-status">
                        Akun Pengguna
                    </span>
                </div>

            </div>

            <div class="profile-information">

                <div class="profile-item">
                    <span>Nama Lengkap</span>

                    <strong>
                        <?= htmlspecialchars($user["nama"]); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Username</span>

                    <strong>
                        <?= htmlspecialchars($user["username"]); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Email</span>

                    <strong>
                        <?= htmlspecialchars($user["email"]); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Tanggal Bergabung</span>

                    <strong>
                        <?= date(
                            "d F Y",
                            strtotime($user["created_at"])
                        ); ?>
                    </strong>
                </div>

            </div>

            <div class="profile-actions">

                <?php if (!isset($_SESSION["user_id"])): ?>

                    <a
                        href="../auth/login.php"
                        class="home-primary-button"
                    >
                        Login ke Akun
                    </a>

                    <a
                        href="../auth/register.php"
                        class="home-secondary-button"
                    >
                        Daftar Akun
                    </a>

                <?php else: ?>

                    <a
                        href="../auth/logout.php"
                        class="home-secondary-button"
                    >
                        Logout
                    </a>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer class="customer-footer">
        <p>
            &copy; 2026 SherGlow. Sistem Informasi Produk Skincare.
        </p>
    </footer>

</div>

</body>
</html>