<?php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../config/config.php';

// Función para validar sesión
function validarSesion() {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ' . BASE_URL . 'modulos/auth/login.php');
        exit;
    }
}

// Función para validar rol de administrador
function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === ROL_ADMIN;
}

// Función para sanitizar entrada
function limpiarDato($dato) {
    return htmlspecialchars(strip_tags(trim($dato)));
}

// Función para formatear fecha
function formatearFecha($fecha) {
    $timestamp = strtotime($fecha);
    return date('d/m/Y', $timestamp);
}

// Función para formatear hora
function formatearHora($hora) {
    return date('h:i A', strtotime($hora));
}

// Función para obtener nombre del mes
function nombreMes($mes) {
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    return $meses[$mes];
}

// Función para generar alerta
function mostrarAlerta($tipo, $mensaje) {
    $iconos = [
        'success' => '✓',
        'error' => '✕',
        'warning' => '⚠',
        'info' => 'ℹ'
    ];
    $icono = $iconos[$tipo] ?? 'ℹ';
    return "<div class='alerta alerta-{$tipo}'>{$icono} {$mensaje}</div>";
}
?>