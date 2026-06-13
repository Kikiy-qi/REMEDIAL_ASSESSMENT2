<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
require_once 'koneksi.php';
require_once 'Controllers/AuthController.php';

$controller = new AuthController($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller->prosesRegister();
} else {
    $controller->tampilRegister();
}
?>
