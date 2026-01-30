<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

validarSesion();

if (!esAdmin()) {
    header('Location: listar-usuarios.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    
    try {
        if ($accion === 'crear') {
            // Verificar si el correo ya existe
            $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE correo = :correo");
            $stmt->execute([':correo' => $_POST['correo']]);
            
            if ($stmt->fetch()) {
                $_SESSION['mensaje'] = 'El correo electrónico ya está registrado.';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: crear-usuario.php');
                exit;
            }
            
            $contrasenaHash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
            
            $stmt = $conexion->prepare("
                INSERT INTO usuarios (nombre, correo, contrasena, rol, estado)
                VALUES (:nombre, :correo, :contrasena, :rol, :estado)
            ");
            
            $stmt->execute([
                ':nombre' => limpiarDato($_POST['nombre']),
                ':correo' => limpiarDato($_POST['correo']),
                ':contrasena' => $contrasenaHash,
                ':rol' => $_POST['rol'],
                ':estado' => $_POST['estado']
            ]);
            
            $_SESSION['mensaje'] = 'Usuario creado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
            
        } elseif ($accion === 'editar') {
            if (!empty($_POST['contrasena'])) {
                $contrasenaHash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
                $stmt = $conexion->prepare("
                    UPDATE usuarios SET 
                        nombre = :nombre,
                        correo = :correo,
                        contrasena = :contrasena,
                        rol = :rol,
                        estado = :estado
                    WHERE id_usuario = :id
                ");
                
                $stmt->execute([
                    ':nombre' => limpiarDato($_POST['nombre']),
                    ':correo' => limpiarDato($_POST['correo']),
                    ':contrasena' => $contrasenaHash,
                    ':rol' => $_POST['rol'],
                    ':estado' => $_POST['estado'],
                    ':id' => $_POST['id_usuario']
                ]);
            } else {
                $stmt = $conexion->prepare("
                    UPDATE usuarios SET 
                        nombre = :nombre,
                        correo = :correo,
                        rol = :rol,
                        estado = :estado
                    WHERE id_usuario = :id
                ");
                
                $stmt->execute([
                    ':nombre' => limpiarDato($_POST['nombre']),
                    ':correo' => limpiarDato($_POST['correo']),
                    ':rol' => $_POST['rol'],
                    ':estado' => $_POST['estado'],
                    ':id' => $_POST['id_usuario']
                ]);
            }
            
            $_SESSION['mensaje'] = 'Usuario actualizado exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }
        
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-usuarios.php');
exit;
?>