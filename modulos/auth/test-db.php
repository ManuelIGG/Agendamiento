<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h2>Diagnóstico del Sistema de Login</h2>";
echo "<hr>";

// 1. Verificar sesión
echo "<h3>1. Estado de la Sesión</h3>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "✅ Sesión iniciada correctamente<br>";
} else {
    echo "✅ Sesión ya estaba activa<br>";
}
echo "Session ID: " . session_id() . "<br>";
echo "Session status: " . session_status() . "<br><br>";

// 2. Verificar conexión a BD
echo "<h3>2. Conexión a Base de Datos</h3>";
require_once '../../config/config.php';

try {
    if (isset($pdo)) {
        echo "✅ Conexión PDO existente<br>";
    }
    if (isset($conexion)) {
        echo "✅ Variable \$conexion disponible<br>";
    }
    
    // Probar una consulta simple
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch();
    echo "✅ Total de usuarios en BD: " . $result['total'] . "<br><br>";
    
} catch (Exception $e) {
    echo "❌ Error en BD: " . $e->getMessage() . "<br><br>";
}

// 3. Verificar estructura de tabla usuarios
echo "<h3>3. Estructura de la Tabla 'usuarios'</h3>";
try {
    $stmt = $pdo->query("DESCRIBE usuarios");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Key</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "</tr>";
    }
    echo "</table><br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br><br>";
}

// 4. Listar usuarios (sin mostrar contraseñas)
echo "<h3>4. Usuarios Registrados</h3>";
try {
    $stmt = $pdo->query("SELECT id_usuario, nombre, correo, rol, activo FROM usuarios");
    $usuarios = $stmt->fetchAll();
    
    if (count($usuarios) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Activo</th></tr>";
        foreach ($usuarios as $user) {
            echo "<tr>";
            echo "<td>{$user['id_usuario']}</td>";
            echo "<td>{$user['nombre']}</td>";
            echo "<td>{$user['correo']}</td>";
            echo "<td>{$user['rol']}</td>";
            echo "<td>" . ($user['activo'] ? 'Sí' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    } else {
        echo "⚠️ No hay usuarios registrados<br><br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br><br>";
}

// 5. Simular proceso de login
echo "<h3>5. Simulación de Login</h3>";
echo "<form method='POST'>";
echo "Correo: <input type='email' name='test_correo' value='admin@araagricola.com'><br><br>";
echo "Contraseña: <input type='password' name='test_password' placeholder='Ingresa la contraseña'><br><br>";
echo "<button type='submit' name='test_login'>Probar Login</button>";
echo "</form><br>";

if (isset($_POST['test_login'])) {
    $correo = $_POST['test_correo'];
    $password = $_POST['test_password'];
    
    echo "<strong>Probando login para: $correo</strong><br>";
    
    try {
        // Buscar usuario
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            echo "✅ Usuario encontrado en BD<br>";
            echo "- Nombre: {$usuario['nombre']}<br>";
            echo "- Rol: {$usuario['rol']}<br>";
            echo "- Activo: " . ($usuario['activo'] ? 'Sí' : 'No') . "<br>";
            
            // Verificar contraseña
            if (password_verify($password, $usuario['contrasena'])) {
                echo "✅ <strong>Contraseña CORRECTA</strong><br>";
                echo "✅ LOGIN EXITOSO - El usuario debería poder ingresar<br>";
            } else {
                echo "❌ <strong>Contraseña INCORRECTA</strong><br>";
                echo "Sugerencia: Verifica que la contraseña esté hasheada correctamente<br>";
            }
            
        } else {
            echo "❌ Usuario NO encontrado con ese correo<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
}

// 6. Verificar permisos de archivos
echo "<h3>6. Verificación de Archivos</h3>";
$archivos = [
    '../../config/config.php',
    'procesar-login.php',
    '../citas/calendario.php'
];

foreach ($archivos as $archivo) {
    if (file_exists($archivo)) {
        echo "✅ $archivo existe<br>";
        if (is_readable($archivo)) {
            echo "&nbsp;&nbsp;&nbsp;✅ Es legible<br>";
        } else {
            echo "&nbsp;&nbsp;&nbsp;❌ NO es legible<br>";
        }
    } else {
        echo "❌ $archivo NO existe<br>";
    }
}

echo "<hr>";
echo "<p><strong>Nota:</strong> Guarda este archivo como 'test-login-debug.php' en la carpeta /modulos/auth/</p>";
?>