<?php
// Configuración de base de datos
$host = "localhost";
$usuario = "c1601968_cita";
$password = "77meREvodu";
$database = "c1601968_cita";

// Conexión PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}


// Alias para compatibilidad
$conexion = $pdo;  // ← AGREGA ESTA LÍNEA
?>