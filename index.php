
<!-- ============================================ -->
<!-- ARCHIVO: index.php -->
<!-- ============================================ -->
<?php
session_start();
require_once 'config/config.php';

if (isset($_SESSION['id_usuario'])) {
    header('Location: modulos/reportes/dashboard.php');
} else {
    header('Location: modulos/auth/login.php');
}
exit;
?>
