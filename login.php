<?php
session_start();

require_once "../config/database.php";

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($login === "" || $password === "") {

        $pesan_error = "Username/email dan password wajib diisi.";

    } else {
$query = mysqli_prepare(
    $koneksi,
    "SELECT id_user, nama, username, email, password, role
     FROM users
     WHERE username = ? OR email = ?
     LIMIT 1"
);

        if (!$query) {

            $pesan_error = "Query gagal: " . mysqli_error($koneksi);

        } else {

            mysqli_stmt_bind_param(
                $query,
                "ss",
                $login,
                $login
            );

            mysqli_stmt_execute($query);

            $hasil = mysqli_stmt_get_result($query);
            $user = mysqli_fetch_assoc($hasil);

            if ($user && password_verify($password, $user["password"])) {

                $_SESSION["user_id"] = $user["id_user"];
                $_SESSION["nama"] = $user["nama"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

               if ($user["role"] === "admin") {
    header("Location: ../admin/index.php");
} else {
    header("Location: ../dashboard/index.php");
}

exit;
            } else {

                $pesan_error = "Username/email atau password salah.";
            }

            mysqli_stmt_close($query);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login SherGlow</title>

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
                    rgba(255, 199, 224, 0.75),
                    transparent 35%
                ),
                radial-gradient(
                    circle at 85% 85%,
                    rgba(201, 180, 237, 0.65),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #fff1f7,
                    #eee7f8
                );
            overflow-x: hidden;
        }

        .login-page {
            position: relative;
            width: 100%;
            max-width: 1120px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 36px;
            background: rgba(255, 255, 255, 0.28);
            box-shadow: 0 30px 80px rgba(75, 48, 78, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .visual-section {
            position: relative;
            min-height: 650px;
            overflow: hidden;
            background:
                linear-gradient(
                    to top,
                    rgba(47, 35, 64, 0.58),
                    rgba(47, 35, 64, 0.08)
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
            gap: 12px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            background: linear-gradient(
                135deg,
                #d986b7,
                #8e62b5
            );
            box-shadow: 0 12px 28px rgba(52, 29, 58, 0.25);
        }

        .brand-text h2 {
            color: #ffffff;
            font-size: 27px;
            margin-bottom: 3px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
        }

        .brand-text p {
            color: rgba(255, 255, 255, 0.88);
            font-size: 12px;
        }

        .visual-bottom {
            position: relative;
        }

        .visual-text {
            max-width: 430px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.19);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .visual-text span {
            display: inline-block;
            margin-bottom: 9px;
            color: #ffe3f2;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.6px;
        }

        .visual-text h1 {
            color: #ffffff;
            font-size: 35px;
            line-height: 1.18;
            margin-bottom: 12px;
            text-shadow: 0 3px 14px rgba(0, 0, 0, 0.2);
        }

        .visual-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            line-height: 1.7;
        }

        .product-float {
            position: absolute;
            right: 10px;
            bottom: 10px;
            width: 132px;
            padding: 10px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 21px;
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 15px 35px rgba(48, 30, 50, 0.23);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }

        .product-float img {
            width: 100%;
            height: 105px;
            display: block;
            object-fit: contain;
            margin-bottom: 7px;
        }

        .product-float strong {
            display: block;
            color: #4e354e;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .product-float small {
            color: #b44f7e;
            font-size: 10px;
        }

        .form-section {
            position: relative;
            padding: 50px 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.12);
        }

        .form-card {
            width: 100%;
            max-width: 390px;
            padding: 38px 34px;
            border: 1px solid rgba(255, 255, 255, 0.78);
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.58);
            box-shadow: 0 24px 55px rgba(79, 50, 83, 0.16);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .welcome-label {
            width: fit-content;
            margin: 0 auto 13px;
            padding: 7px 15px;
            border-radius: 999px;
            color: #a74876;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            background: rgba(255, 225, 240, 0.8);
        }

        .form-card h2 {
            color: #30243a;
            text-align: center;
            font-size: 34px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #806e80;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 27px;
        }

        .error-message {
            margin-bottom: 17px;
            padding: 12px 14px;
            border: 1px solid rgba(200, 56, 91, 0.16);
            border-radius: 13px;
            color: #b33458;
            background: rgba(255, 225, 233, 0.85);
            font-size: 13px;
        }

        .input-group {
            margin-bottom: 17px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #4b3a4f;
            font-size: 13px;
            font-weight: bold;
        }

        .input-group input {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            border: 1px solid rgba(204, 163, 192, 0.46);
            border-radius: 15px;
            outline: none;
            color: #3d3040;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.58);
            transition: 0.25s;
        }

        .input-group input::placeholder {
            color: #aa9aaa;
        }

        .input-group input:focus {
            border-color: #c96d9b;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 0 0 4px rgba(201, 109, 155, 0.13);
        }

        .login-button {
            width: 100%;
            height: 52px;
            margin-top: 7px;
            border: none;
            border-radius: 16px;
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(
                135deg,
                #35263e,
                #69416f
            );
            box-shadow: 0 13px 28px rgba(70, 42, 75, 0.25);
            transition: 0.25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(70, 42, 75, 0.32);
        }

        .form-links {
            margin-top: 21px;
            text-align: center;
        }

        .form-links p {
            color: #806f80;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .form-links a {
            color: #a94776;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .form-links a:hover {
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 22px 0 16px;
            color: #a08fa0;
            font-size: 10px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(169, 140, 164, 0.35);
        }

        .back-home {
            text-align: center;
        }

        .back-home a {
            color: #715e72;
            font-size: 13px;
            text-decoration: none;
        }

        .back-home a:hover {
            color: #a94776;
        }

        @media (max-width: 900px) {
            body {
                padding: 18px;
            }

            .login-page {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .visual-section {
                min-height: 290px;
                background-position: center 25%;
            }

            .visual-overlay {
                padding: 25px;
            }

            .visual-bottom {
                display: none;
            }

            .form-section {
                padding: 35px 25px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .login-page {
                border-radius: 24px;
            }

            .visual-section {
                min-height: 230px;
            }

            .form-section {
                padding: 25px 16px;
            }

            .form-card {
                padding: 30px 22px;
                border-radius: 22px;
            }

            .form-card h2 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <main class="login-page">

        <section class="visual-section">

            <div class="visual-overlay">

                <div class="brand">
                    <div class="brand-logo">S</div>

                    <div class="brand-text">
                        <h2>SherGlow</h2>
                        <p>Beauty starts with healthy skin</p>
                    </div>
                </div>

                <div class="visual-bottom">

                    <div class="visual-text">
                        <span>WELCOME TO SHERGLOW</span>

                        <h1>
                            Temukan skincare terbaik untuk kulitmu
                        </h1>

                        <p>
                            Rawat kulitmu dengan produk pilihan dan temukan
                            perawatan yang sesuai dengan kebutuhanmu.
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

        <section class="form-section">

            <div class="form-card">

                <div class="welcome-label">
                    WELCOME BACK
                </div>

                <h2>Login SherGlow</h2>

                <p class="subtitle">
                    Masuk ke akunmu untuk melihat profil dan menyimpan
                    produk skincare pilihanmu.
                </p>

                <?php if (!empty($pesan_error)): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($pesan_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">

                    <div class="input-group">
                        <label for="login">
                            Username atau Email
                        </label>

                        <input
                            type="text"
                            id="login"
                            name="login"
                            placeholder="Masukkan username atau email"
                            value="<?= htmlspecialchars(
                                $_POST["login"] ?? ""
                            ); ?>"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="login-button"
                    >
                        Masuk ke SherGlow
                    </button>

                </form>

                <div class="form-links">
                    <p>Belum mempunyai akun?</p>
                    <a href="register.php">Daftar di sini</a>
                </div>

                <div class="divider">
                    ATAU
                </div>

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