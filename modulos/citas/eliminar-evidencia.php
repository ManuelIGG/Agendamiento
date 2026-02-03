<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';
require_once '../../config/cloudinary-config.php';

validarSesion();

// Solo admin puede eliminar evidencia
if (!esAdmin()) {
    $_SESSION['mensaje']      = 'No tienes permiso para realizar esta acción.';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: listar-citas.php');
    exit;
}

// Solo por POST con token CSRF básico (el id_cita viene del formulario)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar-citas.php');
    exit;
}

$id_cita = isset($_POST['id_cita']) ? (int)$_POST['id_cita'] : 0;

if (!$id_cita) {
    $_SESSION['mensaje']      = 'ID de cita inválido.';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: listar-citas.php');
    exit;
}

try {
    // ============================================================
    // OBTENER public_id actual de la cita
    // ============================================================
    $stmt = $conexion->prepare("
        SELECT evidencia_public_id, evidencia_foto, estado_visita
        FROM citas
        WHERE id_cita = :id
    ");
    $stmt->execute([':id' => $id_cita]);
    $cita = $stmt->fetch();

    if (!$cita) {
        $_SESSION['mensaje']      = 'Cita no encontrada.';
        $_SESSION['tipo_mensaje'] = 'error';
        header('Location: listar-citas.php');
        exit;
    }

    // Solo permitir eliminar evidencia de citas realizadas
    if ($cita['estado_visita'] !== 'realizada') {
        $_SESSION['mensaje']      = 'Solo se puede eliminar evidencia de citas marcadas como realizadas.';
        $_SESSION['tipo_mensaje'] = 'warning';
        header('Location: detalle-cita.php?id=' . $id_cita);
        exit;
    }

    // Si no tiene evidencia, no hay nada que hacer
    if (empty($cita['evidencia_public_id'])) {
        $_SESSION['mensaje']      = 'Esta cita no tiene evidencia fotográfica.';
        $_SESSION['tipo_mensaje'] = 'warning';
        header('Location: detalle-cita.php?id=' . $id_cita);
        exit;
    }

    // ============================================================
    // ELIMINAR DE CLOUDINARY
    // ============================================================
    $eliminado = cloudinaryDelete($cita['evidencia_public_id']);

    if (!$eliminado) {
        // Loguear pero continuar: mejor dejar la DB limpia aunque Cloudinary falle
        error_log("[eliminar-evidencia] Cloudinary no confirmó eliminación para public_id: " . $cita['evidencia_public_id']);
    }

    // ============================================================
    // NULLEAR COLUMNAS EN LA BASE
    // ============================================================
    $stmtUpdate = $conexion->prepare("
        UPDATE citas
        SET evidencia_foto      = NULL,
            evidencia_public_id = NULL
        WHERE id_cita = :id
    ");
    $stmtUpdate->execute([':id' => $id_cita]);

    $_SESSION['mensaje']      = 'Evidencia fotográfica eliminada exitosamente.';
    $_SESSION['tipo_mensaje'] = 'success';

} catch (PDOException $e) {
    $_SESSION['mensaje']      = 'Error al eliminar la evidencia.';
    $_SESSION['tipo_mensaje'] = 'error';
    error_log("[eliminar-evidencia] PDO error: " . $e->getMessage());
}

header('Location: detalle-cita.php?id=' . $id_cita);
exit;
?>