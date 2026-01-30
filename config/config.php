<?php
// Configuraciones generales del sistema
define('NOMBRE_SISTEMA', 'AraAgrícola - Sistema de Agendamiento');
define('VERSION', '1.0.0');
define('TIMEZONE', 'America/Bogota');
date_default_timezone_set(TIMEZONE);

// URLs base
define('BASE_URL', 'http://localhost/araragricola/');
define('CSS_URL', BASE_URL . 'css/');
define('JS_URL', BASE_URL . 'js/');
define('ASSETS_URL', BASE_URL . 'assets/');

// Roles
define('ROL_ADMIN', 'administrador');
define('ROL_VENDEDOR', 'vendedor');

// Estados de citas
define('ESTADO_PENDIENTE', 'pendiente');
define('ESTADO_REALIZADA', 'realizada');
define('ESTADO_CANCELADA', 'cancelada');

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>