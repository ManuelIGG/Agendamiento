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
                INSERT INTO citas (id_cliente, id_vendedor, fecha, hora, observaciones, estado_visita, creada_por)
                VALUES (:id_cliente, :id_vendedor, :fecha, :hora, :observaciones, 'pendiente', :creada_por)
            ");

            $stmt->execute([
                ':id_cliente' => $_POST['id_cliente'],
                ':id_vendedor' => $_POST['id_vendedor'],
                ':fecha' => $_POST['fecha'],
                ':hora' => $_POST['hora'],
                ':observaciones' => limpiarDato($_POST['observaciones']),
                ':creada_por' => $_SESSION['id_usuario']
            ]);

            $_SESSION['mensaje'] = 'Cita creada exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';

        } elseif ($accion === 'editar') {
            // Verificar estado actual
            $stmtCheck = $conexion->prepare("SELECT estado_visita FROM citas WHERE id_cita = :id_cita");
            $stmtCheck->execute([':id_cita' => $_POST['id_cita']]);
            $citaActual = $stmtCheck->fetch();

            if ($citaActual && $citaActual['estado_visita'] === 'realizada') {
                $_SESSION['mensaje'] = 'No puedes editar una cita que ya ha sido marcada como realizada.';
                $_SESSION['tipo_mensaje'] = 'warning';
                header('Location: listar-citas.php');
                exit;
            }

            // ⚙️ Nuevo control de rol:
            $rolUsuario = $_SESSION['rol'];
            $nuevoEstado = $_POST['estado_visita'];

            // Si el usuario es vendedor y está intentando poner un estado distinto de 'realizada'
            if ($rolUsuario === 'vendedor' && $nuevoEstado !== 'realizada') {
                $_SESSION['mensaje'] = 'Solo el administrador puede cambiar el estado de la cita.';
                $_SESSION['tipo_mensaje'] = 'warning';
                header('Location: listar-citas.php');
                exit;
            }

            // Si pasa las validaciones, se permite actualizar
            $stmt = $conexion->prepare("
                UPDATE citas SET 
                    id_cliente = :id_cliente,
                    id_vendedor = :id_vendedor,
                    fecha = :fecha,
                    hora = :hora,
                    observaciones = :observaciones,
                    estado_visita = :estado_visita
                WHERE id_cita = :id_cita
            ");

            $stmt->execute([
                ':id_cliente' => $_POST['id_cliente'],
                ':id_vendedor' => $_POST['id_vendedor'],
                ':fecha' => $_POST['fecha'],
                ':hora' => $_POST['hora'],
                ':observaciones' => limpiarDato($_POST['observaciones']),
                ':estado_visita' => $_POST['estado_visita'],
                ':id_cita' => $_POST['id_cita']
            ]);

            $_SESSION['mensaje'] = 'Cita actualizada exitosamente.';
            $_SESSION['tipo_mensaje'] = 'success';
        }


    } catch (PDOException $e) {
        $_SESSION['mensaje'] = 'Error: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
    }
}

header('Location: listar-citas.php');
exit;
?>
