<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if (!esAdmin()) {
    header('Location: listar-clientes.php');
    exit;
}

$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_cliente) {
    try {
        // Verificar si tiene citas asociadas
        $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM citas WHERE id_cliente = :id");
        $stmt->execute([':id' => $id_cliente]);
        $resultado = $stmt->fetch();
        
        if ($resultado['total'] > 0) {
            $_SESSION['mensaje'] = 'No se puede eliminar el cliente porque tiene citas asociadas.';
            $_SESSION['tipo_mensaje'] = 'warning';
        } else {
            $stmt = $conexion->prepare("DELETE FROM clientes WHERE id_cliente = :id");
            $stmt->execute([':id' => $id_cliente]);
            
            $_SESSION['mensaje'] = 'Cliente eliminado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error al eliminar el cliente.';
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-clientes.php');
exit;
?>