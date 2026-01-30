<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$filtroEstado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtroFecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

$sql = "SELECT c.*, cl.nombre_cliente, u.nombre as vendedor, z.nombre_zona
        FROM citas c
        INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
        INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
        INNER JOIN zonas z ON cl.id_zona = z.id_zona
        WHERE 1=1";

if ($filtroEstado) {
    $sql .= " AND c.estado_visita = :estado";
}
if ($filtroFecha) {
    $sql .= " AND c.fecha = :fecha";
}

$sql .= " ORDER BY c.fecha DESC, c.hora DESC";

$stmt = $conexion->prepare($sql);

if ($filtroEstado) {
    $stmt->bindParam(':estado', $filtroEstado);
}
if ($filtroFecha) {
    $stmt->bindParam(':fecha', $filtroFecha);
}

$stmt->execute();
$citas = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-list"></i> Lista de Citas</h1>
        <a href="crear-cita.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Cita
        </a>
    </div>
    
    <div class="filtros">
        <form method="GET" class="filtros-form">
            <div class="form-group">
                <label>Estado:</label>
                <select name="estado" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="pendiente" <?php echo $filtroEstado === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                    <option value="realizada" <?php echo $filtroEstado === 'realizada' ? 'selected' : ''; ?>>Realizadas</option>
                    <option value="cancelada" <?php echo $filtroEstado === 'cancelada' ? 'selected' : ''; ?>>Canceladas</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Fecha:</label>
                <input type="date" name="fecha" value="<?php echo $filtroFecha; ?>" onchange="this.form.submit()">
            </div>
            
            <a href="listar-citas.php" class="btn btn-secondary">Limpiar Filtros</a>
        </form>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (count($citas) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Zona</th>
                        <th>Vendedor</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($citas as $cita): ?>
                    <tr>
                        <td>#<?php echo $cita['id_cita']; ?></td>
                        <td><?php echo formatearFecha($cita['fecha']); ?></td>
                        <td><?php echo formatearHora($cita['hora']); ?></td>
                        <td><?php echo $cita['nombre_cliente']; ?></td>
                        <td><?php echo $cita['nombre_zona']; ?></td>
                        <td><?php echo $cita['vendedor']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $cita['estado_visita']; ?>">
                                <?php echo ucfirst($cita['estado_visita']); ?>
                            </span>
                        </td>
                        <td class="acciones">
                            <a href="detalle-cita.php?id=<?php echo $cita['id_cita']; ?>" class="btn-icon" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="editar-cita.php?id=<?php echo $cita['id_cita']; ?>" class="btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if (esAdmin()): ?>
                            <a href="eliminar-cita.php?id=<?php echo $cita['id_cita']; ?>" class="btn-icon btn-delete" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar esta cita?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">No se encontraron citas con los filtros seleccionados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>