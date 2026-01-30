<?php
$host = "localhost";
$dbname = "c1601968_cita";
$username = "root";
$password = "";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // echo "Conexión exitosa"; // Solo para pruebas
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>
