<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!esAdmin()) {
    header('Location: ../reportes/dashboard.php');
    exit;
}

$stmt = $conexion->query("
    SELECT z.*, COUNT(c.id_cliente) as total_clientes
    FROM zonas z
    LEFT JOIN clientes c ON z.id_zona = c.id_zona
    GROUP BY z.id_zona
    ORDER BY z.nombre_zona
");
$zonas = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-map-marked-alt"></i> Zonas Geográficas</h1>
        <a href="crear-zona.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Zona
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (count($zonas) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de la Zona</th>
                        <th>Descripción</th>
                        <th>Clientes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($zonas as $zona): ?>
                    <tr>
                        <td>#<?php echo $zona['id_zona']; ?></td>
                        <td><strong><?php echo $zona['nombre_zona']; ?></strong></td>
                        <td><?php echo $zona['descripcion'] ?: 'Sin descripción'; ?></td>
                        <td>
                            <span class="badge badge-info">
                                <?php echo $zona['total_clientes']; ?> clientes
                            </span>
                        </td>
                        <td class="acciones">
                            <a href="editar-zona.php?id=<?php echo $zona['id_zona']; ?>" class="btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">No hay zonas registradas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>