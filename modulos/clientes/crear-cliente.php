<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener información del usuario actual
$id_usuario = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'];

// Obtener la zona del usuario si no es admin
$zona_usuario = null;
if ($rol_usuario !== 'admin') {
    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
    $stmt_zona->execute([$id_usuario]);
    $zona_usuario = $stmt_zona->fetch();
}

// Obtener zonas para el select
$stmtZonas = $conexion->query("SELECT id_zona, nombre_zona FROM zonas ORDER BY nombre_zona");
$zonas = $stmtZonas->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-user-plus"></i> Nuevo Cliente</h1>
        <a href="listar-clientes.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-cliente.php" method="POST" class="form">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-building"></i> Nombre del Cliente / Finca *</label>
                        <input type="text" name="nombre_cliente" required placeholder="Ej: Finca El Paraíso" oninput="capitalizarTexto(this)">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Zona *</label>
                        
                        <?php if ($rol_usuario === 'admin'): ?>
                            <!-- Admin: puede seleccionar cualquier zona -->
                            <select name="id_zona" required>
                                <option value="">Selecciona una zona</option>
                                <?php foreach ($zonas as $zona): ?>
                                    <option value="<?php echo htmlspecialchars($zona['id_zona']); ?>">
                                        <?php echo htmlspecialchars($zona['nombre_zona']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <!-- Vendedor: solo su zona asignada -->
                            <?php if ($zona_usuario && $zona_usuario['id_zona']): ?>
                                <?php
                                // Obtener el nombre de la zona del usuario
                                $stmt_nombre_zona = $conexion->prepare("SELECT nombre_zona FROM zonas WHERE id_zona = ?");
                                $stmt_nombre_zona->execute([$zona_usuario['id_zona']]);
                                $nombre_zona = $stmt_nombre_zona->fetch();
                                ?>
                                <input type="hidden" name="id_zona" value="<?php echo htmlspecialchars($zona_usuario['id_zona']); ?>">
                                <input type="text" value="<?php echo htmlspecialchars($nombre_zona['nombre_zona']); ?>" disabled class="input-disabled">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Solo puedes crear clientes en tu zona asignada
                                </small>
                            <?php else: ?>
                                <input type="text" value="Sin zona asignada" disabled class="input-disabled">
                                <small class="form-text text-danger">
                                    <i class="fas fa-exclamation-triangle"></i> No tienes una zona asignada. Contacta al administrador.
                                </small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Teléfono *</label>
                        <input type="tel" name="telefono" required placeholder="3001234567" maxlength="10" oninput="formatearTelefono(this)">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map"></i> Dirección</label>
                        <input type="text" name="direccion" placeholder="Vereda, Municipio">
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Observaciones</label>
                    <textarea name="observaciones" rows="3" placeholder="Información adicional del cliente..."></textarea>
                </div>
                
                <div class="form-actions">
                    <?php if ($rol_usuario === 'admin' || ($zona_usuario && $zona_usuario['id_zona'])): ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cliente
                        </button>
                        <a href="listar-clientes.php" class="btn btn-secondary">Cancelar</a>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="fas fa-ban"></i> No puedes crear clientes sin zona asignada
                        </button>
                        <a href="listar-clientes.php" class="btn btn-secondary">Volver</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .input-disabled {
    background-color: #e9ecef;
    cursor: not-allowed;
    opacity: 0.6;
}

.form-text {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.875rem;
}

.text-muted {
    color: #6c757d !important;
}

.text-danger {
    color: #dc3545 !important;
}

.form-text i {
    margin-right: 5px;
}
</style>

<?php require_once '../../includes/footer.php'; ?>