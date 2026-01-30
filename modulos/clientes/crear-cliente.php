
<!-- ============================================ -->
<!-- ARCHIVO: modulos/clientes/crear-cliente.php -->
<!-- ============================================ -->
<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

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
                        <select name="id_zona" required>
                            <option value="">Selecciona una zona</option>
                            <?php foreach ($zonas as $zona): ?>
                                <option value="<?php echo $zona['id_zona']; ?>">
                                    <?php echo $zona['nombre_zona']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cliente
                    </button>
                    <a href="listar-clientes.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>