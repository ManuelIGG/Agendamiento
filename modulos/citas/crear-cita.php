<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener clientes
$stmtClientes = $conexion->query("SELECT id_cliente, nombre_cliente FROM clientes ORDER BY nombre_cliente");
$clientes = $stmtClientes->fetchAll();

// Obtener vendedores
$stmtVendedores = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'vendedor' AND estado = 'activo' ORDER BY nombre");
$vendedores = $stmtVendedores->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-plus-circle"></i> Nueva Cita</h1>
        <a href="listar-citas.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-cita.php" method="POST" class="form">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Cliente *</label>
                        <select name="id_cliente" required>
                            <option value="">Selecciona un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>">
                                    <?php echo $cliente['nombre_cliente']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Vendedor *</label>
                        <select name="id_vendedor" required>
                            <option value="">Selecciona un vendedor</option>
                            <?php foreach ($vendedores as $vendedor): ?>
                                <option value="<?php echo $vendedor['id_usuario']; ?>">
                                    <?php echo $vendedor['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Fecha *</label>
                        <input type="date" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora *</label>
                        <input type="time" name="hora" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Observaciones</label>
                    <textarea name="observaciones" rows="4" placeholder="Detalles de la visita..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Crear Cita
                    </button>
                    <a href="listar-citas.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>