<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if (!esAdmin()) {
    header('Location: listar-usuarios.php');
    exit;
}

$id_usuario = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_usuario && $id_usuario != $_SESSION['id_usuario']) {
    try {
        // Verificar si tiene citas asociadas
        $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM citas WHERE id_vendedor = :id");
        $stmt->execute([':id' => $id_usuario]);
        $resultado = $stmt->fetch();
        
        if ($resultado['total'] > 0) {
            $_SESSION['mensaje'] = 'No se puede eliminar el usuario porque tiene citas asignadas.';
            $_SESSION['tipo_mensaje'] = 'warning';
        } else {
            $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
            $stmt->execute([':id' => $id_usuario]);
            
            $_SESSION['mensaje'] = 'Usuario eliminado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error al eliminar el usuario.';
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-usuarios.php');
exit;
?>