<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cita = $_POST['id_cita'];
    
    try {
        $stmt = $conexion->prepare("UPDATE citas SET estado_visita = 'realizada' WHERE id_cita = :id");
        $stmt->execute([':id' => $id_cita]);
        
        $_SESSION['mensaje'] = 'Cita marcada como realizada.';
        $_SESSION['tipo_mensaje'] = 'success';
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error al actualizar la cita.';
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: detalle-cita.php?id=' . $id_cita);
exit;
?>