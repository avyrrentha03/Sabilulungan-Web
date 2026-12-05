<?php

if (headers_sent($file, $line)) {
    die("OUTPUT SEBELUM INC.PHP: ".$file." BARIS ".$line);
}

ob_start();

mysqli_report(MYSQLI_REPORT_OFF);
/* ==============================
   KONFIGURASI DATABASE
============================== */

$cfg = require file_exists(__DIR__.'/config.php')
    ? __DIR__.'/config.php'
    : __DIR__.'/config.sample.php';

$db = mysqli_init();
$port = (int)($cfg['port'] ?? 3306);

if ($cfg['host'] !== 'localhost') {
    $ca = file_exists(__DIR__.'/../isrgrootx1.pem')
        ? __DIR__.'/../isrgrootx1.pem'
        : '/etc/ssl/certs/ca-certificates.crt';

    mysqli_ssl_set($db, null, null, $ca, null, null);

    mysqli_real_connect(
        $db,
        $cfg['host'],
        $cfg['user'],
        $cfg['pass'],
        $cfg['db'],
        $port,
        null,
        MYSQLI_CLIENT_SSL
    );
} else {
    mysqli_real_connect(
        $db,
        $cfg['host'],
        $cfg['user'],
        $cfg['pass'],
        $cfg['db'],
        $port
    );
}

$db->set_charset('utf8mb4');


/* ==============================
   FUNGSI DATABASE SESSION
============================== */

class DbSess implements SessionHandlerInterface {

    #[\ReturnTypeWillChange]
    function open($p, $n) {
        return true;
    }

    #[\ReturnTypeWillChange]
    function close() {
        return true;
    }

    #[\ReturnTypeWillChange]
    function read($id) {
        $r = q("SELECT data FROM sesi WHERE id=?", [$id]);
        return $r[0]['data'] ?? '';
    }

    #[\ReturnTypeWillChange]
    function write($id, $d) {
        q(
            "REPLACE INTO sesi(id,data,waktu) VALUES(?,?,?)",
            [$id, $d, time()]
        );
        return true;
    }

    #[\ReturnTypeWillChange]
    function destroy($id) {
        q("DELETE FROM sesi WHERE id=?", [$id]);
        return true;
    }

    #[\ReturnTypeWillChange]
    function gc($m) {
        q("DELETE FROM sesi WHERE waktu<?", [time() - $m]);
        return 1;
    }
}


/* ==============================
   MULAI SESSION
============================== */

if (session_status() === PHP_SESSION_NONE) {

    try {
        $db->query("SELECT 1 FROM sesi LIMIT 1");
        session_set_save_handler(new DbSess(), true);
    } catch (Throwable $e) {
        error_log("Session handler error: ".$e->getMessage());
    }

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (
            ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        )
    ]);

    session_start();
}


/* ==============================
   STATUS PESANAN DAN PRODUKSI
============================== */

const S = [
    'Menunggu Konfirmasi',
    'Desain',
    'Produksi',
    'Selesai',
    'Dibatalkan'
];

const T = [
    'Persiapan Benang',
    'Pewarnaan',
    'Penenunan',
    'Finishing',
    'Selesai'
];


/* ==============================
   FUNGSI UMUM
============================== */

function q($s, $p = []) {
    global $db;

    $st = $db->prepare($s);

    if ($p) {
        $st->bind_param(
            str_repeat('s', count($p)),
            ...$p
        );
    }

    $st->execute();
    $r = $st->get_result();

    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}

function h($v) {
    return htmlspecialchars((string)$v);
}

function rp($n) {
    return 'Rp '.number_format((int)$n, 0, ',', '.');
}

function no($i) {
    return 'SBL-'.str_pad($i, 4, '0', STR_PAD_LEFT);
}

function tel($s) {
    return preg_replace('/\D/', '', (string)$s);
}

function go($u) {
    header("Location: $u");
    exit;
}

function flash($m, $t = 'success') {
    $_SESSION['f'] = [$m, $t];
}


/* ==============================
   HAK AKSES PENGGUNA
   ROLE:
   - pengelola
   - pengrajin
   - pembeli
============================== */

function need($r) {
    $r = (array)$r;

    if (empty($_SESSION['u'])) {
        go(
            'login.php?peran='.
            ($r[0] == 'pengelola' ? 'admin' : $r[0])
        );
    }

    if (!in_array($_SESSION['u']['role'], $r)) {
        go('index.php');
    }
}


/* ==============================
   BADGE STATUS PESANAN
============================== */

function bd($s) {
    $c = [
        'Menunggu Konfirmasi' => 'warn',
        'Desain' => 'info',
        'Produksi' => 'info',
        'Selesai' => 'ok',
        'Dibatalkan' => 'bad'
    ];

    return "<span class='st ".($c[$s] ?? '')."'>".
        h($s).
        "</span>";
}


/* ==============================
   UPLOAD BERKAS
============================== */

function up($f) {

    if (empty($_FILES[$f]['name'])) {
        return null;
    }

    $e = strtolower(
        pathinfo($_FILES[$f]['name'], PATHINFO_EXTENSION)
    );

    $t = $_FILES[$f]['tmp_name'];

    if (
        !in_array($e, ['jpg', 'jpeg', 'png', 'pdf']) ||
        $_FILES[$f]['size'] > 2097152 ||
        $_FILES[$f]['error']
    ) {
        return false;
    }

    if (class_exists('finfo') &&
        !in_array(
            (new finfo(FILEINFO_MIME_TYPE))->file($t),
            ['image/jpeg', 'image/png', 'application/pdf']
        )
    ) {
        return false;
    }

    global $db;

    q(
        "INSERT INTO berkas(ekstensi,data) VALUES(?,?)",
        [$e, file_get_contents($t)]
    );

    return (string)$db->insert_id;
}


/* ==============================
   CSS APLIKASI
============================== */

function css() {
    return "body{background:#f4f6f8;font-family:system-ui,sans-serif}
.wrap{display:flex;min-height:100vh}
.sb{width:230px;background:#fff;padding:20px 14px;box-shadow:2px 0 12px #0001}
.logo{font-weight:800;color:#0ca678;font-size:1.15rem;margin-bottom:24px}
.mi{display:block;padding:10px 14px;border-radius:10px;color:#333;text-decoration:none;margin-bottom:6px}
.mi.on{background:#12d18e;color:#fff;font-weight:600}
.mi:hover:not(.on){background:#e6fcf5}
.main{flex:1;padding:22px;min-width:0}
.bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
.card2{background:#fff;border-radius:16px;padding:18px;box-shadow:0 2px 14px #0001;margin-bottom:18px}
.sc{border-radius:14px;padding:16px;box-shadow:0 3px 6px #0002;height:100%}
.sc b{font-size:1.7rem;display:block}
.st{font-weight:600;font-size:.85rem}
.st.ok{color:#12b886}
.st.warn{color:#f59f00}
.st.info{color:#4263eb}
.st.bad{color:#e03131}
.hero{border-radius:18px;padding:28px;color:#fff;background:linear-gradient(135deg,#7048e8,#4dabf7);margin-bottom:18px}
.pc{border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 2px 14px #0001;height:100%;display:flex;flex-direction:column}
.pi{height:130px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;padding:10px;text-align:center;background-size:cover}
.btn-g{background:#12d18e;color:#fff;border:0}
.btn-g:hover{background:#0ca678;color:#fff}
@media(max-width:768px){
.wrap{flex-direction:column}
.sb{width:100%}
}
@media print{
.sb,.np{display:none!important}
.main{padding:0}
body{background:#fff}
}";
}


/* ==============================
   TAMPILAN DASHBOARD
============================== */

function top($t) {

    $u = $_SESSION['u'];

    $m = [
        'pengelola' => [
            'dashboard.php' => 'Dashboard',
            'pesanan.php' => 'Data Pesanan',
            'desain.php' => 'Desain & Revisi',
            'produksi.php' => 'Pemantauan Produksi',
            'laporan.php' => 'Laporan Pesanan'
        ],

        'pengrajin' => [
            'produksi.php' => 'Pesanan Produksi'
        ]
    ][$u['role']] ?? [];

    $c = basename(
        parse_url(
            $_SERVER['REQUEST_URI'] ?? '',
            PHP_URL_PATH
        )
    );

    $c = $c === '' ? 'index.php' : (
        strpos($c, '.') === false ? $c.'.php' : $c
    );

    echo "<!doctype html>
    <html lang=id>
    <head>
    <meta charset=utf-8>
    <meta name=viewport content='width=device-width,initial-scale=1'>
    <title>".h($t)." - Sabilulungan</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel=stylesheet>
    <style>".css()."</style>
    </head>
    <body>
    <div class=wrap>
    <div class=sb>
    <div class=logo>🧵 Sabilulungan</div>";

    foreach ($m as $f => $l) {
        echo "<a href='$f' class='mi".
            ($f == $c ? ' on' : '').
            "'>".h($l)."</a>";
    }

    echo "<a href=logout.php class='mi text-danger mt-4'>Keluar</a>
    </div>
    <div class=main>
    <div class=bar>
    <h4 class=m-0>".h($t)."</h4>
    <div class=text-end>
    <b>".h($u['nama'])."</b><br>
    <small class=text-muted>".
    (
        [
            'pengelola' => 'Pemilik / Pengelola',
            'pengrajin' => 'Pengrajin'
        ][$u['role']] ?? ''
    ).
    "</small>
    </div>
    </div>";

    if (isset($_SESSION['f'])) {
        [$m, $k] = $_SESSION['f'];
        unset($_SESSION['f']);

        echo "<div class='alert alert-$k'>".
            h($m).
            "</div>";
    }
}


/* ==============================
   AKHIR DASHBOARD
============================== */

function bot() {
    echo "</div></div></body></html>";
}


/* ==============================
   FLASH MESSAGE
============================== */

function fl() {

    if (!isset($_SESSION['f'])) {
        return '';
    }

    [$m, $k] = $_SESSION['f'];
    unset($_SESSION['f']);

    return "<div class='alert alert-$k'>".
        h($m).
        "</div>";
}


/* ==============================
   TAMPILAN PUBLIK
============================== */

function pub($t) {

    $u = $_SESSION['u'] ?? null;

    $r = !$u
        ? "<a class='nav-link fw-bold' href=index.php>Masuk</a>"

        : (
            $u['role'] == 'pembeli'

            ? "<a class=nav-link href=katalog.php>Katalog</a>
               <a class=nav-link href=custom.php>Desain Custom</a>
               <a class=nav-link href=pesanan_saya.php>Pesanan Saya</a>
               <a class='nav-link text-danger' href=logout.php>Keluar</a>"

            : "<a class=nav-link href=index.php>Panel Staf</a>
               <a class='nav-link text-danger' href=logout.php>Keluar</a>"
        );

    echo "<!doctype html>
    <html lang=id>
    <head>
    <meta charset=utf-8>
    <meta name=viewport content='width=device-width,initial-scale=1'>
    <title>".h($t)." - Sabilulungan</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel=stylesheet>
    <style>".css()."</style>
    </head>
    <body>
    <nav class='navbar navbar-expand bg-white shadow-sm mb-4'>
    <div class=container>
    <a class='navbar-brand logo m-0' href=index.php>🧵 Sabilulungan</a>
    <div class='navbar-nav ms-auto'>".$r."</div>
    </div>
    </nav>
    <div class=container>
    <h4 class=mb-3>".h($t)."</h4>".
    fl();
}


/* ==============================
   AKHIR TAMPILAN PUBLIK
============================== */

function pubbot() {

    echo "</div>
    <footer class='text-center text-muted small py-4'>
    Rumah Tenun Sutra Sabilulungan
    </footer>
    </body>
    </html>";
}
