<?php
header('Content-Type: application/json');
session_start();

require_once '../config/conexion.php';
require_once '../includes/funciones.php';

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

try {
    switch ($metodo) {
        case 'GET':
            if ($accion === 'listar') {
                // Listar todas las citas
                $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : null;
                $id_vendedor = isset($_GET['id_vendedor']) ? $_GET['id_vendedor'] : null;
                $estado = isset($_GET['estado']) ? $_GET['estado'] : null;
                
                $sql = "
                    SELECT c.*, cl.nombre_cliente, u.nombre as vendedor, z.nombre_zona
                    FROM citas c
                    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
                    INNER JOIN zonas z ON cl.id_zona = z.id_zona
                    WHERE 1=1
                ";
                
                $params = [];
                
                if ($fecha) {
                    $sql .= " AND c.fecha = :fecha";
                    $params[':fecha'] = $fecha;
                }
                
                if ($id_vendedor) {
                    $sql .= " AND c.id_vendedor = :id_vendedor";
                    $params[':id_vendedor'] = $id_vendedor;
                }
                
                if ($estado) {
                    $sql .= " AND c.estado_visita = :estado";
                    $params[':estado'] = $estado;
                }
                
                $sql .= " ORDER BY c.fecha DESC, c.hora DESC";
                
                $stmt = $conexion->prepare($sql);
                $stmt->execute($params);
                $citas = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $citas,
                    'total' => count($citas)
                ]);
                
            } elseif ($accion === 'obtener' && isset($_GET['id'])) {
                // Obtener una cita específica
                $id = $_GET['id'];
                
                $stmt = $conexion->prepare("
                    SELECT c.*, cl.nombre_cliente, cl.telefono, cl.direccion,
                           u.nombre as vendedor, z.nombre_zona
                    FROM citas c
                    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
                    INNER JOIN zonas z ON cl.id_zona = z.id_zona
                    WHERE c.id_cita = :id
                ");
                
                $stmt->execute([':id' => $id]);
                $cita = $stmt->fetch();
                
                if ($cita) {
                    echo json_encode([
                        'success' => true,
                        'data' => $cita
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Cita no encontrada']);
                }
                
            } elseif ($accion === 'mes') {
                // Obtener citas de un mes específico
                $mes = isset($_GET['mes']) ? $_GET['mes'] : date('n');
                $anio = isset($_GET['anio']) ? $_GET['anio'] : date('Y');
                
                $stmt = $conexion->prepare("
                    SELECT c.*, cl.nombre_cliente, u.nombre as vendedor
                    FROM citas c
                    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
                    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
                    WHERE MONTH(c.fecha) = :mes AND YEAR(c.fecha) = :anio
                ");
                
                $stmt->execute([':mes' => $mes, ':anio' => $anio]);
                $citas = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $citas,
                    'mes' => $mes,
                    'anio' => $anio
                ]);
                
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Acción no válida']);
            }
            break;
            
        case 'POST':
            // Crear nueva cita
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id_cliente']) || !isset($data['id_vendedor']) || 
                !isset($data['fecha']) || !isset($data['hora'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos']);
                exit;
            }
            
            $stmt = $conexion->prepare("
                INSERT INTO citas (id_cliente, id_vendedor, fecha, hora, observaciones, estado_visita, creada_por)
                VALUES (:id_cliente, :id_vendedor, :fecha, :hora, :observaciones, 'pendiente', :creada_por)
            ");
            
            $stmt->execute([
                ':id_cliente' => $data['id_cliente'],
                ':id_vendedor' => $data['id_vendedor'],
                ':fecha' => $data['fecha'],
                ':hora' => $data['hora'],
                ':observaciones' => $data['observaciones'] ?? '',
                ':creada_por' => $_SESSION['id_usuario']
            ]);
            
            $id_cita = $conexion->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Cita creada exitosamente',
                'id_cita' => $id_cita
            ]);
            break;
            
        case 'PUT':
            // Actualizar cita
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id_cita'])) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de cita requerido']);
                exit;
            }
            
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
                ':id_cliente' => $data['id_cliente'],
                ':id_vendedor' => $data['id_vendedor'],
                ':fecha' => $data['fecha'],
                ':hora' => $data['hora'],
                ':observaciones' => $data['observaciones'],
                ':estado_visita' => $data['estado_visita'],
                ':id_cita' => $data['id_cita']
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cita actualizada exitosamente'
            ]);
            break;
            
        case 'DELETE':
            // Eliminar cita
            if (!esAdmin()) {
                http_response_code(403);
                echo json_encode(['error' => 'No tiene permisos para eliminar citas']);
                exit;
            }
            
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de cita requerido']);
                exit;
            }
            
            $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita = :id");
            $stmt->execute([':id' => $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cita eliminada exitosamente'
            ]);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            break;
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error en el servidor',
        'message' => $e->getMessage()
    ]);
}
?>