<?php
$host = getenv('•••••••••••••••••••••••••••••••••••••••••••••••');
$port = (int) (getenv('4000') ?: 4000);
$user = getenv('UXdGx5p94q2jARy.root');
$pass = getenv('••••••••••••••••');
$name = getenv('sabilulungan');

$conn = mysqli_init();
mysqli_ssl_set($conn, null, null, __DIR__ . '/../isrgrootx1.pem', null, null);
mysqli_real_connect($conn, $host, $user, $pass, $name, $port, null, MYSQLI_CLIENT_SSL);

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}