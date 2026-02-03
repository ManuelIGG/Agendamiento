<?php
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';
require_once '../../config/cloudinary-config.php';

validarSesion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cita   = (int)$_POST['id_cita'];
    $latitud   = isset($_POST['latitud'])  && $_POST['latitud']  !== '' ? (float)$_POST['latitud']  : null;
    $longitud  = isset($_POST['longitud']) && $_POST['longitud'] !== '' ? (float)$_POST['longitud'] : null;

    // ============================================================
    // VALIDAR COORDENADAS
    // ============================================================
    if ($latitud !== null && $longitud !== null) {
        if ($latitud < -90 || $latitud > 90) {
            $_SESSION['mensaje']      = 'Latitud inválida. Debe estar entre -90 y 90.';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: detalle-cita.php?id=' . $id_cita);
            exit;
        }
        if ($longitud < -180 || $longitud > 180) {
            $_SESSION['mensaje']      = 'Longitud inválida. Debe estar entre -180 y 180.';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: detalle-cita.php?id=' . $id_cita);
            exit;
        }
    }

    // ============================================================
    // VERIFICAR QUE LA CITA EXISTA Y ESTÉ PENDIENTE
    // ============================================================
    try {
        $stmtCheck = $conexion->prepare("SELECT estado_visita FROM citas WHERE id_cita = :id");
        $stmtCheck->execute([':id' => $id_cita]);
        $citaActual = $stmtCheck->fetch();

        if (!$citaActual) {
            $_SESSION['mensaje']      = 'Cita no encontrada.';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: listar-citas.php');
            exit;
        }
        if ($citaActual['estado_visita'] === 'realizada') {
            $_SESSION['mensaje']      = 'Esta cita ya fue marcada como realizada.';
            $_SESSION['tipo_mensaje'] = 'warning';
            header('Location: detalle-cita.php?id=' . $id_cita);
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['mensaje']      = 'Error al verificar la cita.';
        $_SESSION['tipo_mensaje'] = 'error';
        header('Location: detalle-cita.php?id=' . $id_cita);
        exit;
    }

    // ============================================================
    // PROCESAR IMAGEN DE EVIDENCIA (opcional)
    // ============================================================
    $evidencia_url       = null;
    $evidencia_public_id = null;

    if (isset($_FILES['evidencia']) && $_FILES['evidencia']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['evidencia']['size'] > 0) {

        // 1) Validar
        $errorValidacion = validarImagenSubida($_FILES['evidencia']);
        if ($errorValidacion !== null) {
            $_SESSION['mensaje']      = $errorValidacion;
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: detalle-cita.php?id=' . $id_cita);
            exit;
        }

        // 2) Subir a Cloudinary
        $resultado = cloudinaryUpload($_FILES['evidencia']['tmp_name']);
        if ($resultado === false) {
            $_SESSION['mensaje']      = 'No se pudo subir la imagen. Por favor inténtelo de nuevo.';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: detalle-cita.php?id=' . $id_cita);
            exit;
        }

        $evidencia_url       = $resultado['url'];
        $evidencia_public_id = $resultado['public_id'];
    }

    // ============================================================
    // ACTUALIZAR LA CITA
    // ============================================================
    try {
        $stmt = $conexion->prepare("
            UPDATE citas
            SET estado_visita        = 'realizada',
                latitud              = :latitud,
                longitud             = :longitud,
                fecha_realizada      = NOW(),
                evidencia_foto       = :evidencia_foto,
                evidencia_public_id  = :evidencia_public_id
            WHERE id_cita = :id
        ");

        $stmt->execute([
            ':id'                   => $id_cita,
            ':latitud'              => $latitud,
            ':longitud'             => $longitud,
            ':evidencia_foto'       => $evidencia_url,
            ':evidencia_public_id'  => $evidencia_public_id,
        ]);

        $mensaje = 'Cita marcada como realizada correctamente.';
        if ($latitud !== null && $longitud !== null) {
            $mensaje .= ' Ubicación registrada: ' . number_format($latitud, 6) . ', ' . number_format($longitud, 6) . '.';
        } else {
            $mensaje .= ' (Sin coordenadas de ubicación).';
        }
        if ($evidencia_url !== null) {
            $mensaje .= ' Evidencia fotográfica guardada.';
        }

        $_SESSION['mensaje']      = $mensaje;
        $_SESSION['tipo_mensaje'] = 'success';

    } catch (PDOException $e) {
        // Si la imagen ya fue subida pero el UPDATE falla, eliminamos de Cloudinary
        if ($evidencia_public_id !== null) {
            cloudinaryDelete($evidencia_public_id);
        }
        $_SESSION['mensaje']      = 'Error al actualizar la cita: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'error';
        error_log("[marcar-realizada] PDO error: " . $e->getMessage());
    }
}

header('Location: detalle-cita.php?id=' . $id_cita);
exit;
?>