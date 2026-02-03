<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!esAdmin()) {
    header('Location: ../reportes/dashboard.php');
    exit;
}

$id_zona = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_zona) {
    header('Location: listar-zonas.php');
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM zonas WHERE id_zona = :id");
$stmt->execute([':id' => $id_zona]);
$zona = $stmt->fetch();

if (!$zona) {
    header('Location: listar-zonas.php');
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-map-pin"></i> Editar Zona</h1>
        <a href="listar-zonas.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-zona.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_zona" value="<?php echo $id_zona; ?>">
                
                <div class="form-group">
                    <label><i class="fas fa-map-marked-alt"></i> Nombre de la Zona *</label>
                    <input type="text" name="nombre_zona" required value="<?php echo htmlspecialchars($zona['nombre_zona']); ?>" placeholder="Ej: Santander, Norte de Santander, Cundinamarca">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-info-circle"></i> Descripción</label>
                    <textarea name="descripcion" rows="3" placeholder="Información adicional de la zona..."><?php echo htmlspecialchars($zona['descripcion']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="listar-zonas.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>