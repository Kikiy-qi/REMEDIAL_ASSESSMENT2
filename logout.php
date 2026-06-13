<?php
session_start();
require_once 'Controllers/AuthController.php';

$controller = new AuthController(null);
$controller->logout();
?>
