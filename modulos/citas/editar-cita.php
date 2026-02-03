<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_cita) {
    header('Location: listar-citas.php');
    exit;
}

$stmt = $conexion->prepare("
    SELECT c.*, 
           cl.nombre_cliente,
           u.nombre as vendedor
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    LEFT JOIN usuarios u ON c.id_vendedor = u.id_usuario
    WHERE c.id_cita = :id
");
$stmt->execute([':id' => $id_cita]);
$cita = $stmt->fetch();

if (!$cita) {
    header('Location: listar-citas.php');
    exit;
}

$bloqueada = ($cita['estado_visita'] === 'realizada');
$esAdmin = ($_SESSION['rol'] === 'admin');
$esCliente = ($cita['tipo_cita'] === 'cliente');
$esEvento = ($cita['tipo_cita'] === 'evento');

// Obtener clientes y vendedores
$stmtClientes = $conexion->query("SELECT id_cliente, nombre_cliente FROM clientes ORDER BY nombre_cliente");
$clientes = $stmtClientes->fetchAll();

$stmtVendedores = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'vendedor' AND estado = 'activo' ORDER BY nombre");
$vendedores = $stmtVendedores->fetchAll();
?>
<head>
    <link rel="stylesheet" href="../../css/editar-cita.css">
</head>

<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-edit"></i> 
            Editar <?php echo $esCliente ? 'Cita' : 'Evento'; ?> #<?php echo $id_cita; ?>
        </h1>
        <a href="detalle-cita.php?id=<?php echo $id_cita; ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Badge de Tipo -->
    <div class="tipo-badge-container">
        <?php if ($esCliente): ?>
            <span class="badge-tipo badge-tipo-cliente-large">
                <i class="fas fa-user"></i> Cita con Cliente
            </span>
        <?php else: ?>
            <span class="badge-tipo badge-tipo-evento-large">
                <i class="fas fa-calendar-alt"></i> Evento / Reunión
            </span>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-body">
            <?php if ($bloqueada): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-lock"></i> 
                    <div>
                        <strong>Esta <?php echo $esCliente ? 'cita' : 'evento'; ?> ha sido marcada como realizada</strong>
                        <p>No puede ser modificada. Si necesitas hacer cambios, contacta al administrador.</p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="procesar-cita.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">

                <!-- ================================ -->
                <!-- CITA CON CLIENTE -->
                <!-- ================================ -->
                <?php if ($esCliente): ?>
                
                <div class="form-section-title">
                    <i class="fas fa-user-circle"></i> Información del Cliente
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Cliente *</label>
                        <select name="id_cliente" required <?php echo $bloqueada ? 'disabled' : ''; ?>>
                            <option value="">Selecciona un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>"
                                    <?php echo $cita['id_cliente'] == $cliente['id_cliente'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cliente['nombre_cliente']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Vendedor *</label>
                        <select name="id_vendedor" required <?php echo $bloqueada ? 'disabled' : ''; ?>>
                            <option value="">Selecciona un vendedor</option>
                            <?php foreach ($vendedores as $vendedor): ?>
                                <option value="<?php echo $vendedor['id_usuario']; ?>"
                                    <?php echo $cita['id_vendedor'] == $vendedor['id_usuario'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($vendedor['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <!-- ================================ -->
                <!-- EVENTO -->
                <!-- ================================ -->
                <?php else: ?>
                
                <div class="form-section-title">
                    <i class="fas fa-info-circle"></i> Información del Evento
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Nombre del Evento *</label>
                        <input 
                            type="text" 
                            name="nombre_evento" 
                            value="<?php echo htmlspecialchars($cita['nombre_evento']); ?>"
                            placeholder="Nombre del evento o reunión" 
                            maxlength="200"
                            <?php echo $bloqueada ? 'disabled' : ''; ?>
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Ubicación (opcional)</label>
                        <input 
                            type="text" 
                            name="ubicacion_evento" 
                            value="<?php echo htmlspecialchars($cita['ubicacion_evento'] ?? ''); ?>"
                            placeholder="Lugar donde se realizará" 
                            maxlength="255"
                            <?php echo $bloqueada ? 'disabled' : ''; ?>
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-user-tie"></i> Organizador / Responsable *</label>
                    <select name="id_vendedor_evento" required <?php echo $bloqueada ? 'disabled' : ''; ?>>
                        <option value="">Selecciona un organizador</option>
                        <?php foreach ($vendedores as $vendedor): ?>
                            <option value="<?php echo $vendedor['id_usuario']; ?>"
                                <?php echo $cita['id_vendedor'] == $vendedor['id_usuario'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($vendedor['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php endif; ?>

                <!-- ================================ -->
                <!-- FECHA Y HORA (COMÚN) -->
                <!-- ================================ -->
                <div class="form-section-title">
                    <i class="fas fa-calendar-check"></i> Fecha y Hora
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Fecha *</label>
                        <input 
                            type="date" 
                            name="fecha" 
                            required 
                            value="<?php echo $cita['fecha']; ?>" 
                            <?php echo $bloqueada ? 'disabled' : ''; ?>
                        >
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora *</label>
                        <input 
                            type="time" 
                            name="hora" 
                            required 
                            value="<?php echo $cita['hora']; ?>" 
                            <?php echo $bloqueada ? 'disabled' : ''; ?>
                        >
                    </div>
                </div>

                <!-- ================================ -->
                <!-- ESTADO -->
                <!-- ================================ -->
                <div class="form-group">
                    <label><i class="fas fa-tasks"></i> Estado *</label>
                    <select name="estado_visita" required 
                        <?php echo $bloqueada ? 'disabled' : ''; ?> 
                        <?php echo !$esAdmin ? 'onchange="this.value=\'realizada\'"' : ''; ?>>
                        <?php if ($esAdmin): ?>
                            <option value="pendiente" <?php echo $cita['estado_visita'] === 'pendiente' ? 'selected' : ''; ?>>
                                Pendiente
                            </option>
                            <option value="realizada" <?php echo $cita['estado_visita'] === 'realizada' ? 'selected' : ''; ?>>
                                Realizada
                            </option>
                            <option value="cancelada" <?php echo $cita['estado_visita'] === 'cancelada' ? 'selected' : ''; ?>>
                                Cancelada
                            </option>
                        <?php else: ?>
                            <option value="realizada" <?php echo $cita['estado_visita'] === 'realizada' ? 'selected' : ''; ?>>
                                Realizada
                            </option>
                        <?php endif; ?>
                    </select>
                    <?php if (!$esAdmin): ?>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Solo puedes marcar como realizada. Para otros cambios contacta al administrador.
                        </small>
                    <?php endif; ?>
                </div>

                <!-- ================================ -->
                <!-- OBSERVACIONES -->
                <!-- ================================ -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-comment-alt"></i> 
                        <?php echo $esEvento ? 'Descripción / Agenda' : 'Observaciones'; ?>
                    </label>
                    <textarea 
                        name="observaciones" 
                        rows="5" 
                        <?php echo $bloqueada ? 'disabled' : ''; ?>
                        placeholder="<?php echo $esEvento ? 'Describe el evento, agenda, participantes...' : 'Detalles de la visita...'; ?>"
                    ><?php echo htmlspecialchars($cita['observaciones']); ?></textarea>
                </div>

                <!-- ================================ -->
                <!-- ACCIONES -->
                <!-- ================================ -->
                <div class="form-actions">
                    <?php if (!$bloqueada): ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="fas fa-lock"></i> No se puede editar (ya realizada)
                        </button>
                    <?php endif; ?>
                    <a href="detalle-cita.php?id=<?php echo $id_cita; ?>" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>