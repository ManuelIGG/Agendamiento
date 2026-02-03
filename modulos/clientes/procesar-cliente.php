<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    $id_usuario = $_SESSION['id_usuario'];
    $rol_usuario = $_SESSION['rol'];
    
    try {
        if ($accion === 'crear') {
            $id_zona = (int)$_POST['id_zona'];
            
            // VALIDACIÓN: Verificar que el vendedor solo cree clientes en su zona
            if ($rol_usuario !== 'admin') {
                $stmt_check = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
                $stmt_check->execute([$id_usuario]);
                $usuario_zona = $stmt_check->fetch();
                
                // Si el vendedor no tiene zona asignada
                if (!$usuario_zona || !$usuario_zona['id_zona']) {
                    $_SESSION['mensaje'] = 'No tienes una zona asignada. Contacta al administrador.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cliente.php');
                    exit;
                }
                
                // Si intenta crear en una zona diferente a la suya
                if ($usuario_zona['id_zona'] != $id_zona) {
                    $_SESSION['mensaje'] = 'No tienes permiso para crear clientes en esta zona.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cliente.php');
                    exit;
                }
            }
            
            $stmt = $conexion->prepare("
                INSERT INTO clientes (nombre_cliente, id_zona, telefono, direccion, observaciones)
                VALUES (:nombre, :zona, :telefono, :direccion, :observaciones)
            ");
            
            $stmt->execute([
                ':nombre' => limpiarDato($_POST['nombre_cliente']),
                ':zona' => $id_zona,
                ':telefono' => limpiarDato($_POST['telefono']),
                ':direccion' => limpiarDato($_POST['direccion']),
                ':observaciones' => limpiarDato($_POST['observaciones'])
            ]);
            
            $_SESSION['mensaje'] = 'Cliente creado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
            
        } elseif ($accion === 'editar') {
            $id_cliente = (int)$_POST['id_cliente'];
            $id_zona = (int)$_POST['id_zona'];
            
            // VALIDACIÓN: Verificar permisos para editar
            if ($rol_usuario !== 'admin') {
                // Obtener la zona del vendedor
                $stmt_check = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
                $stmt_check->execute([$id_usuario]);
                $usuario_zona = $stmt_check->fetch();
                
                if (!$usuario_zona || !$usuario_zona['id_zona']) {
                    $_SESSION['mensaje'] = 'No tienes una zona asignada.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: listar-clientes.php');
                    exit;
                }
                
                // Verificar que el cliente pertenezca a la zona del vendedor
                $stmt_cliente = $conexion->prepare("SELECT id_zona FROM clientes WHERE id_cliente = ?");
                $stmt_cliente->execute([$id_cliente]);
                $cliente_actual = $stmt_cliente->fetch();
                
                if (!$cliente_actual || $cliente_actual['id_zona'] != $usuario_zona['id_zona']) {
                    $_SESSION['mensaje'] = 'No tienes permiso para editar este cliente.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: listar-clientes.php');
                    exit;
                }
                
                // Verificar que no intente cambiar la zona
                if ($id_zona != $usuario_zona['id_zona']) {
                    $_SESSION['mensaje'] = 'No puedes cambiar la zona del cliente.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: editar-cliente.php?id=' . $id_cliente);
                    exit;
                }
            }
            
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
                ':zona' => $id_zona,
                ':telefono' => limpiarDato($_POST['telefono']),
                ':direccion' => limpiarDato($_POST['direccion']),
                ':observaciones' => limpiarDato($_POST['observaciones']),
                ':id' => $id_cliente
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