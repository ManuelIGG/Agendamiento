<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if (!esAdmin()) {
    header('Location: listar-citas.php');
    exit;
}

$id_cita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_cita) {
    try {
        $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita = :id");
        $stmt->execute([':id' => $id_cita]);
        
        $_SESSION['mensaje'] = 'Cita eliminada exitosamente.';
        $_SESSION['tipo_mensaje'] = 'success';
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error al eliminar la cita.';
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-citas.php');
exit;
?>