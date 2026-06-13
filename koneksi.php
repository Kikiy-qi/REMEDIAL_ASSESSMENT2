<?php
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'smartwaste_monitor_perbaikan';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>
