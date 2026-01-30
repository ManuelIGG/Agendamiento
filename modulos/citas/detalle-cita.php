<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_cita) {
    header('Location: listar-citas.php');
    exit;
}

$stmt = $conexion->prepare("
    SELECT c.*, cl.nombre_cliente, cl.telefono, cl.direccion, 
           u.nombre as vendedor, z.nombre_zona,
           uc.nombre as creador
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    INNER JOIN zonas z ON cl.id_zona = z.id_zona
    LEFT JOIN usuarios uc ON c.creada_por = uc.id_usuario
    WHERE c.id_cita = :id
");
$stmt->execute([':id' => $id_cita]);
$cita = $stmt->fetch();

if (!$cita) {
    header('Location: listar-citas.php');
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-info-circle"></i> Detalle de Cita #<?php echo $id_cita; ?></h1>
        <div>
            <a href="editar-cita.php?id=<?php echo $id_cita; ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="calendario.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    
    <div class="detalle-grid">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-calendar-check"></i> Información de la Cita</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong>Fecha:</strong>
                    <span><?php echo formatearFecha($cita['fecha']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Hora:</strong>
                    <span><?php echo formatearHora($cita['hora']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Estado:</strong>
                    <span class="badge badge-<?php echo $cita['estado_visita']; ?>">
                        <?php echo ucfirst($cita['estado_visita']); ?>
                    </span>
                </div>
                <div class="detalle-item">
                    <strong>Creada por:</strong>
                    <span><?php echo $cita['creador'] ?? 'N/A'; ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Fecha de creación:</strong>
                    <span><?php echo formatearFecha($cita['fecha_creacion']); ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-user"></i> Información del Cliente</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong>Cliente:</strong>
                    <span><?php echo $cita['nombre_cliente']; ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Teléfono:</strong>
                    <span><?php echo $cita['telefono']; ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Dirección:</strong>
                    <span><?php echo $cita['direccion']; ?></span>
                </div>
                <div class="detalle-item">
                    <strong>Zona:</strong>
                    <span><?php echo $cita['nombre_zona']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="card full-width">
            <div class="card-header">
                <h3><i class="fas fa-user-tie"></i> Vendedor Asignado</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong>Nombre:</strong>
                    <span><?php echo $cita['vendedor']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="card full-width">
            <div class="card-header">
                <h3><i class="fas fa-comment-alt"></i> Observaciones</h3>
            </div>
            <div class="card-body">
                <p><?php echo nl2br($cita['observaciones']) ?: 'Sin observaciones registradas.'; ?></p>
            </div>
        </div>
    </div>
    
    <?php if ($cita['estado_visita'] === 'pendiente'): ?>
    <div class="acciones-rapidas">
        <form action="marcar-realizada.php" method="POST" style="display:inline;">
            <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check"></i> Marcar como Realizada
            </button>
        </form>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>