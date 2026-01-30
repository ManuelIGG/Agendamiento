<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener estadísticas
$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'pendiente'");
$citasPendientes = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'realizada'");
$citasRealizadas = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM clientes");
$totalClientes = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE estado = 'activo'");
$usuariosActivos = $stmt->fetch()['total'];

// Obtener próximas citas
$stmt = $conexion->prepare("
    SELECT c.*, cl.nombre_cliente, u.nombre as vendedor 
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    WHERE c.fecha >= CURDATE() AND c.estado_visita = 'pendiente'
    ORDER BY c.fecha, c.hora
    LIMIT 5
");
$stmt->execute();
$proximasCitas = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-chart-line"></i> Panel de Control</h1>
        <p>Bienvenido, <?php echo $_SESSION['nombre']; ?></p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasPendientes; ?></h3>
                <p>Citas Pendientes</p>
            </div>
        </div>
        
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasRealizadas; ?></h3>
                <p>Citas Realizadas</p>
            </div>
        </div>
        
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalClientes; ?></h3>
                <p>Clientes Totales</p>
            </div>
        </div>
        
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-info">
                <h3><?php echo $usuariosActivos; ?></h3>
                <p>Usuarios Activos</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-content">
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-calendar-day"></i> Próximas Citas</h2>
                <a href="../citas/crear-cita.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Cita
                </a>
            </div>
            <div class="card-body">
                <?php if (count($proximasCitas) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Cliente</th>
                                <th>Vendedor</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proximasCitas as $cita): ?>
                            <tr>
                                <td><?php echo formatearFecha($cita['fecha']); ?></td>
                                <td><?php echo formatearHora($cita['hora']); ?></td>
                                <td><?php echo $cita['nombre_cliente']; ?></td>
                                <td><?php echo $cita['vendedor']; ?></td>
                                <td><span class="badge badge-warning"><?php echo ucfirst($cita['estado_visita']); ?></span></td>
                                <td>
                                    <a href="../citas/detalle-cita.php?id=<?php echo $cita['id_cita']; ?>" class="btn-icon" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">No hay citas pendientes programadas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
