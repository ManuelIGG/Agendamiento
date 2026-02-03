<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require_once '../../config/config.php';

// Si ya hay sesión, redirigir al calendario    
if (isset($_SESSION['id_usuario'])) {
    header('Location: ../citas/calendario.php');
    exit;
}

$error = '';
if (isset($_SESSION['error_login'])) {
    $error = $_SESSION['error_login'];
    unset($_SESSION['error_login']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo NOMBRE_SISTEMA; ?></title>
    <link rel="stylesheet" href="../../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-header img.logo-img {
            width: 200px;
            height: auto;
            display: block;
            margin: 0 auto 10px auto;
        }

        .btn-volver {
            display: inline-block;
            background-color: #2e7d32;
            color: #fff;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            transition: background-color 0.3s;
        }

        .btn-volver:hover {
            background-color: #256628;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <img src="https://araragricola.com/wp-content/uploads/2025/03/logo-arar-ultimo-web1.png" alt="Arar Agrícola" class="logo-img">
                <p>Sistema de Agendamiento de Visitas</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form action="procesar-login.php" method="POST" class="login-form">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="usuario@araagricola.com">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Contraseña</label>
                    <input type="password" name="contrasena" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </button>
            </form>

            <div style="text-align:center;">
                <a href="https://araragricola.com" class="btn-volver">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
            
            <div class="login-footer">
            <p>&copy; <?php echo date('Y'); ?> AraAgrícola. Todos los derechos reservados.</p>
            <p>Ing. Manuel Gomez</p>
        </div>
        <style>
            .login-footer p {
                margin: 5px 0;
                font-size: 14px;
                color: #000000;
                text-shadow: 1px 1px 3px rgba(0, 184, 18, 0.5);
            }
        </style>
        </div>
    </div>
</body>
</html>
