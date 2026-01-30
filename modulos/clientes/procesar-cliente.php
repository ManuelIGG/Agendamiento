<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    
    try {
        if ($accion === 'crear') {
            $stmt = $conexion->prepare("
                INSERT INTO clientes (nombre_cliente, id_zona, telefono, direccion, observaciones)
                VALUES (:nombre, :zona, :telefono, :direccion, :observaciones)
            ");
            
            $stmt->execute([
                ':nombre' => limpiarDato($_POST['nombre_cliente']),
                ':zona' => $_POST['id_zona'],
                ':telefono' => limpiarDato($_POST['telefono']),
                ':direccion' => limpiarDato($_POST['direccion']),
                ':observaciones' => limpiarDato($_POST['observaciones'])
            ]);
            
            $_SESSION['mensaje'] = 'Cliente creado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
            
        } elseif ($accion === 'editar') {
            $stmt = $conexion->prepare("
                UPDATE clientes SET 
                    nombre_cliente = :nombre,
                    id_zona = :zona,
                    telefono = :telefono,
                    direccion = :direccion,
                    observaciones = :observaciones
                WHERE id_cliente = :id
            ");
            
            $stmt->execute([
                ':nombre' => limpiarDato($_POST['nombre_cliente']),
                ':zona' => $_POST['id_zona'],
                ':telefono' => limpiarDato($_POST['telefono']),
                ':direccion' => limpiarDato($_POST['direccion']),
                ':observaciones' => limpiarDato($_POST['observaciones']),
                ':id' => $_POST['id_cliente']
            ]);
            
            $_SESSION['mensaje'] = 'Cliente actualizado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }
        
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-clientes.php');
exit;
?>
