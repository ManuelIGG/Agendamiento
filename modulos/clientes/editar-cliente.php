<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cliente = (int)$_GET['id'];
$id_usuario = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'];

// Obtener información del cliente
$stmt = $conexion->prepare("
    SELECT c.*, z.nombre_zona 
    FROM clientes c
    INNER JOIN zonas z ON c.id_zona = z.id_zona
    WHERE c.id_cliente = ?
");
$stmt->execute([$id_cliente]);
$cliente = $stmt->fetch();

if (!$cliente) {
    $_SESSION['mensaje'] = 'Cliente no encontrado.';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: listar-clientes.php');
    exit;
}

// VALIDACIÓN: Verificar que el vendedor solo edite clientes de su zona
if ($rol_usuario !== 'admin') {
    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
    $stmt_zona->execute([$id_usuario]);
    $usuario_zona = $stmt_zona->fetch();
    
    if (!$usuario_zona || $usuario_zona['id_zona'] != $cliente['id_zona']) {
        $_SESSION['mensaje'] = 'No tienes permiso para editar este cliente.';
        $_SESSION['tipo_mensaje'] = 'error';
        header('Location: listar-clientes.php');
        exit;
    }
}

// Obtener todas las zonas (solo para admin)
$stmtZonas = $conexion->query("SELECT id_zona, nombre_zona FROM zonas ORDER BY nombre_zona");
$zonas = $stmtZonas->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Editar Cliente</h1>
        <a href="listar-clientes.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-cliente.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Nombre del Cliente / Finca *</label>
                        <input type="text" name="nombre_cliente" required 
                               value="<?php echo htmlspecialchars($cliente['nombre_cliente']); ?>" 
                               oninput="capitalizarTexto(this)">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Zona *</label>
                        
                        <?php if ($rol_usuario === 'admin'): ?>
                            <!-- Admin: puede cambiar la zona -->
                            <select name="id_zona" required>
                                <option value="">Selecciona una zona</option>
                                <?php foreach ($zonas as $zona): ?>
                                    <option value="<?php echo htmlspecialchars($zona['id_zona']); ?>"
                                            <?php echo ($zona['id_zona'] == $cliente['id_zona']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($zona['nombre_zona']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <!-- Vendedor: no puede cambiar la zona -->
                            <input type="hidden" name="id_zona" value="<?php echo htmlspecialchars($cliente['id_zona']); ?>">
                            <input type="text" value="<?php echo htmlspecialchars($cliente['nombre_zona']); ?>" 
                                   disabled class="input-disabled">
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle"></i> No puedes cambiar la zona del cliente
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Teléfono *</label>
                        <input type="tel" name="telefono" required 
                               value="<?php echo htmlspecialchars($cliente['telefono']); ?>" 
                               maxlength="10" oninput="formatearTelefono(this)">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map"></i> Dirección</label>
                        <input type="text" name="direccion" 
                               value="<?php echo htmlspecialchars($cliente['direccion']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Observaciones</label>
                    <textarea name="observaciones" rows="3"><?php echo htmlspecialchars($cliente['observaciones']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar Cliente
                    </button>
                    <a href="listar-clientes.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>