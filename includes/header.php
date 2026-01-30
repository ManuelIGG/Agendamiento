<!-- ============================================ -->
<!-- ARCHIVO: includes/header.php -->
<!-- ============================================ -->
<?php
require_once __DIR__ . '/funciones.php';
validarSesion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo NOMBRE_SISTEMA; ?></title>
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>estilos-generales.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>dashboard.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>calendario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
