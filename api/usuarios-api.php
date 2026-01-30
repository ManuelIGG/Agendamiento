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
                // Listar todos los usuarios
                $rol = isset($_GET['rol']) ? $_GET['rol'] : null;
                
                $sql = "SELECT id_usuario, nombre, correo, rol, estado FROM usuarios";
                
                if ($rol) {
                    $sql .= " WHERE rol = :rol";
                }
                
                $sql .= " ORDER BY nombre";
                
                $stmt = $conexion->prepare($sql);
                
                if ($rol) {
                    $stmt->execute([':rol' => $rol]);
                } else {
                    $stmt->execute();
                }
                
                $usuarios = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $usuarios,
                    'total' => count($usuarios)
                ]);
                
            } elseif ($accion === 'obtener' && isset($_GET['id'])) {
                // Obtener un usuario específico
                $id = $_GET['id'];
                
                $stmt = $conexion->prepare("
                    SELECT id_usuario, nombre, correo, rol, estado, fecha_creacion
                    FROM usuarios
                    WHERE id_usuario = :id
                ");
                
                $stmt->execute([':id' => $id]);
                $usuario = $stmt->fetch();
                
                if ($usuario) {
                    echo json_encode([
                        'success' => true,
                        'data' => $usuario
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Usuario no encontrado']);
                }
                
            } elseif ($accion === 'vendedores') {
                // Obtener solo vendedores activos
                $stmt = $conexion->prepare("
                    SELECT id_usuario, nombre, correo
                    FROM usuarios
                    WHERE rol = 'vendedor' AND estado = 'activo'
                    ORDER BY nombre
                ");
                
                $stmt->execute();
                $vendedores = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'data' => $vendedores
                ]);
                
            } elseif ($accion === 'perfil') {
                // Obtener perfil del usuario actual
                $id = $_SESSION['id_usuario'];
                
                $stmt = $conexion->prepare("
                    SELECT id_usuario, nombre, correo, rol, estado, fecha_creacion
                    FROM usuarios
                    WHERE id_usuario = :id
                ");
                
                $stmt->execute([':id' => $id]);
                $usuario = $stmt->fetch();
                
                echo json_encode([
                    'success' => true,
                    'data' => $usuario
                ]);
                
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Acción no válida']);
            }
            break;
            
        case 'POST':
            // Crear nuevo usuario (solo admin)
            if (!esAdmin()) {
                http_response_code(403);
                echo json_encode(['error' => 'No tiene permisos para crear usuarios']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['nombre']) || !isset($data['correo']) || 
                !isset($data['contrasena']) || !isset($data['rol'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Datos incompletos']);
                exit;
            }
            
            // Verificar si el correo ya existe
            $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE correo = :correo");
            $stmt->execute([':correo' => $data['correo']]);
            
            if ($stmt->fetch()) {
                http_response_code(409);
                echo json_encode(['error' => 'El correo ya está registrado']);
                exit;
            }
            
            $contrasenaHash = password_hash($data['contrasena'], PASSWORD_DEFAULT);
            
            $stmt = $conexion->prepare("
                INSERT INTO usuarios (nombre, correo, contrasena, rol, estado)
                VALUES (:nombre, :correo, :contrasena, :rol, :estado)
            ");
            
            $stmt->execute([
                ':nombre' => $data['nombre'],
                ':correo' => $data['correo'],
                ':contrasena' => $contrasenaHash,
                ':rol' => $data['rol'],
                ':estado' => $data['estado'] ?? 'activo'
            ]);
            
            $id_usuario = $conexion->lastInsertId();
            
            echo json_encode([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'id_usuario' => $id_usuario
            ]);
            break;
            
        case 'PUT':
            // Actualizar usuario
            if (!esAdmin()) {
                http_response_code(403);
                echo json_encode(['error' => 'No tiene permisos para actualizar usuarios']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id_usuario'])) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de usuario requerido']);
                exit;
            }
            
            if (isset($data['contrasena']) && !empty($data['contrasena'])) {
                $contrasenaHash = password_hash($data['contrasena'], PASSWORD_DEFAULT);
                $stmt = $conexion->prepare("
                    UPDATE usuarios SET
                        nombre = :nombre,
                        correo = :correo,
                        contrasena = :contrasena,
                        rol = :rol,
                        estado = :estado
                    WHERE id_usuario = :id_usuario
                ");
                
                $stmt->execute([
                    ':nombre' => $data['nombre'],
                    ':correo' => $data['correo'],
                    ':contrasena' => $contrasenaHash,
                    ':rol' => $data['rol'],
                    ':estado' => $data['estado'],
                    ':id_usuario' => $data['id_usuario']
                ]);
            } else {
                $stmt = $conexion->prepare("
                    UPDATE usuarios SET
                        nombre = :nombre,
                        correo = :correo,
                        rol = :rol,
                        estado = :estado
                    WHERE id_usuario = :id_usuario
                ");
                
                $stmt->execute([
                    ':nombre' => $data['nombre'],
                    ':correo' => $data['correo'],
                    ':rol' => $data['rol'],
                    ':estado' => $data['estado'],
                    ':id_usuario' => $data['id_usuario']
                ]);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente'
            ]);
            break;
            
        case 'DELETE':
            // Eliminar usuario
            if (!esAdmin()) {
                http_response_code(403);
                echo json_encode(['error' => 'No tiene permisos para eliminar usuarios']);
                exit;
            }
            
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID de usuario requerido']);
                exit;
            }
            
            // No permitir eliminarse a sí mismo
            if ($id == $_SESSION['id_usuario']) {
                http_response_code(409);
                echo json_encode(['error' => 'No puedes eliminarte a ti mismo']);
                exit;
            }
            
            // Verificar si tiene citas
            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM citas WHERE id_vendedor = :id");
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch();
            
            if ($resultado['total'] > 0) {
                http_response_code(409);
                echo json_encode(['error' => 'El usuario tiene citas asignadas']);
                exit;
            }
            
            $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
            $stmt->execute([':id' => $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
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