<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuraciones generales del sistema
define('NOMBRE_SISTEMA', 'AraAgrícola - Sistema de Agendamiento');
define('VERSION', '1.0.0');
define('TIMEZONE', 'America/Bogota');
date_default_timezone_set(TIMEZONE);

// Detectar entorno automáticamente
$is_local = ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);

if ($is_local) {
    // Configuración LOCAL
    define('BASE_URL', 'http://localhost/araragricola/');
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $database = "c1601968_cita";
} else {
    // Configuración PRODUCCIÓN
    define('BASE_URL', 'https://araragricola.com/agendar-cita/');
    $host = "localhost";
    $usuario = "c1601968_cita";
    $password = "77meREvodu";
    $database = "c1601968_cita";
}

// URLs base
define('CSS_URL', BASE_URL . 'css/');
define('JS_URL', BASE_URL . 'js/');
define('ASSETS_URL', BASE_URL . 'assets/');

// Roles
define('ROL_ADMIN', 'admin');
define('ROL_VENDEDOR', 'vendedor');

// Estados de citas
define('ESTADO_PENDIENTE', 'pendiente');
define('ESTADO_REALIZADA', 'realizada');
define('ESTADO_CANCELADA', 'cancelada');

// Conexión PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Alias para compatibilidad con código que usa $conexion
    $conexion = $pdo;
    
} catch(PDOException $e) {
    error_log("Error de conexión BD: " . $e->getMessage());
    die("Error en la conexión a la base de datos. Por favor, contacte al administrador.");
}