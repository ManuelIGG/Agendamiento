<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if (!esAdmin()) {
    header('Location: listar-zonas.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    
    try {
        if ($accion === 'crear') {
            $stmt = $conexion->prepare("
                INSERT INTO zonas (nombre_zona, descripcion)
                VALUES (:nombre, :descripcion)
            ");
            
            $stmt->execute([
                ':nombre' => limpiarDato($_POST['nombre_zona']),
                ':descripcion' => limpiarDato($_POST['descripcion'])
            ]);
            
            $_SESSION['mensaje'] = 'Zona creada exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }
        
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
}
header('Location: listar-zonas.php');
exit;
?>