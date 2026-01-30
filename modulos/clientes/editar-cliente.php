<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_cliente) {
    header('Location: listar-clientes.php');
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
$stmt->execute([':id' => $id_cliente]);
$cliente = $stmt->fetch();

if (!$cliente) {
    header('Location: listar-clientes.php');
    exit;
}

$stmtZonas = $conexion->query("SELECT id_zona, nombre_zona FROM zonas ORDER BY nombre_zona");
$zonas = $stmtZonas->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-user-edit"></i> Editar Cliente</h1>
        <a href="listar-clientes.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-cliente.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_cliente" value="<?php echo $id_cliente; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Nombre del Cliente / Finca *</label>
                        <input type="text" name="nombre_cliente" required value="<?php echo $cliente['nombre_cliente']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Zona *</label>
                        <select name="id_zona" required>
                            <?php foreach ($zonas as $zona): ?>
                                <option value="<?php echo $zona['id_zona']; ?>"
                                    <?php echo $cliente['id_zona'] == $zona['id_zona'] ? 'selected' : ''; ?>>
                                    <?php echo $zona['nombre_zona']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Teléfono *</label>
                        <input type="tel" name="telefono" required value="<?php echo $cliente['telefono']; ?>" maxlength="10">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map"></i> Dirección</label>
                        <input type="text" name="direccion" value="<?php echo $cliente['direccion']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Observaciones</label>
                    <textarea name="observaciones" rows="3"><?php echo $cliente['observaciones']; ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="listar-clientes.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
