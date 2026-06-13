<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';
require_once 'Controllers/MonitoringController.php';

$controller = new MonitoringController($conn);
$controller->dashboard();
?>
