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
            // ============================================
            // OBTENER TIPO DE CITA (NUEVO)
            // ============================================
            $tipo_cita = $_POST['tipo_cita'] ?? 'cliente';
            
            // Validar tipo de cita
            if (!in_array($tipo_cita, ['cliente', 'evento'])) {
                $_SESSION['mensaje'] = 'Tipo de cita inválido.';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: crear-cita.php');
                exit;
            }
            
            // Variables comunes
            $fecha = $_POST['fecha'];
            $hora = $_POST['hora'];
            $observaciones = limpiarDato($_POST['observaciones']);
            
            // Variables específicas por tipo
            $id_cliente = null;
            $id_vendedor = null;
            $nombre_evento = null;
            $ubicacion_evento = null;
            
            // ============================================
            // PROCESAMIENTO SEGÚN TIPO DE CITA
            // ============================================
            if ($tipo_cita === 'cliente') {
                // ========================================
                // TIPO: CLIENTE (Lógica original)
                // ========================================
                $id_cliente = (int)$_POST['id_cliente'];
                
                if (empty($id_cliente)) {
                    $_SESSION['mensaje'] = 'Debes seleccionar un cliente.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cita.php');
                    exit;
                }
                
                // Obtener vendedor
                if ($rol_usuario === 'admin') {
                    $id_vendedor = (int)$_POST['id_vendedor'];
                    if (empty($id_vendedor)) {
                        $_SESSION['mensaje'] = 'Debes seleccionar un vendedor.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: crear-cita.php');
                        exit;
                    }
                } else {
                    $id_vendedor = $id_usuario;
                }
                
                // VALIDACIÓN 1: Verificar que el vendedor sea el usuario actual (si no es admin)
                if ($rol_usuario !== 'admin' && $id_vendedor != $id_usuario) {
                    $_SESSION['mensaje'] = 'No puedes crear citas para otros vendedores.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cita.php');
                    exit;
                }
                
                // VALIDACIÓN 2: Verificar que el cliente pertenezca a la zona del vendedor
                if ($rol_usuario !== 'admin') {
                    // Obtener zona del vendedor
                    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
                    $stmt_zona->execute([$id_usuario]);
                    $usuario_zona = $stmt_zona->fetch();
                    
                    if (!$usuario_zona || !$usuario_zona['id_zona']) {
                        $_SESSION['mensaje'] = 'No tienes una zona asignada.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: crear-cita.php');
                        exit;
                    }
                    
                    // Verificar que el cliente esté en la zona del vendedor
                    $stmt_cliente = $conexion->prepare("SELECT id_zona FROM clientes WHERE id_cliente = ?");
                    $stmt_cliente->execute([$id_cliente]);
                    $cliente_zona = $stmt_cliente->fetch();
                    
                    if (!$cliente_zona || $cliente_zona['id_zona'] != $usuario_zona['id_zona']) {
                        $_SESSION['mensaje'] = 'El cliente no pertenece a tu zona.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: crear-cita.php');
                        exit;
                    }
                }
                
            } else {
                // ========================================
                // TIPO: EVENTO (Nueva funcionalidad)
                // ========================================
                $nombre_evento = trim($_POST['nombre_evento'] ?? '');
                $ubicacion_evento = trim($_POST['ubicacion_evento'] ?? '') ?: null;
                
                if (empty($nombre_evento)) {
                    $_SESSION['mensaje'] = 'Debes escribir el nombre del evento o lugar.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cita.php');
                    exit;
                }
                
                if (strlen($nombre_evento) > 200) {
                    $_SESSION['mensaje'] = 'El nombre del evento es demasiado largo (máximo 200 caracteres).';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: crear-cita.php');
                    exit;
                }
                
                // Obtener vendedor para evento
                if ($rol_usuario === 'admin') {
                    $id_vendedor = (int)$_POST['id_vendedor_evento'];
                    if (empty($id_vendedor)) {
                        $_SESSION['mensaje'] = 'Debes seleccionar un vendedor.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: crear-cita.php');
                        exit;
                    }
                } else {
                    $id_vendedor = $id_usuario;
                }
            }
            
            // ============================================
            // VALIDACIONES COMUNES
            // ============================================
            
            // Validar vendedor activo
            $stmt_validar_vendedor = $conexion->prepare("
                SELECT id_usuario 
                FROM usuarios 
                WHERE id_usuario = ? AND rol = 'vendedor' AND estado = 'activo'
            ");
            $stmt_validar_vendedor->execute([$id_vendedor]);
            if (!$stmt_validar_vendedor->fetch()) {
                $_SESSION['mensaje'] = 'El vendedor seleccionado no es válido.';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: crear-cita.php');
                exit;
            }
            
            // Validar fecha y hora (no en el pasado)
            $fecha_hora_cita = $fecha . ' ' . $hora;
            $fecha_hora_actual = date('Y-m-d H:i:s');
            
            if (strtotime($fecha_hora_cita) < strtotime($fecha_hora_actual)) {
                $_SESSION['mensaje'] = 'No puedes crear una cita en el pasado.';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: crear-cita.php');
                exit;
            }
            
            // ============================================
            // INSERTAR CITA
            // ============================================
            $stmt = $conexion->prepare("
                INSERT INTO citas (
                    tipo_cita,
                    id_cliente,
                    nombre_evento,
                    ubicacion_evento,
                    id_vendedor,
                    fecha,
                    hora,
                    observaciones,
                    estado_visita,
                    creada_por
                ) VALUES (
                    :tipo_cita,
                    :id_cliente,
                    :nombre_evento,
                    :ubicacion_evento,
                    :id_vendedor,
                    :fecha,
                    :hora,
                    :observaciones,
                    'pendiente',
                    :creada_por
                )
            ");

            $stmt->execute([
                ':tipo_cita' => $tipo_cita,
                ':id_cliente' => $id_cliente,
                ':nombre_evento' => $nombre_evento,
                ':ubicacion_evento' => $ubicacion_evento,
                ':id_vendedor' => $id_vendedor,
                ':fecha' => $fecha,
                ':hora' => $hora,
                ':observaciones' => $observaciones,
                ':creada_por' => $id_usuario
            ]);

            // Mensaje de éxito personalizado
            if ($tipo_cita === 'cliente') {
                $_SESSION['mensaje'] = 'Cita con cliente creada exitosamente.';
            } else {
                $_SESSION['mensaje'] = 'Cita para evento creada exitosamente.';
            }
            $_SESSION['tipo_mensaje'] = 'success';

        } elseif ($accion === 'editar') {
            // ============================================
            // EDITAR CITA
            // ============================================
            $id_cita = (int)$_POST['id_cita'];
            $fecha = $_POST['fecha'];
            $hora = $_POST['hora'];
            $observaciones = limpiarDato($_POST['observaciones']);
            $nuevo_estado = $_POST['estado_visita'];
            
            // ============================================
            // OBTENER INFORMACIÓN ACTUAL DE LA CITA
            // ============================================
            $stmtCheck = $conexion->prepare("
                SELECT 
                    c.estado_visita, 
                    c.id_vendedor, 
                    c.tipo_cita,
                    c.id_cliente,
                    cl.id_zona 
                FROM citas c
                LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
                WHERE c.id_cita = ?
            ");
            $stmtCheck->execute([$id_cita]);
            $citaActual = $stmtCheck->fetch();

            if (!$citaActual) {
                $_SESSION['mensaje'] = 'Cita no encontrada.';
                $_SESSION['tipo_mensaje'] = 'error';
                header('Location: listar-citas.php');
                exit;
            }
            
            // ============================================
            // VALIDACIÓN 1: No editar citas realizadas
            // ============================================
            if ($citaActual['estado_visita'] === 'realizada') {
                $_SESSION['mensaje'] = 'No puedes editar una cita que ya ha sido marcada como realizada.';
                $_SESSION['tipo_mensaje'] = 'warning';
                header('Location: listar-citas.php');
                exit;
            }
            
            // ============================================
            // PROCESAR SEGÚN TIPO DE CITA
            // ============================================
            $id_cliente = null;
            $id_vendedor = null;
            $nombre_evento = null;
            $ubicacion_evento = null;
            
            if ($citaActual['tipo_cita'] === 'cliente') {
                // Editar cita de cliente
                $id_cliente = (int)$_POST['id_cliente'];
                
                // Obtener vendedor
                if ($rol_usuario === 'admin') {
                    $id_vendedor = (int)$_POST['id_vendedor'];
                } else {
                    $id_vendedor = $id_usuario;
                }
                
                // VALIDACIÓN 2: Verificar permisos del vendedor
                if ($rol_usuario !== 'admin') {
                    // Obtener zona del vendedor actual
                    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
                    $stmt_zona->execute([$id_usuario]);
                    $usuario_zona = $stmt_zona->fetch();
                    
                    if (!$usuario_zona || !$usuario_zona['id_zona']) {
                        $_SESSION['mensaje'] = 'No tienes una zona asignada.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: listar-citas.php');
                        exit;
                    }
                    
                    // Verificar que la cita pertenezca a la zona del vendedor
                    if ($citaActual['id_zona'] != $usuario_zona['id_zona']) {
                        $_SESSION['mensaje'] = 'No tienes permiso para editar esta cita.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: listar-citas.php');
                        exit;
                    }
                    
                    // Verificar que no intente cambiar el vendedor
                    if ($id_vendedor != $id_usuario) {
                        $_SESSION['mensaje'] = 'No puedes asignar citas a otros vendedores.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: editar-cita.php?id=' . $id_cita);
                        exit;
                    }
                    
                    // Verificar que el nuevo cliente pertenezca a su zona
                    $stmt_nuevo_cliente = $conexion->prepare("SELECT id_zona FROM clientes WHERE id_cliente = ?");
                    $stmt_nuevo_cliente->execute([$id_cliente]);
                    $nuevo_cliente_zona = $stmt_nuevo_cliente->fetch();
                    
                    if (!$nuevo_cliente_zona || $nuevo_cliente_zona['id_zona'] != $usuario_zona['id_zona']) {
                        $_SESSION['mensaje'] = 'El cliente seleccionado no pertenece a tu zona.';
                        $_SESSION['tipo_mensaje'] = 'error';
                        header('Location: editar-cita.php?id=' . $id_cita);
                        exit;
                    }
                    
                    // Vendedor solo puede cambiar estado a 'realizada'
                    if ($nuevo_estado !== 'realizada' && $nuevo_estado !== $citaActual['estado_visita']) {
                        $_SESSION['mensaje'] = 'Solo puedes marcar la cita como realizada. Para otros cambios contacta al administrador.';
                        $_SESSION['tipo_mensaje'] = 'warning';
                        header('Location: editar-cita.php?id=' . $id_cita);
                        exit;
                    }
                }
                
            } else {
                // Editar cita de evento
                $nombre_evento = trim($_POST['nombre_evento'] ?? '');
                $ubicacion_evento = trim($_POST['ubicacion_evento'] ?? '') ?: null;
                
                if (empty($nombre_evento)) {
                    $_SESSION['mensaje'] = 'Debes escribir el nombre del evento.';
                    $_SESSION['tipo_mensaje'] = 'error';
                    header('Location: editar-cita.php?id=' . $id_cita);
                    exit;
                }
                
                // Obtener vendedor
                if ($rol_usuario === 'admin') {
                    $id_vendedor = (int)$_POST['id_vendedor_evento'];
                } else {
                    $id_vendedor = $id_usuario;
                    
                    // Vendedor solo puede cambiar estado a 'realizada'
                    if ($nuevo_estado !== 'realizada' && $nuevo_estado !== $citaActual['estado_visita']) {
                        $_SESSION['mensaje'] = 'Solo puedes marcar la cita como realizada. Para otros cambios contacta al administrador.';
                        $_SESSION['tipo_mensaje'] = 'warning';
                        header('Location: editar-cita.php?id=' . $id_cita);
                        exit;
                    }
                }
            }

            // ============================================
            // ACTUALIZAR CITA
            // ============================================
            $stmt = $conexion->prepare("
                UPDATE citas SET 
                    id_cliente = :id_cliente,
                    nombre_evento = :nombre_evento,
                    ubicacion_evento = :ubicacion_evento,
                    id_vendedor = :id_vendedor,
                    fecha = :fecha,
                    hora = :hora,
                    observaciones = :observaciones,
                    estado_visita = :estado_visita
                WHERE id_cita = :id_cita
            ");

            $stmt->execute([
                ':id_cliente' => $id_cliente,
                ':nombre_evento' => $nombre_evento,
                ':ubicacion_evento' => $ubicacion_evento,
                ':id_vendedor' => $id_vendedor,
                ':fecha' => $fecha,
                ':hora' => $hora,
                ':observaciones' => $observaciones,
                ':estado_visita' => $nuevo_estado,
                ':id_cita' => $id_cita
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