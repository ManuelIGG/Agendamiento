<!-- ============================================ -->
<!-- ARCHIVO: modulos/reportes/estadisticas.php -->
<!-- ============================================ -->
<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Estadísticas generales
$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas");
$totalCitas = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'realizada'");
$citasRealizadas = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'pendiente'");
$citasPendientes = $stmt->fetch()['total'];

$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'cancelada'");
$citasCanceladas = $stmt->fetch()['total'];

// Estadísticas por vendedor
$stmt = $conexion->query("
    SELECT u.nombre, 
           COUNT(c.id_cita) as total_citas,
           SUM(CASE WHEN c.estado_visita = 'realizada' THEN 1 ELSE 0 END) as realizadas,
           SUM(CASE WHEN c.estado_visita = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
           SUM(CASE WHEN c.estado_visita = 'cancelada' THEN 1 ELSE 0 END) as canceladas
    FROM usuarios u
    LEFT JOIN citas c ON u.id_usuario = c.id_vendedor
    WHERE u.rol = 'vendedor'
    GROUP BY u.id_usuario, u.nombre
    ORDER BY total_citas DESC
");
$estadisticasVendedores = $stmt->fetchAll();

// Estadísticas por zona
$stmt = $conexion->query("
    SELECT z.nombre_zona,
           COUNT(DISTINCT cl.id_cliente) as total_clientes,
           COUNT(c.id_cita) as total_citas,
           SUM(CASE WHEN c.estado_visita = 'realizada' THEN 1 ELSE 0 END) as citas_realizadas
    FROM zonas z
    LEFT JOIN clientes cl ON z.id_zona = cl.id_zona
    LEFT JOIN citas c ON cl.id_cliente = c.id_cliente
    GROUP BY z.id_zona, z.nombre_zona
    ORDER BY total_citas DESC
");
$estadisticasZonas = $stmt->fetchAll();

// Citas por mes (últimos 6 meses)
$stmt = $conexion->query("
    SELECT DATE_FORMAT(fecha, '%Y-%m') as mes,
           COUNT(*) as total,
           SUM(CASE WHEN estado_visita = 'realizada' THEN 1 ELSE 0 END) as realizadas,
           SUM(CASE WHEN estado_visita = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
           SUM(CASE WHEN estado_visita = 'cancelada' THEN 1 ELSE 0 END) as canceladas
    FROM citas
    WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(fecha, '%Y-%m')
    ORDER BY mes ASC
");
$citasPorMes = $stmt->fetchAll();

$porcentajeRealizadas = $totalCitas > 0 ? round(($citasRealizadas / $totalCitas) * 100, 1) : 0;
$porcentajePendientes = $totalCitas > 0 ? round(($citasPendientes / $totalCitas) * 100, 1) : 0;
$porcentajeCanceladas = $totalCitas > 0 ? round(($citasCanceladas / $totalCitas) * 100, 1) : 0;
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Estadísticas del Sistema</h1>
        <div>
            <a href="reporte-visitas.php" class="btn btn-secondary">
                <i class="fas fa-file-pdf"></i> Reporte de Visitas
            </a>
            <a href="dashboard.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Resumen General -->
    <div class="stats-grid">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalCitas; ?></h3>
                <p>Total de Citas</p>
            </div>
        </div>
        
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasRealizadas; ?></h3>
                <p>Realizadas (<?php echo $porcentajeRealizadas; ?>%)</p>
            </div>
        </div>
        
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasPendientes; ?></h3>
                <p>Pendientes (<?php echo $porcentajePendientes; ?>%)</p>
            </div>
        </div>
        
        <div class="stat-card stat-danger">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasCanceladas; ?></h3>
                <p>Canceladas (<?php echo $porcentajeCanceladas; ?>%)</p>
            </div>
        </div>
    </div>

    <!-- Rendimiento por Vendedor -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-users"></i> Rendimiento por Vendedor</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Vendedor</th>
                        <th>Total Citas</th>
                        <th>Realizadas</th>
                        <th>Pendientes</th>
                        <th>Canceladas</th>
                        <th>Efectividad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estadisticasVendedores as $vendedor): ?>
                    <?php 
                        $efectividad = $vendedor['total_citas'] > 0 
                            ? round(($vendedor['realizadas'] / $vendedor['total_citas']) * 100, 1) 
                            : 0;
                    ?>
                    <tr>
                        <td><strong><?php echo $vendedor['nombre']; ?></strong></td>
                        <td><?php echo $vendedor['total_citas']; ?></td>
                        <td><span class="badge badge-success"><?php echo $vendedor['realizadas']; ?></span></td>
                        <td><span class="badge badge-warning"><?php echo $vendedor['pendientes']; ?></span></td>
                        <td><span class="badge badge-danger"><?php echo $vendedor['canceladas']; ?></span></td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $efectividad; ?>%"></div>
                                <span class="progress-text"><?php echo $efectividad; ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Estadísticas por Zona -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-map-marked-alt"></i> Estadísticas por Zona Geográfica</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Zona</th>
                        <th>Clientes</th>
                        <th>Total Citas</th>
                        <th>Citas Realizadas</th>
                        <th>Cobertura</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estadisticasZonas as $zona): ?>
                    <?php 
                        $cobertura = $zona['total_citas'] > 0 
                            ? round(($zona['citas_realizadas'] / $zona['total_citas']) * 100, 1) 
                            : 0;
                    ?>
                    <tr>
                        <td><strong><?php echo $zona['nombre_zona']; ?></strong></td>
                        <td><?php echo $zona['total_clientes']; ?></td>
                        <td><?php echo $zona['total_citas']; ?></td>
                        <td><span class="badge badge-success"><?php echo $zona['citas_realizadas']; ?></span></td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $cobertura; %>%"></div>
                                <span class="progress-text"><?php echo $cobertura; ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tendencia de Citas por Mes -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-line"></i> Tendencia de Citas (Últimos 6 Meses)</h2>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="citasChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('citasChart').getContext('2d');
    const meses = <?php echo json_encode(array_column($citasPorMes, 'mes')); ?>;
    const realizadas = <?php echo json_encode(array_column($citasPorMes, 'realizadas')); ?>;
    const pendientes = <?php echo json_encode(array_column($citasPorMes, 'pendientes')); ?>;
    const canceladas = <?php echo json_encode(array_column($citasPorMes, 'canceladas')); ?>;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: meses,
            datasets: [
                {
                    label: 'Realizadas',
                    data: realizadas,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Pendientes',
                    data: pendientes,
                    borderColor: '#f39c12',
                    backgroundColor: 'rgba(243, 156, 18, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Canceladas',
                    data: canceladas,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<style>
.progress-bar {
    width: 100%;
    height: 25px;
    background: #ecf0f1;
    border-radius: 15px;
    position: relative;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    transition: width 0.3s;
}

.progress-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #2c3e50;
    font-weight: bold;
    font-size: 12px;
}

.chart-container {
    height: 400px;
    padding: 20px;
}

.stat-danger .stat-icon {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
}
</style>

<?php require_once '../../includes/footer.php'; ?>
                        