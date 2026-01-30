<!-- ============================================ -->
<!-- ARCHIVO: modulos/reportes/reporte-visitas.php -->
<!-- ============================================ -->
<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener filtros
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-01');
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-t');
$id_vendedor = isset($_GET['id_vendedor']) ? $_GET['id_vendedor'] : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';

// Construir query con filtros
$sql = "
    SELECT c.*, cl.nombre_cliente, cl.telefono, u.nombre as vendedor, z.nombre_zona
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    INNER JOIN zonas z ON cl.id_zona = z.id_zona
    WHERE c.fecha BETWEEN :fecha_inicio AND :fecha_fin
";

if ($id_vendedor) {
    $sql .= " AND c.id_vendedor = :id_vendedor";
}
if ($estado) {
    $sql .= " AND c.estado_visita = :estado";
}

$sql .= " ORDER BY c.fecha DESC, c.hora DESC";

$stmt = $conexion->prepare($sql);
$stmt->bindParam(':fecha_inicio', $fecha_inicio);
$stmt->bindParam(':fecha_fin', $fecha_fin);

if ($id_vendedor) {
    $stmt->bindParam(':id_vendedor', $id_vendedor);
}
if ($estado) {
    $stmt->bindParam(':estado', $estado);
}

$stmt->execute();
$visitas = $stmt->fetchAll();

// Obtener vendedores para el filtro
$stmtVendedores = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'vendedor' ORDER BY nombre");
$vendedores = $stmtVendedores->fetchAll();

// Calcular resumen
$totalVisitas = count($visitas);
$realizadas = count(array_filter($visitas, fn($v) => $v['estado_visita'] === 'realizada'));
$pendientes = count(array_filter($visitas, fn($v) => $v['estado_visita'] === 'pendiente'));
$canceladas = count(array_filter($visitas, fn($v) => $v['estado_visita'] === 'cancelada'));
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-file-alt"></i> Reporte de Visitas</h1>
        <button onclick="imprimirReporte()" class="btn btn-primary">
            <i class="fas fa-print"></i> Imprimir
        </button>
    </div>

    <!-- Filtros -->
    <div class="filtros">
        <form method="GET" class="filtros-form">
            <div class="form-group">
                <label>Desde:</label>
                <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>">
            </div>
            
            <div class="form-group">
                <label>Hasta:</label>
                <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>">
            </div>
            
            <div class="form-group">
                <label>Vendedor:</label>
                <select name="id_vendedor">
                    <option value="">Todos</option>
                    <?php foreach ($vendedores as $vendedor): ?>
                        <option value="<?php echo $vendedor['id_usuario']; ?>" 
                            <?php echo $id_vendedor == $vendedor['id_usuario'] ? 'selected' : ''; ?>>
                            <?php echo $vendedor['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Estado:</label>
                <select name="estado">
                    <option value="">Todos</option>
                    <option value="realizada" <?php echo $estado === 'realizada' ? 'selected' : ''; ?>>Realizadas</option>
                    <option value="pendiente" <?php echo $estado === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                    <option value="cancelada" <?php echo $estado === 'cancelada' ? 'selected' : ''; ?>>Canceladas</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filtrar
            </button>
        </form>
    </div>

    <!-- Resumen -->
    <div class="reporte-resumen">
        <div class="resumen-item">
            <span class="resumen-label">Total de Visitas:</span>
            <span class="resumen-valor"><?php echo $totalVisitas; ?></span>
        </div>
        <div class="resumen-item">
            <span class="resumen-label">Realizadas:</span>
            <span class="resumen-valor text-success"><?php echo $realizadas; ?></span>
        </div>
        <div class="resumen-item">
            <span class="resumen-label">Pendientes:</span>
            <span class="resumen-valor text-warning"><?php echo $pendientes; ?></span>
        </div>
        <div class="resumen-item">
            <span class="resumen-label">Canceladas:</span>
            <span class="resumen-valor text-danger"><?php echo $canceladas; ?></span>
        </div>
    </div>

    <!-- Tabla de Visitas -->
    <div class="card" id="reporteContent">
        <div class="card-header">
            <h2>Detalle de Visitas</h2>
            <p>Período: <?php echo formatearFecha($fecha_inicio); ?> - <?php echo formatearFecha($fecha_fin); ?></p>
        </div>
        <div class="card-body">
            <?php if (count($visitas) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Zona</th>
                        <th>Vendedor</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($visitas as $visita): ?>
                    <tr>
                        <td><?php echo formatearFecha($visita['fecha']); ?></td>
                        <td><?php echo formatearHora($visita['hora']); ?></td>
                        <td><?php echo $visita['nombre_cliente']; ?></td>
                        <td><?php echo $visita['nombre_zona']; ?></td>
                        <td><?php echo $visita['vendedor']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $visita['estado_visita']; ?>">
                                <?php echo ucfirst($visita['estado_visita']); ?>
                            </span>
                        </td>
                        <td><?php echo substr($visita['observaciones'], 0, 50) . '...'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">No se encontraron visitas con los filtros seleccionados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.reporte-resumen {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.resumen-item {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.resumen-label {
    font-size: 14px;
    color: #7f8c8d;
}

.resumen-valor {
    font-size: 28px;
    font-weight: bold;
    color: #2c3e50;
}

.text-success {
    color: #2ecc71;
}

.text-warning {
    color: #f39c12;
}

.text-danger {
    color: #e74c3c;
}

@media print {
    .navbar, .page-header button, .filtros, .btn {
        display: none !important;
    }
    
    .card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<script>
function imprimirReporte() {
    window.print();
}
</script>

<?php require_once '../../includes/footer.php'; ?>