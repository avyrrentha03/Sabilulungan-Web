
<?php
/**
 * SABILULUNGAN
 * Core Application Configuration
 * Roles: pengelola, pengrajin, pembeli
 */

// ==========================================
// 1. OUTPUT BUFFER
// ==========================================

if (ob_get_level() === 0) {
    ob_start();
}

// ==========================================
// 2. DATABASE CONFIGURATION
// ==========================================

mysqli_report(MYSQLI_REPORT_OFF);

$cfgFile = file_exists(__DIR__ . '/config.php')
    ? __DIR__ . '/config.php'
    : __DIR__ . '/config.sample.php';

if (!file_exists($cfgFile)) {
    error_log('File konfigurasi database tidak ditemukan.');
    http_response_code(500);
    exit('Konfigurasi database tidak ditemukan.');
}

$cfg = require $cfgFile;

$db = mysqli_init();

if (!$db) {
    http_response_code(500);
    exit('Gagal menginisialisasi database.');
}

$port = (int)($cfg['port'] ?? 3306);

if (($cfg['host'] ?? '') !== 'localhost') {

    $ca = file_exists(__DIR__ . '/../isrgrootx1.pem')
        ? __DIR__ . '/../isrgrootx1.pem'
        : '/etc/ssl/certs/ca-certificates.crt';

    mysqli_ssl_set($db, null, null, $ca, null, null);

    $connected = mysqli_real_connect(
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

    $connected = mysqli_real_connect(
        $db,
        $cfg['host'],
        $cfg['user'],
        $cfg['pass'],
        $cfg['db'],
        $port
    );
}

if (!$connected) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi database.');
}

$db->set_charset('utf8mb4');


// ==========================================
// 3. DATABASE QUERY FUNCTION
// ==========================================

function q($sql, $params = []) {

    global $db;

    $stmt = $db->prepare($sql);

    if (!$stmt) {
        error_log('SQL Prepare Error: ' . $db->error);
        return [];
    }

    if (!empty($params)) {

        $types = str_repeat('s', count($params));

        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        error_log('SQL Execute Error: ' . $stmt->error);
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $data = $result
        ? $result->fetch_all(MYSQLI_ASSOC)
        : [];

    $stmt->close();

    return $data;
}


// ==========================================
// 4. DATABASE SESSION HANDLER
// ==========================================

class DbSess implements SessionHandlerInterface {

    public function open($path, $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read($id): string|false {

        $r = q(
            "SELECT data FROM sesi WHERE id=?",
            [$id]
        );

        return $r[0]['data'] ?? '';
    }

    public function write($id, $data): bool {

        q(
            "REPLACE INTO sesi(id,data,waktu) VALUES(?,?,?)",
            [$id, $data, time()]
        );

        return true;
    }

    public function destroy($id): bool {

        q(
            "DELETE FROM sesi WHERE id=?",
            [$id]
        );

        return true;
    }

    public function gc($maxLifetime): int|false {

        q(
            "DELETE FROM sesi WHERE waktu<?",
            [time() - $maxLifetime]
        );

        return 1;
    }
}


// ==========================================
// 5. SESSION CONFIGURATION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (
            (!empty($_SERVER['HTTPS']) &&
             $_SERVER['HTTPS'] !== 'off') ||
            ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        ),
        'path' => '/'
    ]);

    try {

        $db->query("SELECT 1 FROM sesi LIMIT 1");

        session_set_save_handler(
            new DbSess(),
            true
        );

    } catch (Throwable $e) {

        error_log(
            'Session Handler Error: ' . $e->getMessage()
        );

    }

    if (!session_start()) {
        error_log('Session gagal dimulai.');
        http_response_code(500);
        exit('Session gagal dimulai.');
    }
}


// ==========================================
// 6. STATUS PESANAN
// ==========================================

const S = [
    'Menunggu Konfirmasi',
    'Desain',
    'Produksi',
    'Selesai',
    'Dibatalkan'
];


// ==========================================
// 7. TAHAP PRODUKSI
// ==========================================

const T = [
    'Persiapan Benang',
    'Pewarnaan',
    'Penenunan',
    'Finishing',
    'Selesai'
];


// ==========================================
// 8. GENERAL FUNCTIONS
// ==========================================

function h($value) {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


function rp($number) {

    return 'Rp ' . number_format(
        (int)$number,
        0,
        ',',
        '.'
    );
}


function no($id) {

    return 'SBL-' . str_pad(
        $id,
        4,
        '0',
        STR_PAD_LEFT
    );
}


function tel($number) {

    return preg_replace(
        '/\D/',
        '',
        (string)$number
    );
}


function go($url) {

    header('Location: ' . $url);
    exit;
}


function flash($message, $type = 'success') {

    $_SESSION['f'] = [
        $message,
        $type
    ];
}


// ==========================================
// 9. USER ACCESS CONTROL
// ==========================================

function need($roles) {

    $roles = (array)$roles;

    if (empty($_SESSION['u'])) {

        $role = $roles[0] ?? '';

        $page = $role === 'pengelola'
            ? 'admin'
            : $role;

        go('login.php?peran=' . urlencode($page));
    }

    if (!in_array(
        $_SESSION['u']['role'],
        $roles,
        true
    )) {

        go('index.php');
    }
}


// ==========================================
// 10. ORDER STATUS BADGE
// ==========================================

function bd($status) {

    $colors = [
        'Menunggu Konfirmasi' => 'warn',
        'Desain' => 'info',
        'Produksi' => 'info',
        'Selesai' => 'ok',
        'Dibatalkan' => 'bad'
    ];

    $color = $colors[$status] ?? '';

    return "<span class='st " . $color . "'>" .
        h($status) .
        "</span>";
}


// ==========================================
// 11. FILE UPLOAD
// ==========================================

function up($field) {

    if (
        empty($_FILES[$field]) ||
        empty($_FILES[$field]['name'])
    ) {
        return null;
    }

    $file = $_FILES[$field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $extension = strtolower(
        pathinfo(
            $file['name'],
            PATHINFO_EXTENSION
        )
    );

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'pdf'
    ];

    if (
        !in_array($extension, $allowed, true) ||
        $file['size'] > 2097152
    ) {
        return false;
    }

    $tmp = $file['tmp_name'];

    if (!is_uploaded_file($tmp)) {
        return false;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);

    $validMime = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'pdf' => ['application/pdf']
    ];

    if (
        !in_array(
            $mime,
            $validMime[$extension],
            true
        )
    ) {
        return false;
    }

    global $db;

    $data = file_get_contents($tmp);

    $stmt = $db->prepare(
        "INSERT INTO berkas(ekstensi,data) VALUES(?,?)"
    );

    if (!$stmt) {
        error_log('Upload SQL Error: ' . $db->error);
        return false;
    }

    $stmt->bind_param(
        'ss',
        $extension,
        $data
    );

    if (!$stmt->execute()) {
        error_log('Upload Error: ' . $stmt->error);
        $stmt->close();
        return false;
    }

    $id = (string)$db->insert_id;

    $stmt->close();

    return $id;
}


// ==========================================
// 12. APPLICATION CSS
// ==========================================

function css() {

    return "
    body{
        background:#f4f6f8;
        font-family:system-ui,sans-serif
    }

    .wrap{
        display:flex;
        min-height:100vh
    }

    .sb{
        width:230px;
        background:#fff;
        padding:20px 14px;
        box-shadow:2px 0 12px #0001
    }

    .logo{
        font-weight:800;
        color:#0ca678;
        font-size:1.15rem;
        margin-bottom:24px
    }

    .mi{
        display:block;
        padding:10px 14px;
        border-radius:10px;
        color:#333;
        text-decoration:none;
        margin-bottom:6px
    }

    .mi.on{
        background:#12d18e;
        color:#fff;
        font-weight:600
    }

    .mi:hover:not(.on){
        background:#e6fcf5
    }

    .main{
        flex:1;
        padding:22px;
        min-width:0
    }

    .bar{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:18px
    }

    .card2{
        background:#fff;
        border-radius:16px;
        padding:18px;
        box-shadow:0 2px 14px #0001;
        margin-bottom:18px
    }

    .sc{
        border-radius:14px;
        padding:16px;
        box-shadow:0 3px 6px #0002;
        height:100%
    }

    .sc b{
        font-size:1.7rem;
        display:block
    }

    .st{
        font-weight:600;
        font-size:.85rem
    }

    .st.ok{color:#12b886}
    .st.warn{color:#f59f00}
    .st.info{color:#4263eb}
    .st.bad{color:#e03131}

    .hero{
        border-radius:18px;
        padding:28px;
        color:#fff;
        background:linear-gradient(135deg,#7048e8,#4dabf7);
        margin-bottom:18px
    }

    .pc{
        border-radius:16px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 2px 14px #0001;
        height:100%;
        display:flex;
        flex-direction:column
    }

    .pi{
        height:130px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        font-weight:700;
        padding:10px;
        text-align:center;
        background-size:cover
    }

    .btn-g{
        background:#12d18e;
        color:#fff;
        border:0
    }

    .btn-g:hover{
        background:#0ca678;
        color:#fff
    }

    @media(max-width:768px){
        .wrap{flex-direction:column}
        .sb{width:100%}
    }

    @media print{
        .sb,.np{display:none!important}
        .main{padding:0}
        body{background:#fff}
    }
    ";
}


// ==========================================
// 13. DASHBOARD NAVIGATION
// ==========================================

function top($title) {

    $u = $_SESSION['u'] ?? null;

    if (!$u) {
        go('index.php');
    }

    $menus = [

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

    ];

    $menu = $menus[$u['role']] ?? [];

    $current = basename(
        parse_url(
            $_SERVER['REQUEST_URI'] ?? '',
            PHP_URL_PATH
        )
    );

    if ($current === '') {
        $current = 'index.php';
    }

    echo "<!doctype html>
    <html lang='id'>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width,initial-scale=1'>
        <title>" . h($title) . " - Sabilulungan</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>" . css() . "</style>
    </head>
    <body>
    <div class='wrap'>
    <div class='sb'>
        <div class='logo'>🧵 Sabilulungan</div>";

    foreach ($menu as $file => $label) {

        echo "<a href='" . h($file) . "' class='mi" .
            ($file === $current ? ' on' : '') .
            "'>" . h($label) . "</a>";
    }

    echo "
        <a href='logout.php' class='mi text-danger mt-4'>Keluar</a>
    </div>

    <div class='main'>
        <div class='bar'>
            <h4 class='m-0'>" . h($title) . "</h4>

            <div class='text-end'>
                <b>" . h($u['nama']) . "</b><br>
                <small class='text-muted'>" .
                    (
                        [
                            'pengelola' => 'Pemilik / Pengelola',
                            'pengrajin' => 'Pengrajin'
                        ][$u['role']] ?? ''
                    ) .
                "</small>
            </div>
        </div>";

    if (isset($_SESSION['f'])) {

        [$message, $type] = $_SESSION['f'];

        unset($_SESSION['f']);

        echo "<div class='alert alert-" .
            h($type) . "'>" .
            h($message) .
            "</div>";
    }
}


// ==========================================
// 14. DASHBOARD FOOTER
// ==========================================

function bot() {

    echo "
    </div>
    </div>
    </body>
    </html>";
}


// ==========================================
// 15. FLASH MESSAGE
// ==========================================

function fl() {

    if (!isset($_SESSION['f'])) {
        return '';
    }

    [$message, $type] = $_SESSION['f'];

    unset($_SESSION['f']);

    return "<div class='alert alert-" .
        h($type) . "'>" .
        h($message) .
        "</div>";
}


// ==========================================
// 16. PUBLIC NAVIGATION
// ==========================================

function pub($title) {

    $u = $_SESSION['u'] ?? null;

    if (!$u) {

        $links = "
        <a class='nav-link fw-bold' href='index.php'>Masuk</a>";

    } elseif ($u['role'] === 'pembeli') {

        $links = "
        <a class='nav-link' href='katalog.php'>Katalog</a>
        <a class='nav-link' href='custom.php'>Desain Custom</a>
        <a class='nav-link' href='pesanan_saya.php'>Pesanan Saya</a>
        <a class='nav-link text-danger' href='logout.php'>Keluar</a>";

    } else {

        $links = "
        <a class='nav-link' href='index.php'>Panel Staf</a>
        <a class='nav-link text-danger' href='logout.php'>Keluar</a>";
    }

    echo "
    <!doctype html>
    <html lang='id'>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width,initial-scale=1'>
        <title>" . h($title) . " - Sabilulungan</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>" . css() . "</style>
    </head>
    <body>

    <nav class='navbar navbar-expand bg-white shadow-sm mb-4'>
        <div class='container'>
            <a class='navbar-brand logo m-0' href='index.php'>
                🧵 Sabilulungan
            </a>

            <div class='navbar-nav ms-auto'>
                " . $links . "
            </div>
        </div>
    </nav>

    <div class='container'>
        <h4 class='mb-3'>" . h($title) . "</h4>" .
        fl();
}


// ==========================================
// 17. PUBLIC FOOTER
// ==========================================

function pubbot() {

    echo "
    </div>

    <footer class='text-center text-muted small py-4'>
        Rumah Tenun Sutra Sabilulungan
    </footer>

    </body>
    </html>";
}
