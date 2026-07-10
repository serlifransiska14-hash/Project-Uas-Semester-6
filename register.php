<?php
require_once "../config/database.php";

$pesan_error = "";
$pesan_sukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi_password = $_POST["konfirmasi_password"] ?? "";

    if (
        $nama === "" ||
        $username === "" ||
        $email === "" ||
        $password === "" ||
        $konfirmasi_password === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $pesan_error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi_password) {
        $pesan_error = "Konfirmasi password tidak sama.";
    } else {
        $cek_user = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE username = ? OR email = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param(
            $cek_user,
            "ss",
            $username,
            $email
        );

        mysqli_stmt_execute($cek_user);
        $hasil_cek = mysqli_stmt_get_result($cek_user);

        if (mysqli_num_rows($hasil_cek) > 0) {
            $pesan_error = "Username atau email sudah digunakan.";
        } else {
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $simpan = mysqli_prepare(
                $koneksi,
                "INSERT INTO users
                (nama, username, email, password)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $simpan,
                "ssss",
                $nama,
                $username,
                $email,
                $password_hash
            );

            if (mysqli_stmt_execute($simpan)) {
                $pesan_sukses =
                    "Pendaftaran berhasil. Silakan login.";
            } else {
                $pesan_error =
                    "Pendaftaran gagal: " .
                    mysqli_error($koneksi);
            }
        }
    }
}
?>

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Daftar Akun SherGlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(
                    circle at 15% 15%,
                    rgba(255, 198, 224, 0.75),
                    transparent 35%
                ),
                radial-gradient(
                    circle at 85% 85%,
                    rgba(202, 181, 238, 0.65),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #fff1f7,
                    #eee8f8
                );
        }

        .register-page {
            width: 100%;
            max-width: 1150px;
            min-height: 700px;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 35px;
            background: rgba(255, 255, 255, 0.30);
            box-shadow: 0 30px 80px rgba(75, 48, 78, 0.20);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .register-visual {
            position: relative;
            min-height: 700px;
            overflow: hidden;
            background:
                linear-gradient(
                    to top,
                    rgba(48, 32, 57, 0.60),
                    rgba(48, 32, 57, 0.05)
                ),
                url("../assets/img/produk/sherly.jpg");

            background-size: cover;
            background-position: center top;
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            color: #ffffff;
            font-size: 25px;
            font-weight: bold;
            background: linear-gradient(
                135deg,
                #d885b7,
                #9163ba
            );
            box-shadow: 0 12px 28px rgba(52, 29, 58, 0.28);
        }

        .brand-text h2 {
            color: #ffffff;
            font-size: 28px;
            margin-bottom: 4px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.20);
        }

        .brand-text p {
            color: rgba(255, 255, 255, 0.88);
            font-size: 12px;
        }

        .visual-bottom {
            position: relative;
        }

        .visual-message {
            max-width: 430px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.38);
            border-radius: 27px;
            background: rgba(255, 255, 255, 0.20);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }

        .visual-message span {
            display: inline-block;
            margin-bottom: 10px;
            color: #ffe4f2;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.7px;
        }

        .visual-message h1 {
            color: #ffffff;
            font-size: 36px;
            line-height: 1.18;
            margin-bottom: 12px;
            text-shadow: 0 3px 14px rgba(0, 0, 0, 0.22);
        }

        .visual-message p {
            color: rgba(255, 255, 255, 0.92);
            font-size: 14px;
            line-height: 1.7;
        }

        .product-float {
            position: absolute;
            right: 8px;
            bottom: 8px;
            width: 135px;
            padding: 11px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.80);
            border-radius: 21px;
            background: rgba(255, 255, 255, 0.84);
            box-shadow: 0 15px 35px rgba(48, 30, 50, 0.24);
            backdrop-filter: blur(14px);
        }

        .product-float img {
            width: 100%;
            height: 108px;
            display: block;
            object-fit: contain;
            margin-bottom: 7px;
        }

        .product-float strong {
            display: block;
            color: #503751;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .product-float small {
            color: #b34d7d;
            font-size: 10px;
        }

        .register-form-section {
            padding: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.14);
        }

        .register-card {
            width: 100%;
            max-width: 470px;
            padding: 35px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.65);
            box-shadow: 0 24px 55px rgba(79, 50, 83, 0.16);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .register-label {
            width: fit-content;
            margin: 0 auto 12px;
            padding: 7px 15px;
            border-radius: 999px;
            color: #a64776;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            background: rgba(255, 225, 240, 0.85);
        }

        .register-card h2 {
            color: #30243a;
            text-align: center;
            font-size: 32px;
            margin-bottom: 9px;
        }

        .register-description {
            color: #806e80;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .alert-error,
        .alert-success {
            margin-bottom: 17px;
            padding: 12px 14px;
            border-radius: 13px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-error {
            color: #b33458;
            background: rgba(255, 225, 233, 0.90);
        }

        .alert-success {
            color: #287554;
            background: rgba(220, 250, 235, 0.92);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .input-group {
            margin-bottom: 16px;
        }

        .input-group label {
            display: block;
            margin-bottom: 7px;
            color: #4b3a4f;
            font-size: 13px;
            font-weight: bold;
        }

        .input-group input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            border: 1px solid rgba(204, 163, 192, 0.50);
            border-radius: 14px;
            outline: none;
            color: #3d3040;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.65);
            transition: 0.25s;
        }

        .input-group input::placeholder {
            color: #aa9aaa;
        }

        .input-group input:focus {
            border-color: #c96d9b;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 0 0 4px rgba(201, 109, 155, 0.13);
        }

        .register-button {
            width: 100%;
            height: 52px;
            margin-top: 5px;
            border: none;
            border-radius: 16px;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(
                135deg,
                #35263e,
                #6b416f
            );
            box-shadow: 0 13px 28px rgba(70, 42, 75, 0.25);
            transition: 0.25s;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(70, 42, 75, 0.32);
        }

        .login-link {
            margin-top: 21px;
            color: #806f80;
            text-align: center;
            font-size: 13px;
        }

        .login-link a {
            color: #aa4776;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            margin-top: 15px;
            text-align: center;
        }

        .back-home a {
            color: #715e72;
            font-size: 13px;
            text-decoration: none;
        }

        .back-home a:hover {
            color: #aa4776;
        }

        @media (max-width: 950px) {
            body {
                padding: 18px;
            }

            .register-page {
                max-width: 570px;
                grid-template-columns: 1fr;
            }

            .register-visual {
                min-height: 280px;
                background-position: center 25%;
            }

            .visual-overlay {
                padding: 25px;
            }

            .visual-bottom {
                display: none;
            }

            .register-form-section {
                padding: 35px 25px;
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 10px;
            }

            .register-page {
                border-radius: 23px;
            }

            .register-visual {
                min-height: 220px;
            }

            .register-card {
                padding: 28px 21px;
                border-radius: 22px;
            }

            .register-card h2 {
                font-size: 27px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

    <main class="register-page">

        <section class="register-visual">

            <div class="visual-overlay">

                <div class="brand">

                    <div class="brand-logo">
                        S
                    </div>

                    <div class="brand-text">
                        <h2>SherGlow</h2>
                        <p>Beauty starts with healthy skin</p>
                    </div>

                </div>

                <div class="visual-bottom">

                    <div class="visual-message">

                        <span>JOIN SHERGLOW</span>

                        <h1>
                            Mulai perjalanan menuju kulit sehatmu
                        </h1>

                        <p>
                            Buat akun untuk menyimpan produk pilihan,
                            melihat riwayat, dan menikmati fitur SherGlow.
                        </p>

                    </div>

                    <div class="product-float">

                        <img
                            src="../assets/img/produk/daily-sunscreen.jpg"
                            alt="Daily Sunscreen SherGlow"
                        >

                        <strong>Daily Sunscreen</strong>
                        <small>SPF 50 Protection</small>

                    </div>

                </div>

            </div>

        </section>

        <section class="register-form-section">

            <div class="register-card">

                <div class="register-label">
                    CREATE ACCOUNT
                </div>

                <h2>Daftar Akun SherGlow</h2>

                <p class="register-description">
                    Lengkapi data berikut untuk membuat akun baru.
                </p>

                <?php if ($pesan_error !== ""): ?>
                    <div class="alert-error">
                        <?= htmlspecialchars($pesan_error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($pesan_sukses !== ""): ?>
                    <div class="alert-success">
                        <?= htmlspecialchars($pesan_sukses); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" novalidate>

                    <div class="form-row">

                        <div class="input-group">
                            <label for="nama">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                placeholder="Nama lengkap"
                                value="<?= htmlspecialchars(
                                    $_POST["nama"] ?? ""
                                ); ?>"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <label for="username">
                                Username
                            </label>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Contoh: sherly14"
                                value="<?= htmlspecialchars(
                                    $_POST["username"] ?? ""
                                ); ?>"
                                autocomplete="username"
                                required
                            >
                        </div>

                    </div>

                    <div class="input-group">
                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Contoh: nama@gmail.com"
                            value="<?= htmlspecialchars(
                                $_POST["email"] ?? ""
                            ); ?>"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-row">

                        <div class="input-group">
                            <label for="password">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 6 karakter"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <div class="input-group">
                            <label for="konfirmasi_password">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                id="konfirmasi_password"
                                name="konfirmasi_password"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="register-button"
                    >
                        Daftar Sekarang
                    </button>

                </form>

                <p class="login-link">
                    Sudah mempunyai akun?
                    <a href="login.php">
                        Login di sini
                    </a>
                </p>

                <div class="back-home">
                    <a href="../dashboard/index.php">
                        ← Kembali ke halaman beranda
                    </a>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
```
