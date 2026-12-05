
<?php
require_once __DIR__ . '/inc.php';

// Jika pengguna sudah login, arahkan sesuai role.
if (!empty($_SESSION['u'])) {
    $role = $_SESSION['u']['role'];

    $halaman = [
        'pengelola' => 'dashboard.php',
        'pengrajin' => 'produksi.php',
        'pembeli' => 'katalog.php'
    ];

    go($halaman[$role] ?? 'index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sabilulungan - Rumah Tenun Sutra</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    font-family: system-ui, sans-serif;
    background: linear-gradient(
        135deg,
        #d3f9d8,
        #ffdeeb,
        #ffe8cc
    );
}

.container-box {
    width: 100%;
    max-width: 650px;
    padding: 35px;
    background: white;
    border-radius: 22px;
    box-shadow: 0 10px 35px #0002;
}

.logo {
    text-align: center;
    color: #0ca678;
    font-weight: 800;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

.section-title {
    font-weight: 700;
    margin-bottom: 12px;
}

.menu-card {
    display: block;
    padding: 18px;
    border-radius: 15px;
    text-decoration: none;
    color: #222;
    height: 100%;
    transition: .2s;
    box-shadow: 0 3px 8px #0001;
}

.menu-card:hover {
    transform: translateY(-3px);
    color: #000;
    filter: brightness(.97);
}

.menu-card small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-weight: 400;
}

.buyer {
    background: #d3f9e8;
}

.register {
    background: #ffe8cc;
}

.admin {
    background: #ffc9de;
}

.craftsman {
    background: #d0ebff;
}

.footer {
    text-align: center;
    color: #999;
    font-size: 12px;
    margin-top: 25px;
}

@media(max-width: 480px) {
    .container-box {
        padding: 23px;
    }
}
</style>
</head>

<body>

<div class="container-box">

    <h3 class="logo">
        🧵 Sabilulungan
    </h3>

    <p class="subtitle">
        Rumah Tenun Sutra Sabilulungan
        <br>
        Sistem Pencatatan dan Pemantauan Pesanan Produksi
    </p>

    <?= fl() ?>

    <!-- PEMBELI -->
    <h6 class="section-title">
        Untuk Pembeli
    </h6>

    <div class="row g-3 mb-4">

        <div class="col-6">
            <a href="login.php?peran=pembeli"
               class="menu-card buyer">

                <strong>Login Pembeli</strong>

                <small>
                    Sudah memiliki akun
                </small>

            </a>
        </div>

        <div class="col-6">
            <a href="daftar.php"
               class="menu-card register">

                <strong>Daftar Akun</strong>

                <small>
                    Buat akun baru
                </small>

            </a>
        </div>

    </div>

    <!-- STAF -->
    <h6 class="section-title">
        Untuk Staf
    </h6>

    <div class="row g-3">

        <div class="col-6">
            <a href="login.php?peran=admin"
               class="menu-card admin">

                <strong>Login Admin</strong>

                <small>
                    Pemilik / Pengelola
                </small>

            </a>
        </div>

        <div class="col-6">
            <a href="login.php?peran=pengrajin"
               class="menu-card craftsman">

                <strong>Login Pengrajin</strong>

                <small>
                    Bagian produksi
                </small>

            </a>
        </div>

    </div>

    <div class="footer">
        © 2026 Rumah Tenun Sutra Sabilulungan
    </div>

</div>

</body>
</html>
