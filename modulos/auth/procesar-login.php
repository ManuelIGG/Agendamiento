<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once '../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);
    
    try {
        $stmt = $conexion->prepare("SELECT id_usuario, nombre, correo, contrasena, rol, estado FROM usuarios WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch();
        
        if ($usuario && $usuario['contrasena'] === $contrasena) {
            if ($usuario['estado'] === 'activo') {
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['correo'] = $usuario['correo'];
                $_SESSION['rol'] = $usuario['rol'];
                
                header('Location: ../citas/calendario.php');
                exit;
            } else {
                $_SESSION['error_login'] = 'Tu cuenta está inactiva. Contacta al administrador.';
            }
        } else {
            $_SESSION['error_login'] = 'Correo o contraseña incorrectos.';
        }
    } catch (PDOException $e) {
        $_SESSION['error_login'] = 'Error en el sistema. Intenta más tarde.';
    }
}

header('Location: login.php');
exit;
?>