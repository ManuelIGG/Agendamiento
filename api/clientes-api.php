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
                // Listar todos los clientes
                $id_zona = isset($_GET['id_zona']) ? $_GET['id_zona'] : null;
                
                $sql = "
                    SELECT c.*, z.nombre_zona
                    FROM clientes c
                    INNER JOIN zonas z ON c.id_zona = z.id_zona
                ";
                
                if ($id_zona) {
                    $sql .= " WHERE c.id_zona = :id_zona";
                }
                
                $sql .= " ORDER BY c.nombre_cliente";
                
                $stmt = $conexion->prepare($sql);
                
                if ($id_zona) {
                    $stmt->execute([':id_zona' => $id_zona]);
                } else {
                    $stmt->execute();
                }
                
                $clientes = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $clientes,
                    'total' => count($clientes)
                ]);
                
            } elseif ($accion === 'obtener' && isset($_GET['id'])) {
                // Obtener un cliente específico
                $id = $_GET['id'];
                
                $stmt = $conexion->prepare("
                    SELECT c.*, z.nombre_zona
                    FROM clientes c
                    INNER JOIN zonas z ON c.id_zona = z.id_zona
                    WHERE c.id_cliente = :id
                ");
                
                $stmt->execute([':id' => $id]);
                $cliente = $stmt->fetch();
                
                if ($cliente) {
                    echo json_encode([
                        'success' => true,
                        'data' => $cliente
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Cliente no encontrado']);
                }
                
            } elseif ($accion === 'buscar') {
                // Buscar clientes por nombre
                $termino = isset($_GET['termino']) ? '%' . $_GET['termino'] . '%' : '%';
                
                $stmt = $conexion->prepare("
                    SELECT c.*, z.nombre_zona
                    FROM clientes c
                    INNER JOIN zonas z ON c.id_zona = z.id_zona
                    WHERE c.nombre_cliente LIKE :termino
                    ORDER BY c.nombre_cliente
                    LIMIT 10
                ");
                
                $stmt->execute([':termino' => $termino]);
                $clientes = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $clientes
                ]);
                
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Acción no válida']);
            }
            break;
            
        case 'POST':
            // Crear nuevo cliente
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['nombre_cliente']) || !isset($data['id_zona']) || !isset($data['telefono'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos']);
                exit;
            }
            
            $stmt = $conexion->prepare("
                INSERT INTO clientes (nombre_cliente, id_zona, telefono, direccion, observaciones)
                VALUES (:nombre, :id_zona, :telefono, :direccion, :observaciones)
            ");
            
            $stmt->execute([
                ':nombre' => $data['nombre_cliente'],
                ':id_zona' => $data['id_zona'],
                ':telefono' => $data['telefono'],
                ':direccion' => $data['direccion'] ?? '',
                ':observaciones' => $data['observaciones'] ?? ''
            ]);
            
            $id_cliente = $conexion->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Cliente creado exitosamente',
                'id_cliente' => $id_cliente
            ]);
            break;
            
        case 'PUT':
            // Actualizar cliente
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id_cliente'])) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de cliente requerido']);
                exit;
            }
            
            $stmt = $conexion->prepare("
                UPDATE clientes SET
                    nombre_cliente = :nombre,
                    id_zona = :id_zona,
                    telefono = :telefono,
                    direccion = :direccion,
                    observaciones = :observaciones
                WHERE id_cliente = :id_cliente
            ");
            
            $stmt->execute([
                ':nombre' => $data['nombre_cliente'],
                ':id_zona' => $data['id_zona'],
                ':telefono' => $data['telefono'],
                ':direccion' => $data['direccion'],
                ':observaciones' => $data['observaciones'],
                ':id_cliente' => $data['id_cliente']
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cliente actualizado exitosamente'
            ]);
            break;
            
        case 'DELETE':
            // Eliminar cliente
            if (!esAdmin()) {
                http_response_code(403);
                echo json_encode(['error' => 'No tiene permisos para eliminar clientes']);
                exit;
            }
            
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de cliente requerido']);
                exit;
            }
            
            // Verificar si tiene citas
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM citas WHERE id_cliente = :id");
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch();
            
            if ($resultado['total'] > 0) {
                http_response_code(409);
                echo json_encode(['error' => 'El cliente tiene citas asociadas']);
                exit;
            }
            
            $stmt = $conexion->prepare("DELETE FROM clientes WHERE id_cliente = :id");
            $stmt->execute([':id' => $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cliente eliminado exitosamente'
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
