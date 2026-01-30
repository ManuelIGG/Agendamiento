<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_cita) {
    header('Location: listar-citas.php');
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM citas WHERE id_cita = :id");
$stmt->execute([':id' => $id_cita]);
$cita = $stmt->fetch();

if (!$cita) {
    header('Location: listar-citas.php');
    exit;
}

// 🔒 Bloqueo si la cita ya fue realizada
$bloqueada = ($cita['estado_visita'] === 'realizada');
$esAdmin = ($_SESSION['rol'] === 'admin');


$stmtClientes = $conexion->query("SELECT id_cliente, nombre_cliente FROM clientes ORDER BY nombre_cliente");
$clientes = $stmtClientes->fetchAll();

$stmtVendedores = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'vendedor' AND estado = 'activo' ORDER BY nombre");
$vendedores = $stmtVendedores->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Editar Cita #<?php echo $id_cita; ?></h1>
        <a href="listar-citas.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <?php if ($bloqueada): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-lock"></i> Esta cita ha sido marcada como <strong>realizada</strong> y no puede ser modificada.
                </div>
            <?php endif; ?>

            <form action="procesar-cita.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Cliente *</label>
                        <select name="id_cliente" required <?php echo $bloqueada ? 'disabled' : ''; ?>>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>"
                                    <?php echo $cita['id_cliente'] == $cliente['id_cliente'] ? 'selected' : ''; ?>>
                                    <?php echo $cliente['nombre_cliente']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Vendedor *</label>
                        <select name="id_vendedor" required <?php echo $bloqueada ? 'disabled' : ''; ?>>
                            <?php foreach ($vendedores as $vendedor): ?>
                                <option value="<?php echo $vendedor['id_usuario']; ?>"
                                    <?php echo $cita['id_vendedor'] == $vendedor['id_usuario'] ? 'selected' : ''; ?>>
                                    <?php echo $vendedor['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Fecha *</label>
                        <input type="date" name="fecha" required value="<?php echo $cita['fecha']; ?>" <?php echo $bloqueada ? 'disabled' : ''; ?>>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora *</label>
                        <input type="time" name="hora" required value="<?php echo $cita['hora']; ?>" <?php echo $bloqueada ? 'disabled' : ''; ?>>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tasks"></i> Estado *</label>
                    <select name="estado_visita" required 
                        <?php echo $bloqueada ? 'disabled' : ''; ?> 
                        <?php echo !$esAdmin ? 'onchange="this.value=\'realizada\'"' : ''; ?>>
                        <?php if ($esAdmin): ?>
                            <option value="pendiente" <?php echo $cita['estado_visita'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="realizada" <?php echo $cita['estado_visita'] === 'realizada' ? 'selected' : ''; ?>>Realizada</option>
                            <option value="cancelada" <?php echo $cita['estado_visita'] === 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                        <?php else: ?>
                            <option value="realizada" <?php echo $cita['estado_visita'] === 'realizada' ? 'selected' : ''; ?>>Realizada</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Observaciones</label>
                    <textarea name="observaciones" rows="4" <?php echo $bloqueada ? 'disabled' : ''; ?>><?php echo $cita['observaciones']; ?></textarea>
                </div>

                <div class="form-actions">
                    <?php if (!$bloqueada): ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    <?php endif; ?>
                    <a href="listar-citas.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
